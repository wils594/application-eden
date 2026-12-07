import 'dart:typed_data';

import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:pdfrx/pdfrx.dart';

class BulletinPdfScreen extends StatelessWidget {
  final Uint8List pdfBytes;
  final String title;

  const BulletinPdfScreen({
    super.key,
    required this.pdfBytes,
    required this.title,
  });

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  // Helper SVG teinté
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
        titleSpacing: 8,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(bottom: Radius.circular(24)),
        ),
        leading: IconButton(
          tooltip: 'Retour',
          onPressed: () => Navigator.pop(context),
          icon: _svg(
            asset: 'assets/icons/arrow_left.svg',
            color: _black,
            size: 22,
          ),
        ),
        title: Row(
          children: [
            // Logo circulaire noir
            Container(
              width: 38,
              height: 38,
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              padding: const EdgeInsets.all(9),
              child: _svg(
                asset: 'assets/icons/file-text.svg',
                color: _white,
                size: 20,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                title,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  color: _black,
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                  letterSpacing: -0.3,
                ),
              ),
            ),
          ],
        ),
      ),

      // Lecteur PDF (logique inchangée)
      body: PdfViewer.data(
        pdfBytes,
        sourceName: '$title.pdf',
        params: PdfViewerParams(
          backgroundColor: _orange,

          // Écran de chargement
          loadingBannerBuilder: (context, bytesDownloaded, totalBytes) {
            return Center(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  // Icône dans un cercle noir
                  Container(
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
                  const SizedBox(height: 24),
                  // Spinner blanc
                  const SizedBox(
                    width: 28,
                    height: 28,
                    child: CircularProgressIndicator(
                      strokeWidth: 2.5,
                      color: _white,
                    ),
                  ),
                  const SizedBox(height: 18),
                  const Text(
                    'Chargement du bulletin PDF...',
                    style: TextStyle(
                      color: _white,
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      letterSpacing: -0.2,
                    ),
                  ),
                  const SizedBox(height: 6),
                  const Text(
                    'Le document sera bientôt affiché.',
                    style: TextStyle(
                      color: _white,
                      fontSize: 12.5,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ],
              ),
            );
          },

          // Écran d'erreur
          errorBannerBuilder: (context, error, stackTrace, documentRef) {
            return Center(
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    // Icône dans un cercle noir
                    Container(
                      width: 96,
                      height: 96,
                      decoration: const BoxDecoration(
                        color: _black,
                        shape: BoxShape.circle,
                      ),
                      alignment: Alignment.center,
                      child: _svg(
                        asset: 'assets/icons/file-x.svg',
                        color: _white,
                        size: 42,
                      ),
                    ),
                    const SizedBox(height: 22),
                    const Text(
                      'Impossible d’afficher le bulletin',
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
                      '$error',
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        color: _white,
                        fontSize: 13.5,
                        height: 1.5,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        ),
      ),
    );
  }
}