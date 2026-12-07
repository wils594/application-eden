import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../services/api_service.dart';

class AnnoncesScreen extends StatefulWidget {
  const AnnoncesScreen({super.key});

  @override
  State<AnnoncesScreen> createState() => _AnnoncesScreenState();
}

class _AnnoncesScreenState extends State<AnnoncesScreen> {
  Future<Map<String, dynamic>>? _annoncesFuture;

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  @override
  void initState() {
    super.initState();
    _chargerAnnonces();
  }

  // LOGIQUE API INCHANGÉE
  void _chargerAnnonces() {
    setState(() {
      _annoncesFuture = ApiService.get('/annonces');
    });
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

  // LOGIQUE DE CATÉGORIE INCHANGÉE (couleurs adaptées à la palette)
  Color _couleurCategorie(String category) {
    switch (category.toLowerCase()) {
      case 'urgent':
        return _orange;
      case 'activite':
      case 'activité':
        return _orange;
      case 'evenement':
      case 'événement':
        return _orange;
      case 'information':
      default:
        return _orange;
    }
  }

  // LOGIQUE D'EXTRACTION INCHANGÉE
  List<dynamic> _extraireAnnonces(Map<String, dynamic> data) {
    if (data['announcements'] is List) return data['announcements'] as List;
    if (data['data'] is List) return data['data'] as List;
    if (data['annonces'] is List) return data['annonces'] as List;
    if (data is List) return data as List;
    for (final key in data.keys) {
      if (key.toString().toLowerCase().contains('annonce')) {
        final value = data[key];
        if (value is List) return value;
      }
    }
    return [];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      // Fond orange vif
      backgroundColor: _orange,

      // AppBar blanche avec coins arrondis en bas
      appBar: AppBar(
        backgroundColor: _white,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleSpacing: 20,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(bottom: Radius.circular(24)),
        ),
        title: Row(
          children: [
            // Logo circulaire noir
            Container(
              width: 42,
              height: 42,
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              padding: const EdgeInsets.all(10),
              child: _svg(
                asset: 'assets/icons/megaphone.svg',
                color: _white,
                size: 22,
              ),
            ),
            const SizedBox(width: 12),
            const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  'Annonces',
                  style: TextStyle(
                    color: _black,
                    fontSize: 17,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                SizedBox(height: 2),
                Text(
                  'Fil de l’école',
                  style: TextStyle(
                    color: _black,
                    fontSize: 11,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
      body: SafeArea(
        child: RefreshIndicator(
          onRefresh: () async {
            final future = ApiService.get('/annonces');
            setState(() {
              _annoncesFuture = future;
            });
            await future;
          },
          color: _white,
          child: ListView(
            physics: const AlwaysScrollableScrollPhysics(),
            padding: const EdgeInsets.all(16),
            children: [
              _buildWelcomeCard(),
              const SizedBox(height: 24),
              const Padding(
                padding: EdgeInsets.symmetric(horizontal: 4),
                child: Text(
                  'Publications de l’école',
                  style: TextStyle(
                    color: _white,
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
              ),
              const SizedBox(height: 12),
              FutureBuilder<Map<String, dynamic>>(
                future: _annoncesFuture,
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    return _buildLoading();
                  }
                  if (snapshot.hasError) {
                    return _buildError(snapshot.error.toString());
                  }
                  final data = snapshot.data ?? {};
                  final annonces = _extraireAnnonces(data);
                  debugPrint('🔍 Annonces trouvées : ${annonces.length}');
                  if (annonces.isEmpty) {
                    return _buildEmptyState();
                  }
                  return Column(
                    children: List.generate(annonces.length, (index) {
                      final item = annonces[index];
                      if (item is! Map) {
                        return const SizedBox.shrink();
                      }
                      final annonce = Map<String, dynamic>.from(item);
                      return _buildFacebookPost(annonce);
                    }),
                  );
                },
              ),
              const SizedBox(height: 16),
              const Center(
                child: Text(
                  'Tirez vers le bas pour actualiser',
                  style: TextStyle(
                    color: _white,
                    fontSize: 11.5,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  // Carte de bienvenue (blanche avec zone orange)
  Widget _buildWelcomeCard() {
    return Container(
      width: double.infinity,
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(32),
      ),
      child: Column(
        children: [
          Container(
            height: 90,
            width: double.infinity,
            decoration: const BoxDecoration(
              color: _orange,
              borderRadius: BorderRadius.vertical(
                top: Radius.circular(32),
              ),
            ),
            child: Center(
              child: _svg(
                asset: 'assets/icons/megaphone.svg',
                color: _white,
                size: 40,
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: const [
                Text(
                  'Restez informés',
                  style: TextStyle(
                    color: _black,
                    fontSize: 17,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  'Suivez les publications de l’école.',
                  style: TextStyle(
                    color: _black,
                    fontSize: 13,
                    height: 1.5,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildLoading() {
    return Container(
      padding: const EdgeInsets.all(28),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
      ),
      child: Column(
        children: [
          const SizedBox(
            width: 28,
            height: 28,
            child: CircularProgressIndicator(
              strokeWidth: 2.5,
              color: _orange,
            ),
          ),
          const SizedBox(height: 14),
          const Text(
            'Chargement des annonces...',
            style: TextStyle(
              color: _black,
              fontSize: 13,
              fontWeight: FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildError(String error) {
    return Container(
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
      ),
      child: Column(
        children: [
          Container(
            width: 80,
            height: 80,
            decoration: const BoxDecoration(
              color: _black,
              shape: BoxShape.circle,
            ),
            alignment: Alignment.center,
            child: _svg(
              asset: 'assets/icons/cloud-off.svg',
              color: _white,
              size: 34,
            ),
          ),
          const SizedBox(height: 18),
          const Text(
            'Impossible de charger les annonces',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: _black,
              fontSize: 15,
              fontWeight: FontWeight.bold,
              letterSpacing: -0.3,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            error.replaceFirst('Exception: ', ''),
            textAlign: TextAlign.center,
            maxLines: 4,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(
              color: _black,
              fontSize: 12.5,
              height: 1.5,
              fontWeight: FontWeight.w500,
            ),
          ),
          const SizedBox(height: 18),
          _RetryButton(onTap: _chargerAnnonces),
        ],
      ),
    );
  }

  // Post style "carte blanche de l'image"
  Widget _buildFacebookPost(Map<String, dynamic> annonce) {
    final title = annonce['title']?.toString() ?? 'Sans titre';
    final content = annonce['content']?.toString() ?? '';
    final category = annonce['category']?.toString() ?? 'information';
    final dateText = _formaterDate(annonce['published_at']);
    final attachmentUrl = annonce['attachment_url']?.toString();

    final lowerUrl = attachmentUrl?.toLowerCase() ?? '';
    final isImage = lowerUrl.endsWith('.jpg') ||
        lowerUrl.endsWith('.jpeg') ||
        lowerUrl.endsWith('.png') ||
        lowerUrl.endsWith('.webp') ||
        lowerUrl.endsWith('.gif');
    final isPdf = lowerUrl.endsWith('.pdf');
    final hasAttachment = attachmentUrl != null && attachmentUrl.isNotEmpty;

    return Container(
      margin: const EdgeInsets.only(bottom: 14),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(
          color: _black.withOpacity(0.08),
          width: 1.0,
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // En-tête du post
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                // Avatar noir avec initiales blanches
                Container(
                  width: 44,
                  height: 44,
                  decoration: const BoxDecoration(
                    color: _black,
                    shape: BoxShape.circle,
                  ),
                  alignment: Alignment.center,
                  child: const Text(
                    'EA',
                    style: TextStyle(
                      color: _white,
                      fontSize: 15,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'École Eden',
                        style: TextStyle(
                          color: _black,
                          fontSize: 14.5,
                          fontWeight: FontWeight.bold,
                          letterSpacing: -0.2,
                        ),
                      ),
                      const SizedBox(height: 3),
                      Row(
                        children: [
                          Text(
                            dateText,
                            style: const TextStyle(
                              color: _black,
                              fontSize: 11.5,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                          const SizedBox(width: 6),
                          Container(
                            width: 3,
                            height: 3,
                            decoration: const BoxDecoration(
                              color: _black,
                              shape: BoxShape.circle,
                            ),
                          ),
                          const SizedBox(width: 6),
                          Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 6,
                              vertical: 2,
                            ),
                            decoration: BoxDecoration(
                              color: _orange,
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text(
                              _libelleCategorie(category),
                              style: const TextStyle(
                                color: _black,
                                fontSize: 10,
                                fontWeight: FontWeight.w600,
                                letterSpacing: 0.2,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                _svg(
                  asset: 'assets/icons/more.svg',
                  color: _black,
                  size: 20,
                ),
              ],
            ),
          ),

          // Contenu
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    color: _black,
                    fontSize: 15,
                    fontWeight: FontWeight.bold,
                    height: 1.35,
                    letterSpacing: -0.2,
                  ),
                ),
                if (content.isNotEmpty) ...[
                  const SizedBox(height: 8),
                  Text(
                    content,
                    style: const TextStyle(
                      color: _black,
                      fontSize: 14,
                      height: 1.55,
                      fontWeight: FontWeight.w400,
                    ),
                  ),
                ],
              ],
            ),
          ),

          // Image
          if (hasAttachment && isImage)
            GestureDetector(
              onTap: () => _ouvrirLien(attachmentUrl),
              child: Container(
                width: double.infinity,
                constraints: const BoxConstraints(maxHeight: 320),
                color: _orange.withOpacity(0.1),
                child: Image.network(
                  attachmentUrl,
                  fit: BoxFit.cover,
                  loadingBuilder: (context, child, progress) {
                    if (progress == null) return child;
                    return Container(
                      height: 200,
                      color: _orange.withOpacity(0.1),
                      alignment: Alignment.center,
                      child: const SizedBox(
                        width: 26,
                        height: 26,
                        child: CircularProgressIndicator(
                          strokeWidth: 2.5,
                          color: _orange,
                        ),
                      ),
                    );
                  },
                  errorBuilder: (context, error, stackTrace) {
                    return Container(
                      height: 120,
                      color: _orange.withOpacity(0.1),
                      alignment: Alignment.center,
                      child: Column(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          _svg(
                            asset: 'assets/icons/file-text.svg',
                            color: _black,
                            size: 28,
                          ),
                          const SizedBox(height: 6),
                          const Text(
                            'Image non disponible',
                            style: TextStyle(
                              color: _black,
                              fontSize: 12,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                        ],
                      ),
                    );
                  },
                ),
              ),
            ),

          // Pièce jointe PDF ou fichier
          if (hasAttachment && isPdf)
            Padding(
              padding: const EdgeInsets.all(12),
              child: _buildAttachment(
                url: attachmentUrl,
                title: 'Document PDF',
              ),
            )
          else if (hasAttachment && !isImage && !isPdf)
            Padding(
              padding: const EdgeInsets.all(12),
              child: _buildAttachment(
                url: attachmentUrl,
                title: 'Fichier joint',
              ),
            ),

          // Barre d'actions
          Divider(height: 1, color: _black.withOpacity(0.08)),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 6),
            child: Row(
              children: [
                Expanded(
                  child: _buildActionButton(
                    iconAsset: 'assets/icons/thumbs-up.svg',
                    label: 'J’aime',
                  ),
                ),
                Expanded(
                  child: _buildActionButton(
                    iconAsset: 'assets/icons/message.svg',
                    label: 'Commenter',
                  ),
                ),
                Expanded(
                  child: _buildActionButton(
                    iconAsset: 'assets/icons/share.svg',
                    label: 'Partager',
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildActionButton({
    required String iconAsset,
    required String label,
  }) {
    return Material(
      color: Colors.transparent,
      borderRadius: BorderRadius.circular(8),
      child: InkWell(
        borderRadius: BorderRadius.circular(8),
        onTap: () {},
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 8),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              _svg(asset: iconAsset, color: _black, size: 18),
              const SizedBox(width: 6),
              Text(
                label,
                style: const TextStyle(
                  color: _black,
                  fontSize: 12.5,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildAttachment({
    required String url,
    required String title,
  }) {
    return Material(
      color: Colors.transparent,
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        borderRadius: BorderRadius.circular(12),
        onTap: () => _ouvrirLien(url),
        child: Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: _white,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: _black.withOpacity(0.1)),
          ),
          child: Row(
            children: [
              Container(
                width: 40,
                height: 40,
                decoration: const BoxDecoration(
                  color: _black,
                  shape: BoxShape.circle,
                ),
                padding: const EdgeInsets.all(9),
                child: _svg(
                  asset: 'assets/icons/file-text.svg',
                  color: _white,
                  size: 22,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: const TextStyle(
                        color: _black,
                        fontSize: 13.5,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                    const SizedBox(height: 2),
                    const Text(
                      'Appuyez pour ouvrir',
                      style: TextStyle(
                        color: _black,
                        fontSize: 11.5,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
              ),
              _svg(
                asset: 'assets/icons/chevron_right.svg',
                color: _black,
                size: 18,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Future<void> _ouvrirLien(String url) async {
    final uri = Uri.tryParse(url);
    if (uri == null) return;
    final ok = await launchUrl(uri, mode: LaunchMode.externalApplication);
    if (!ok && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Impossible d’ouvrir la pièce jointe.'),
        ),
      );
    }
  }

  String _libelleCategorie(String category) {
    switch (category.toLowerCase()) {
      case 'information':
        return 'Information';
      case 'activite':
      case 'activité':
        return 'Activité';
      case 'evenement':
      case 'événement':
        return 'Événement';
      case 'urgent':
        return 'Urgent';
      default:
        return category;
    }
  }

  String _formaterDate(dynamic value) {
    if (value == null || value.toString().isEmpty) return '';
    final date = DateTime.tryParse(value.toString());
    if (date == null) return '';
    final local = date.toLocal();
    final now = DateTime.now();
    final diff = now.difference(local);
    if (diff.inMinutes < 1) return 'À l’instant';
    if (diff.inMinutes < 60) return 'Il y a ${diff.inMinutes} min';
    if (diff.inHours < 24) return 'Il y a ${diff.inHours} h';
    if (diff.inDays < 7) return 'Il y a ${diff.inDays} j';
    final jour = local.day.toString().padLeft(2, '0');
    final mois = local.month.toString().padLeft(2, '0');
    final annee = local.year;
    return '$jour/$mois/$annee';
  }

  Widget _buildEmptyState() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(horizontal: 22, vertical: 32),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
      ),
      child: Column(
        children: [
          Container(
            width: 80,
            height: 80,
            decoration: const BoxDecoration(
              color: _black,
              shape: BoxShape.circle,
            ),
            alignment: Alignment.center,
            child: _svg(
              asset: 'assets/icons/bell_off.svg',
              color: _white,
              size: 30,
            ),
          ),
          const SizedBox(height: 18),
          const Text(
            'Aucune annonce pour le moment',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: _black,
              fontSize: 15,
              fontWeight: FontWeight.bold,
              letterSpacing: -0.3,
            ),
          ),
          const SizedBox(height: 8),
          const Text(
            'Les prochains communiqués apparaîtront ici.',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: _black,
              fontSize: 12.5,
              height: 1.5,
              fontWeight: FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }
}

// Bouton Réessayer noir
class _RetryButton extends StatefulWidget {
  final VoidCallback onTap;

  const _RetryButton({required this.onTap});

  @override
  State<_RetryButton> createState() => _RetryButtonState();
}

class _RetryButtonState extends State<_RetryButton> {
  bool _pressed = false;

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTapDown: (_) => setState(() => _pressed = true),
      onTapUp: (_) => setState(() => _pressed = false),
      onTapCancel: () => setState(() => _pressed = false),
      onTap: widget.onTap,
      child: AnimatedScale(
        scale: _pressed ? 0.96 : 1.0,
        duration: const Duration(milliseconds: 120),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 11),
          decoration: BoxDecoration(
            color: const Color(0xFF000000),
            borderRadius: BorderRadius.circular(12),
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              SvgPicture.asset(
                'assets/icons/refresh.svg',
                width: 15,
                height: 15,
                colorFilter: const ColorFilter.mode(
                  Color(0xFFFFFFFF),
                  BlendMode.srcIn,
                ),
              ),
              const SizedBox(width: 8),
              const Text(
                'Réessayer',
                style: TextStyle(
                  color: Color(0xFFFFFFFF),
                  fontSize: 13.5,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}