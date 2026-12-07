import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:flutter_file_dialog/flutter_file_dialog.dart';

import '../../services/api_service.dart';
import 'bulletin_pdf_screen.dart';

class BulletinsScreen extends StatefulWidget {
  const BulletinsScreen({super.key});

  @override
  State<BulletinsScreen> createState() => _BulletinsScreenState();
}

class _BulletinsScreenState extends State<BulletinsScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  String? _error;
  List<Map<String, dynamic>> _bulletins = [];

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  @override
  void initState() {
    super.initState();
    _loadBulletins();
  }

  // LOGIQUE API INCHANGÉE
  Future<void> _loadBulletins() async {
    if (!mounted) return;

    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final response = await ApiService.get('/bulletins');
      final items = response['bulletins'] as List? ?? [];

      if (!mounted) return;

      setState(() {
        _bulletins = items
            .map((item) => Map<String, dynamic>.from(item))
            .toList();
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  // LOGIQUE DE CONSULTATION INCHANGÉE
  Future<void> _viewBulletin(Map<String, dynamic> bulletin) async {
    try {
      final id = int.parse(bulletin['id'].toString());

      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Chargement du bulletin...'),
          duration: Duration(seconds: 2),
        ),
      );

      final bytes = await ApiService.fetchBulletinPdf(id);

      if (!mounted) return;

      final student = (bulletin['student_name'] ?? 'Élève').toString();
      final title = 'Bulletin - $student';

      await Navigator.of(context).push(
        MaterialPageRoute(
          builder: (_) => BulletinPdfScreen(
            pdfBytes: bytes,
            title: title,
          ),
        ),
      );
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Erreur lors de l’ouverture : $e'),
          duration: const Duration(seconds: 5),
        ),
      );
    }
  }

  // LOGIQUE D'ENREGISTREMENT INCHANGÉE
  Future<void> _saveBulletin(Map<String, dynamic> bulletin) async {
    if (_isSaving) return;

    setState(() {
      _isSaving = true;
    });

    try {
      final id = int.parse(bulletin['id'].toString());
      final bytes = await ApiService.fetchBulletinPdf(id);

      if (!mounted) return;

      final student = (bulletin['student_name'] ?? 'eleve')
          .toString()
          .replaceAll(RegExp(r'[\\/:*?"<>|]'), '_');

      final fileName = 'Bulletin_$student.pdf';

      final savedPath = await FlutterFileDialog.saveFile(
        params: SaveFileDialogParams(
          data: bytes,
          fileName: fileName,
          mimeTypesFilter: ['application/pdf'],
        ),
      );

      if (!mounted) return;

      if (savedPath == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Enregistrement annulé.')),
        );
        return;
      }

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Bulletin enregistré avec succès.'),
          duration: Duration(seconds: 4),
        ),
      );
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Erreur de téléchargement : $e'),
          duration: const Duration(seconds: 5),
        ),
      );
    } finally {
      if (mounted) {
        setState(() {
          _isSaving = false;
        });
      }
    }
  }

  // Helper SVG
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
                asset: 'assets/icons/file-text.svg',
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
                    'Mes bulletins',
                    style: TextStyle(
                      color: _black,
                      fontSize: 17,
                      fontWeight: FontWeight.bold,
                      letterSpacing: -0.3,
                    ),
                  ),
                  SizedBox(height: 2),
                  Text(
                    'Consultez vos résultats scolaires',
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
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 8),
            child: IconButton(
              onPressed: _isLoading ? null : _loadBulletins,
              tooltip: 'Actualiser',
              icon: _isLoading
                  ? const SizedBox(
                      width: 22,
                      height: 22,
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
          ),
        ],
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    // ── Chargement ──
    if (_isLoading) {
      return Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              width: 96,
              height: 96,
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              alignment: Alignment.center,
              child: _svg(
                asset: 'assets/icons/file-text.svg',
                color: _white,
                size: 42,
              ),
            ),
            const SizedBox(height: 20),
            const SizedBox(
              width: 28,
              height: 28,
              child: CircularProgressIndicator(
                strokeWidth: 2.5,
                color: _white,
              ),
            ),
            const SizedBox(height: 16),
            const Text(
              'Chargement des bulletins...',
              style: TextStyle(
                color: _white,
                fontSize: 13.5,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),
      );
    }

    // ── Erreur ──
    if (_error != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 96,
                height: 96,
                decoration: const BoxDecoration(
                  color: _black,
                  shape: BoxShape.circle,
                ),
                alignment: Alignment.center,
                child: _svg(
                  asset: 'assets/icons/cloud-off.svg',
                  color: _white,
                  size: 42,
                ),
              ),
              const SizedBox(height: 22),
              const Text(
                'Impossible de charger les bulletins',
                textAlign: TextAlign.center,
                style: TextStyle(
                  color: _white,
                  fontSize: 17,
                  fontWeight: FontWeight.bold,
                  letterSpacing: -0.3,
                ),
              ),
              const SizedBox(height: 10),
              Text(
                _error!,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  color: _white,
                  fontSize: 13.5,
                  height: 1.5,
                  fontWeight: FontWeight.w500,
                ),
              ),
              const SizedBox(height: 22),
              GestureDetector(
                onTap: _loadBulletins,
                child: Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 22,
                    vertical: 12,
                  ),
                  decoration: BoxDecoration(
                    color: _black,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      _svg(
                        asset: 'assets/icons/refresh.svg',
                        color: _white,
                        size: 16,
                      ),
                      const SizedBox(width: 8),
                      const Text(
                        'Réessayer',
                        style: TextStyle(
                          color: _white,
                          fontSize: 14,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      );
    }

    // ── Aucun bulletin ──
    if (_bulletins.isEmpty) {
      return RefreshIndicator(
        onRefresh: _loadBulletins,
        color: _white,
        child: ListView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(24),
          children: [
            const SizedBox(height: 80),
            Center(
              child: Container(
                width: 110,
                height: 110,
                decoration: const BoxDecoration(
                  color: _black,
                  shape: BoxShape.circle,
                ),
                alignment: Alignment.center,
                child: _svg(
                  asset: 'assets/icons/file-text.svg',
                  color: _white,
                  size: 48,
                ),
              ),
            ),
            const SizedBox(height: 26),
            const Text(
              'Aucun bulletin disponible',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: _white,
                fontSize: 18,
                fontWeight: FontWeight.bold,
                letterSpacing: -0.3,
              ),
            ),
            const SizedBox(height: 10),
            const Text(
              'Les bulletins apparaîtront ici après leur publication par l’administration.',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: _white,
                fontSize: 14,
                height: 1.6,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),
      );
    }

    // ── Liste des bulletins ──
    return RefreshIndicator(
      onRefresh: _loadBulletins,
      color: _white,
      child: ListView.separated(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(16),
        itemCount: _bulletins.length,
        separatorBuilder: (_, __) => const SizedBox(height: 12),
        itemBuilder: (context, index) {
          return _buildBulletinCard(_bulletins[index]);
        },
      ),
    );
  }

  Widget _buildBulletinCard(Map<String, dynamic> bulletin) {
    final studentName = bulletin['student_name']?.toString() ?? 'Élève';
    final term = bulletin['term']?.toString() ?? '';
    final schoolYear = bulletin['school_year']?.toString() ?? '';

    return Container(
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(
          color: _black.withOpacity(0.08),
          width: 1.0,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // En-tête : avatar + infos
            Row(
              children: [
                Container(
                  width: 54,
                  height: 54,
                  decoration: const BoxDecoration(
                    color: _orange,
                    shape: BoxShape.circle,
                  ),
                  padding: const EdgeInsets.all(14),
                  child: _svg(
                    asset: 'assets/icons/file-text.svg',
                    color: _black,
                    size: 26,
                  ),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        studentName,
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          color: _black,
                          fontSize: 15.5,
                          fontWeight: FontWeight.bold,
                          letterSpacing: -0.2,
                        ),
                      ),
                      const SizedBox(height: 7),
                      Wrap(
                        crossAxisAlignment: WrapCrossAlignment.center,
                        spacing: 8,
                        runSpacing: 5,
                        children: [
                          if (term.isNotEmpty)
                            Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 8,
                                vertical: 3,
                              ),
                              decoration: BoxDecoration(
                                color: _black,
                                borderRadius: BorderRadius.circular(6),
                              ),
                              child: Text(
                                term,
                                style: const TextStyle(
                                  color: _white,
                                  fontSize: 11,
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                            ),
                          if (schoolYear.isNotEmpty)
                            Text(
                              schoolYear,
                              style: const TextStyle(
                                color: _black,
                                fontSize: 12,
                                fontWeight: FontWeight.w500,
                              ),
                            ),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 14),
            // Actions
            Row(
              children: [
                // Bouton "Consulter"
                Expanded(
                  child: _ActionButton(
                    onTap: () => _viewBulletin(bulletin),
                    iconAsset: 'assets/icons/eye.svg',
                    label: 'Consulter',
                    filled: false,
                    svgBuilder: (asset, color, size) =>
                        _svg(asset: asset, color: color, size: size),
                  ),
                ),
                const SizedBox(width: 8),
                // Bouton "Télécharger"
                Expanded(
                  child: _ActionButton(
                    onTap: _isSaving ? null : () => _saveBulletin(bulletin),
                    iconAsset: 'assets/icons/download.svg',
                    label: _isSaving ? 'En cours...' : 'Télécharger',
                    filled: true,
                    isLoading: _isSaving,
                    svgBuilder: (asset, color, size) =>
                        _svg(asset: asset, color: color, size: size),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

// Bouton d'action (Consulter / Télécharger)
class _ActionButton extends StatefulWidget {
  final VoidCallback? onTap;
  final String iconAsset;
  final String label;
  final bool filled;
  final bool isLoading;
  final Widget Function(String asset, Color color, double size) svgBuilder;

  const _ActionButton({
    required this.onTap,
    required this.iconAsset,
    required this.label,
    required this.filled,
    required this.svgBuilder,
    this.isLoading = false,
  });

  @override
  State<_ActionButton> createState() => _ActionButtonState();
}

class _ActionButtonState extends State<_ActionButton> {
  bool _pressed = false;

  @override
  Widget build(BuildContext context) {
    final enabled = widget.onTap != null;

    final bgColor = widget.filled ? const Color(0xFF000000) : const Color(0xFFFFFFFF);
    final fgColor = widget.filled ? const Color(0xFFFFFFFF) : const Color(0xFF000000);
    final borderColor = widget.filled
        ? const Color(0xFF000000)
        : const Color(0xFF000000).withOpacity(0.2);

    return GestureDetector(
      onTapDown: enabled ? (_) => setState(() => _pressed = true) : null,
      onTapUp: enabled ? (_) => setState(() => _pressed = false) : null,
      onTapCancel: enabled ? () => setState(() => _pressed = false) : null,
      onTap: widget.onTap,
      child: AnimatedScale(
        scale: _pressed ? 0.97 : 1.0,
        duration: const Duration(milliseconds: 120),
        child: Container(
          padding: const EdgeInsets.symmetric(vertical: 13, horizontal: 6),
          decoration: BoxDecoration(
            color: enabled ? bgColor : bgColor.withOpacity(0.6),
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: borderColor, width: 1),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              if (widget.isLoading)
                SizedBox(
                  width: 18,
                  height: 18,
                  child: CircularProgressIndicator(
                    strokeWidth: 2,
                    color: fgColor,
                  ),
                )
              else
                widget.svgBuilder(
                  widget.iconAsset,
                  enabled ? fgColor : fgColor.withOpacity(0.5),
                  20,
                ),
              const SizedBox(width: 8),
              Flexible(
                child: Text(
                  widget.label,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: enabled ? fgColor : fgColor.withOpacity(0.5),
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    letterSpacing: -0.2,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}