import 'dart:async';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:record/record.dart';
import 'package:just_audio/just_audio.dart';
import 'package:path_provider/path_provider.dart';

import '../../services/api_service.dart';

class ChatScreen extends StatefulWidget {
  const ChatScreen({super.key});

  @override
  State<ChatScreen> createState() => _ChatScreenState();
}

class _ChatScreenState extends State<ChatScreen> {
  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  // Contrôleurs
  final TextEditingController _messageController = TextEditingController();
  final ScrollController _scrollController = ScrollController();
  final FocusNode _inputFocusNode = FocusNode();

  // Audio
  final AudioRecorder _recorder = AudioRecorder();
  final AudioPlayer _audioPlayer = AudioPlayer();
  StreamSubscription<PlayerState>? _playerSubscription;

  // État
  List<Map<String, dynamic>> _messages = [];

  bool _loading = true;
  bool _sending = false;
  bool _isRefreshing = false;
  bool _isRecording = false;

  String? _error;
  String? _playingMessageId;
  String? _currentAudioMessageId;
  String? _loadingAudioMessageId;

  Timer? _refreshTimer;
  Timer? _recordingTimer;

  DateTime? _recordingStartedAt;
  Duration _recordingElapsed = Duration.zero;

  // ─────────────────────────────────────────────────────────
  // CYCLE DE VIE
  // ─────────────────────────────────────────────────────────

  @override
  void initState() {
    super.initState();

    _loadMessages();

    _inputFocusNode.addListener(() {
      if (mounted) setState(() {});
    });

    _playerSubscription = _audioPlayer.playerStateStream.listen((state) {
      if (!mounted) return;

      setState(() {
        if (state.playing) {
          _playingMessageId = _currentAudioMessageId;
        } else {
          _playingMessageId = null;
        }

        if (state.processingState == ProcessingState.completed) {
          _playingMessageId = null;
          _currentAudioMessageId = null;
        }
      });
    });

    _refreshTimer = Timer.periodic(
      const Duration(seconds: 4),
      (_) {
        if (mounted &&
            !_loading &&
            !_sending &&
            !_isRecording &&
            !_isRefreshing) {
          _loadMessages(showLoading: false);
        }
      },
    );
  }

  @override
  void dispose() {
    _refreshTimer?.cancel();
    _recordingTimer?.cancel();

    _playerSubscription?.cancel();

    if (_isRecording) {
      _recorder.cancel();
    }

    _recorder.dispose();
    _audioPlayer.dispose();

    _messageController.dispose();
    _scrollController.dispose();
    _inputFocusNode.dispose();

    super.dispose();
  }

  // ─────────────────────────────────────────────────────────
  // CHARGEMENT DES MESSAGES
  // ─────────────────────────────────────────────────────────

  Future<void> _loadMessages({bool showLoading = true}) async {
    if (_isRefreshing) return;

    _isRefreshing = true;

    if (mounted) {
      setState(() {
        if (showLoading) _loading = true;
        _error = null;
      });
    }

    try {
      final result = await ApiService.get('/chat');
      final rawMessages = result['messages'];

      final messages = rawMessages is List
          ? rawMessages
              .whereType<Map>()
              .map((m) => Map<String, dynamic>.from(m))
              .toList()
          : <Map<String, dynamic>>[];

      if (!mounted) return;

      setState(() {
        _messages = messages;
        _loading = false;
      });

      _scrollToBottom();
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _loading = false;
        _error = _cleanError(e);
      });
    } finally {
      _isRefreshing = false;
    }
  }

  String _cleanError(Object error) {
    return error.toString().replaceFirst('Exception: ', '');
  }

  // ─────────────────────────────────────────────────────────
  // ENVOI D'UN MESSAGE TEXTE
  // ─────────────────────────────────────────────────────────

  Future<void> _sendMessage() async {
    final body = _messageController.text.trim();

    if (body.isEmpty || _sending || _isRecording) return;

    final temporaryId = Object();

    final temporaryMessage = <String, dynamic>{
      '_temporaryId': temporaryId,
      'body': body,
      'type': 'text',
      'created_at': DateTime.now().toIso8601String(),
      'sender': {'role': 'parent', 'name': 'Vous'},
    };

    setState(() {
      _sending = true;
      _error = null;
      _messages.add(temporaryMessage);
    });

    _messageController.clear();
    _scrollToBottom();

    try {
      await ApiService.postAuthenticated(
        '/chat',
        {'body': body},
      );

      if (!mounted) return;

      await _loadMessages(showLoading: false);
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _messages.removeWhere(
          (m) => m['_temporaryId'] == temporaryId,
        );

        _error = _cleanError(e);
      });

      _messageController.text = body;
    } finally {
      if (mounted) {
        setState(() => _sending = false);
      }
    }
  }

  // ─────────────────────────────────────────────────────────
  // ENREGISTREMENT VOCAL
  // ─────────────────────────────────────────────────────────

  Future<void> _startRecording() async {
    if (_sending || _isRecording) return;

    try {
      final permission = await _recorder.hasPermission();

      if (!permission) {
        _showMessage(
          'Autorisez le microphone pour enregistrer un message vocal.',
        );
        return;
      }

      final directory = await getTemporaryDirectory();

      final filePath =
          '${directory.path}/eden_audio_${DateTime.now().millisecondsSinceEpoch}.m4a';

      await _recorder.start(
        const RecordConfig(encoder: AudioEncoder.aacLc),
        path: filePath,
      );

      if (!mounted) return;

      setState(() {
        _isRecording = true;
        _recordingStartedAt = DateTime.now();
        _recordingElapsed = Duration.zero;
        _error = null;
      });

      _inputFocusNode.unfocus();

      _recordingTimer = Timer.periodic(
        const Duration(seconds: 1),
        (_) {
          if (!mounted || !_isRecording) return;

          final start = _recordingStartedAt;

          if (start == null) return;

          final elapsed = DateTime.now().difference(start);

          setState(() {
            _recordingElapsed = elapsed;
          });

          // Limite de 1 heure
          if (elapsed.inSeconds >= 3600) {
            _stopRecording();
          }
        },
      );
    } catch (e) {
      if (!mounted) return;

      _showMessage('Erreur microphone : ${_cleanError(e)}');
    }
  }

  Future<void> _stopRecording() async {
    if (!_isRecording || _sending) return;

    _recordingTimer?.cancel();

    final elapsed = _recordingElapsed.inSeconds;

    try {
      final path = await _recorder.stop();

      if (!mounted) return;

      setState(() {
        _isRecording = false;
        _recordingStartedAt = null;
      });

      if (path == null || path.isEmpty) {
        _showMessage('Aucun enregistrement n’a été créé.');
        return;
      }

      final audioFile = File(path);

      if (!await audioFile.exists() || await audioFile.length() == 0) {
        _showMessage('Le fichier audio est vide.');
        return;
      }

      if (elapsed < 1) {
        _showMessage('Enregistrement trop court. Réessayez.');
        return;
      }

      await _sendAudioFile(
        audioFile,
        elapsed.clamp(1, 3600),
      );
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _isRecording = false;
        _recordingStartedAt = null;
      });

      _showMessage('Erreur audio : ${_cleanError(e)}');
    }
  }

  Future<void> _sendAudioFile(
    File audioFile,
    int duration,
  ) async {
    if (_sending) return;

    setState(() {
      _sending = true;
      _error = null;
    });

    try {
      await ApiService.postAudio(
        '/chat',
        audioFile,
        duration,
      );

      if (!mounted) return;

      await _loadMessages(showLoading: false);

      _showMessage('Message vocal envoyé.');
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _error = _cleanError(e);
      });
    } finally {
      if (mounted) {
        setState(() => _sending = false);
      }
    }
  }

  // ─────────────────────────────────────────────────────────
  // LECTURE DES MESSAGES VOCAUX
  // ─────────────────────────────────────────────────────────

  Future<void> _toggleAudio(
    Map<String, dynamic> message,
  ) async {
    final messageId = message['id']?.toString();
    final audioUrl = message['audio_url']?.toString();

    if (messageId == null || messageId.isEmpty) {
      _showMessage('Identifiant du message vocal introuvable.');
      return;
    }

    if (audioUrl == null || audioUrl.isEmpty) {
      _showMessage('Adresse du fichier audio introuvable.');
      return;
    }

    try {
      if (_currentAudioMessageId == messageId) {
        if (_audioPlayer.playing) {
          await _audioPlayer.pause();
        } else {
          unawaited(_audioPlayer.play());
        }
        return;
      }

      setState(() {
        _loadingAudioMessageId = messageId;
        _error = null;
      });

      await _audioPlayer.stop();

      final bytes = await ApiService.fetchAuthenticatedBytes(audioUrl);

      final directory = await getTemporaryDirectory();

      final audioFile = File(
        '${directory.path}/eden_playback_${messageId}_${DateTime.now().millisecondsSinceEpoch}.m4a',
      );

      await audioFile.writeAsBytes(bytes, flush: true);

      await _audioPlayer.setFilePath(audioFile.path);

      if (!mounted) return;

      setState(() {
        _currentAudioMessageId = messageId;
        _loadingAudioMessageId = null;
      });

      unawaited(_audioPlayer.play());
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _loadingAudioMessageId = null;
        _playingMessageId = null;
      });

      _showMessage('Impossible de lire ce vocal : ${_cleanError(e)}');
    }
  }

  // ─────────────────────────────────────────────────────────
  // UTILITAIRES
  // ─────────────────────────────────────────────────────────

  void _showMessage(String message) {
    if (!mounted) return;

    ScaffoldMessenger.of(context)
      ..hideCurrentSnackBar()
      ..showSnackBar(
        SnackBar(
          content: Text(message),
          backgroundColor: _black,
          behavior: SnackBarBehavior.floating,
        ),
      );
  }

  void _scrollToBottom() {
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (_scrollController.hasClients) {
        _scrollController.animateTo(
          _scrollController.position.maxScrollExtent,
          duration: const Duration(milliseconds: 250),
          curve: Curves.easeOut,
        );
      }
    });
  }

  String _initiales(String name) {
    if (name.trim().isEmpty) return '?';

    final parts = name.trim().split(RegExp(r'\s+'));

    return parts
        .where((p) => p.isNotEmpty)
        .map((p) => p[0])
        .take(2)
        .join()
        .toUpperCase();
  }

  String _formaterHeure(dynamic value) {
    if (value == null || value.toString().isEmpty) return '';

    final date = DateTime.tryParse(value.toString());

    if (date == null) return '';

    final local = date.toLocal();
    final now = DateTime.now();
    final diff = now.difference(local);

    if (diff.inMinutes < 1) return 'À l’instant';

    if (diff.inMinutes < 60) {
      return 'Il y a ${diff.inMinutes} min';
    }

    if (diff.inHours < 24) {
      final h = local.hour.toString().padLeft(2, '0');
      final m = local.minute.toString().padLeft(2, '0');
      return '$h:$m';
    }

    final j = local.day.toString().padLeft(2, '0');
    final mo = local.month.toString().padLeft(2, '0');
    final h = local.hour.toString().padLeft(2, '0');
    final m = local.minute.toString().padLeft(2, '0');

    return '$j/$mo · $h:$m';
  }

  String _formatDuration(int seconds) {
    final minutes = (seconds ~/ 60).toString().padLeft(2, '0');
    final remaining = (seconds % 60).toString().padLeft(2, '0');
    return '$minutes:$remaining';
  }

  Widget _svg({
    required String asset,
    required Color color,
    double size = 22,
  }) {
    return SvgPicture.asset(
      asset,
      width: size,
      height: size,
      colorFilter: ColorFilter.mode(color, BlendMode.srcIn),
    );
  }

  // ─────────────────────────────────────────────────────────
  // INTERFACE PRINCIPALE
  // ─────────────────────────────────────────────────────────

  @override
  Widget build(BuildContext context) {
    final keyboardOpen = MediaQuery.of(context).viewInsets.bottom > 0;

    return Scaffold(
      backgroundColor: _orange,
      resizeToAvoidBottomInset: true,
      appBar: AppBar(
        backgroundColor: _white,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleSpacing: 20,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(
            bottom: Radius.circular(24),
          ),
        ),
        title: Row(
          children: [
            Container(
              width: 42,
              height: 42,
              padding: const EdgeInsets.all(10),
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              child: _svg(
                asset: 'assets/icons/chat.svg',
                color: _white,
                size: 22,
              ),
            ),
            const SizedBox(width: 12),
            const Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    'Messages',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      color: _black,
                      fontSize: 17,
                      fontWeight: FontWeight.bold,
                      letterSpacing: -0.3,
                    ),
                  ),
                  SizedBox(height: 2),
                  Text(
                    'Échangez avec l’administration',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      color: _black,
                      fontSize: 11,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ],
              ),
            ),
            IconButton(
              tooltip: 'Actualiser',
              onPressed: _loading || _isRefreshing
                  ? null
                  : () => _loadMessages(),
              icon: _loading || _isRefreshing
                  ? const SizedBox(
                      width: 20,
                      height: 20,
                      child: CircularProgressIndicator(
                        strokeWidth: 2.2,
                        color: _orange,
                      ),
                    )
                  : _svg(
                      asset: 'assets/icons/refresh.svg',
                      color: _black,
                      size: 22,
                    ),
            ),
          ],
        ),
      ),
      body: SafeArea(
        child: Column(
          children: [
            if (!keyboardOpen) _buildPrivacyCard(),
            if (_error != null && !keyboardOpen) _buildError(),
            Expanded(child: _buildMessages()),
            _buildMessageInput(),
          ],
        ),
      ),
    );
  }

  // ─────────────────────────────────────────────────────────
  // CARTE DE CONFIDENTIALITÉ
  // ─────────────────────────────────────────────────────────

  Widget _buildPrivacyCard() {
    return Container(
      margin: const EdgeInsets.fromLTRB(16, 12, 16, 6),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(
          color: _black.withOpacity(0.08),
          width: 1.5,
        ),
      ),
      child: Row(
        children: [
          Container(
            width: 36,
            height: 36,
            decoration: const BoxDecoration(
              color: _orange,
              shape: BoxShape.circle,
            ),
            padding: const EdgeInsets.all(9),
            child: _svg(
              asset: 'assets/icons/lock.svg',
              color: _black,
              size: 18,
            ),
          ),
          const SizedBox(width: 10),
          const Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  'Conversation privée',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: _black,
                    fontWeight: FontWeight.bold,
                    fontSize: 13,
                  ),
                ),
                SizedBox(height: 2),
                Text(
                  'Vos messages sont destinés à l’administration.',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: _black,
                    fontSize: 11,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // ─────────────────────────────────────────────────────────
  // BANDEAU D'ERREUR
  // ─────────────────────────────────────────────────────────

  Widget _buildError() {
    return Container(
      width: double.infinity,
      margin: const EdgeInsets.fromLTRB(16, 6, 16, 0),
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: _black.withOpacity(0.1)),
      ),
      child: Row(
        children: [
          Container(
            width: 28,
            height: 28,
            decoration: const BoxDecoration(
              color: _black,
              shape: BoxShape.circle,
            ),
            padding: const EdgeInsets.all(7),
            child: _svg(
              asset: 'assets/icons/alert-circle.svg',
              color: _white,
              size: 14,
            ),
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              _error!,
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                color: _black,
                fontSize: 12,
                fontWeight: FontWeight.w500,
              ),
            ),
          ),
          TextButton(
            onPressed: () => _loadMessages(),
            style: TextButton.styleFrom(
              foregroundColor: _black,
              padding: const EdgeInsets.symmetric(horizontal: 8),
              minimumSize: Size.zero,
              tapTargetSize: MaterialTapTargetSize.shrinkWrap,
            ),
            child: const Text(
              'Réessayer',
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.bold,
                color: _black,
              ),
            ),
          ),
        ],
      ),
    );
  }

  // ─────────────────────────────────────────────────────────
  // LISTE DES MESSAGES
  // ─────────────────────────────────────────────────────────

  Widget _buildMessages() {
    if (_loading) {
      return const Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            SizedBox(
              width: 32,
              height: 32,
              child: CircularProgressIndicator(
                strokeWidth: 2.5,
                color: _white,
              ),
            ),
            SizedBox(height: 16),
            Text(
              'Chargement de la conversation...',
              style: TextStyle(
                color: _white,
                fontSize: 13,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),
      );
    }

    if (_messages.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 100,
                height: 100,
                decoration: const BoxDecoration(
                  color: _black,
                  shape: BoxShape.circle,
                ),
                alignment: Alignment.center,
                child: _svg(
                  asset: 'assets/icons/chat.svg',
                  color: _white,
                  size: 44,
                ),
              ),
              const SizedBox(height: 20),
              const Text(
                'Aucun message pour le moment',
                textAlign: TextAlign.center,
                style: TextStyle(
                  color: _white,
                  fontSize: 17,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 8),
              const Text(
                'Écrivez à l’administration pour démarrer la conversation.',
                textAlign: TextAlign.center,
                style: TextStyle(
                  color: _white,
                  fontSize: 13,
                  height: 1.5,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ],
          ),
        ),
      );
    }

    return RefreshIndicator(
      color: _white,
      onRefresh: () => _loadMessages(),
      child: ListView.builder(
        controller: _scrollController,
        padding: const EdgeInsets.fromLTRB(16, 8, 16, 12),
        itemCount: _messages.length,
        itemBuilder: (context, index) {
          final message = _messages[index];

          final sender = message['sender'];
          final role = sender is Map
              ? sender['role']?.toString()
              : null;

          final isParent = role == 'parent';

          final body = message['body']?.toString() ?? '';
          final dateText = _formaterHeure(message['created_at']);

          final senderName = sender is Map
              ? sender['name']?.toString() ?? ''
              : '';

          final initiales = _initiales(senderName);

          bool groupWithPrevious = false;

          if (index > 0) {
            final prevSender = _messages[index - 1]['sender'];

            final prevRole = prevSender is Map
                ? prevSender['role']?.toString()
                : null;

            groupWithPrevious = prevRole == role;
          }

          return _buildMessageBubble(
            message: message,
            body: body,
            isParent: isParent,
            dateText: dateText,
            initiales: initiales,
            groupWithPrevious: groupWithPrevious,
          );
        },
      ),
    );
  }

  // ─────────────────────────────────────────────────────────
  // BULLE DE MESSAGE
  // ─────────────────────────────────────────────────────────

  Widget _buildMessageBubble({
    required Map<String, dynamic> message,
    required String body,
    required bool isParent,
    required String dateText,
    required String initiales,
    required bool groupWithPrevious,
  }) {
    final maxBubbleWidth = MediaQuery.of(context).size.width * 0.72;

    final type = message['type']?.toString();
    final audioUrl = message['audio_url']?.toString();

    final isAudio = type == 'audio' ||
        (audioUrl != null && audioUrl.isNotEmpty);

    final messageId = message['id']?.toString();

    final audioDuration = int.tryParse(
          message['audio_duration']?.toString() ?? '',
        ) ??
        0;

    return Padding(
      padding: EdgeInsets.only(
        bottom: 8,
        top: groupWithPrevious ? 0 : 4,
      ),
      child: Row(
        mainAxisAlignment:
            isParent ? MainAxisAlignment.end : MainAxisAlignment.start,
        crossAxisAlignment: CrossAxisAlignment.end,
        children: [
          if (!isParent)
            Container(
              width: 30,
              height: 30,
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              alignment: Alignment.center,
              child: Text(
                initiales,
                style: const TextStyle(
                  color: _white,
                  fontSize: 10,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
          if (!isParent) const SizedBox(width: 6),
          Flexible(
            child: Container(
              constraints: BoxConstraints(maxWidth: maxBubbleWidth),
              padding: const EdgeInsets.symmetric(
                horizontal: 12,
                vertical: 9,
              ),
              decoration: BoxDecoration(
                color: isParent ? _black : _white,
                borderRadius: BorderRadius.only(
                  topLeft: const Radius.circular(14),
                  topRight: const Radius.circular(14),
                  bottomLeft: Radius.circular(isParent ? 14 : 4),
                  bottomRight: Radius.circular(isParent ? 4 : 14),
                ),
                border: isParent
                    ? null
                    : Border.all(color: _black.withOpacity(0.08)),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    isParent ? 'Vous' : 'Administration',
                    style: const TextStyle(
                      color: _orange,
                      fontSize: 10,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  if (isAudio && messageId != null) ...[
                    const SizedBox(height: 7),
                    _buildAudioPlayer(
                      messageId: messageId,
                      message: message,
                      isParent: isParent,
                      duration: audioDuration,
                    ),
                  ],
                  if (body.trim().isNotEmpty) ...[
                    const SizedBox(height: 4),
                    Text(
                      body,
                      style: TextStyle(
                        color: isParent ? _white : _black,
                        fontSize: 13.5,
                        height: 1.4,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                  if (dateText.isNotEmpty) ...[
                    const SizedBox(height: 5),
                    Text(
                      dateText,
                      style: TextStyle(
                        color: isParent
                            ? _white.withOpacity(0.6)
                            : _black.withOpacity(0.5),
                        fontSize: 9.5,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ],
              ),
            ),
          ),
          if (isParent) const SizedBox(width: 6),
          if (isParent)
            Container(
              width: 30,
              height: 30,
              decoration: const BoxDecoration(
                color: _orange,
                shape: BoxShape.circle,
              ),
              alignment: Alignment.center,
              child: Text(
                initiales,
                style: const TextStyle(
                  color: _black,
                  fontSize: 10,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
        ],
      ),
    );
  }

  // ─────────────────────────────────────────────────────────
  // LECTEUR AUDIO DANS UNE BULLE
  // ─────────────────────────────────────────────────────────

  Widget _buildAudioPlayer({
    required String messageId,
    required Map<String, dynamic> message,
    required bool isParent,
    required int duration,
  }) {
    final isPlaying = _playingMessageId == messageId;
    final isLoading = _loadingAudioMessageId == messageId;

    final foreground = isParent ? _white : _black;

    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        SizedBox(
          width: 38,
          height: 38,
          child: Material(
            color: _orange,
            shape: const CircleBorder(),
            child: InkWell(
              customBorder: const CircleBorder(),
              onTap: isLoading
                  ? null
                  : () => _toggleAudio(message),
              child: Center(
                child: isLoading
                    ? const SizedBox(
                        width: 17,
                        height: 17,
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          color: _black,
                        ),
                      )
                    : Icon(
                        isPlaying ? Icons.pause : Icons.play_arrow,
                        color: _black,
                        size: 23,
                      ),
              ),
            ),
          ),
        ),
        const SizedBox(width: 10),
        Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Message vocal',
              style: TextStyle(
                color: foreground,
                fontSize: 12,
                fontWeight: FontWeight.w600,
              ),
            ),
            const SizedBox(height: 3),
            Text(
              _formatDuration(duration),
              style: TextStyle(
                color: foreground.withOpacity(0.65),
                fontSize: 10,
              ),
            ),
          ],
        ),
      ],
    );
  }

  // ─────────────────────────────────────────────────────────
  // ZONE DE SAISIE ET MICROPHONE
  // ─────────────────────────────────────────────────────────

  Widget _buildMessageInput() {
    return Container(
      padding: const EdgeInsets.fromLTRB(10, 8, 10, 10),
      decoration: const BoxDecoration(color: _white),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (_isRecording)
            Padding(
              padding: const EdgeInsets.only(
                left: 8,
                right: 8,
                bottom: 8,
              ),
              child: Row(
                children: [
                  Container(
                    width: 9,
                    height: 9,
                    decoration: const BoxDecoration(
                      color: _orange,
                      shape: BoxShape.circle,
                    ),
                  ),
                  const SizedBox(width: 8),
                  const Text(
                    'Enregistrement en cours',
                    style: TextStyle(
                      color: _black,
                      fontSize: 12,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const Spacer(),
                  Text(
                    _formatDuration(_recordingElapsed.inSeconds),
                    style: const TextStyle(
                      color: _orange,
                      fontSize: 13,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ],
              ),
            ),
          Row(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Expanded(
                child: TextField(
                  controller: _messageController,
                  focusNode: _inputFocusNode,
                  minLines: 1,
                  maxLines: 4,
                  textCapitalization: TextCapitalization.sentences,
                  enabled: !_sending && !_isRecording,
                  onSubmitted: (_) => _sendMessage(),
                  style: const TextStyle(
                    color: _black,
                    fontSize: 14,
                    fontWeight: FontWeight.w500,
                  ),
                  decoration: InputDecoration(
                    hintText: _isRecording
                        ? 'Enregistrement vocal...'
                        : 'Écrire un message...',
                    hintStyle: const TextStyle(
                      color: _black,
                      fontSize: 14,
                      fontWeight: FontWeight.w500,
                    ),
                    filled: true,
                    fillColor: _white,
                    contentPadding: const EdgeInsets.symmetric(
                      horizontal: 14,
                      vertical: 10,
                    ),
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide.none,
                    ),
                    enabledBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide(
                        color: _black.withOpacity(0.1),
                      ),
                    ),
                    focusedBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: const BorderSide(
                        color: _orange,
                        width: 1.5,
                      ),
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 6),

              // Bouton microphone
              SizedBox(
                width: 44,
                height: 44,
                child: DecoratedBox(
                  decoration: BoxDecoration(
                    color: _isRecording ? _orange : _black,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: IconButton(
                    tooltip: _isRecording
                        ? 'Arrêter et envoyer'
                        : 'Enregistrer un vocal',
                    onPressed: _sending
                        ? null
                        : _isRecording
                            ? _stopRecording
                            : _startRecording,
                    icon: Icon(
                      _isRecording ? Icons.stop : Icons.mic,
                      color: _white,
                      size: 22,
                    ),
                  ),
                ),
              ),

              const SizedBox(width: 6),

              // Bouton d'envoi texte
              SizedBox(
                width: 44,
                height: 44,
                child: DecoratedBox(
                  decoration: BoxDecoration(
                    color: _black,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: IconButton(
                    tooltip: 'Envoyer',
                    onPressed: _sending || _isRecording
                        ? null
                        : _sendMessage,
                    icon: _sending
                        ? const SizedBox(
                            width: 18,
                            height: 18,
                            child: CircularProgressIndicator(
                              color: _white,
                              strokeWidth: 2,
                            ),
                          )
                        : _svg(
                            asset: 'assets/icons/send.svg',
                            color: _white,
                            size: 20,
                          ),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}