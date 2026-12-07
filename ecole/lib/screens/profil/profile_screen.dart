import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  // Helper : SVG teinté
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
                asset: 'assets/icons/user.svg',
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
                  'Mon profil',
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
                  'Gérez vos informations',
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
          ],
        ),
      ),
      body: SafeArea(
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            _buildProfileHeader(context),
            const SizedBox(height: 28),
            _buildSectionTitle(context, 'Informations personnelles'),
            const SizedBox(height: 12),
            _buildInfoCard(context),
            const SizedBox(height: 24),
            _buildSectionTitle(context, 'Mon compte'),
            const SizedBox(height: 12),
            _buildMenuItem(
              context,
              iconAsset: 'assets/icons/lock.svg',
              title: 'Changer le mot de passe',
              onTap: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text(
                      'Cette fonctionnalité sera bientôt disponible.',
                    ),
                  ),
                );
              },
            ),
            const SizedBox(height: 10),
            _buildMenuItem(
              context,
              iconAsset: 'assets/icons/bell.svg',
              title: 'Notifications',
              onTap: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text(
                      'Cette fonctionnalité sera bientôt disponible.',
                    ),
                  ),
                );
              },
            ),
            const SizedBox(height: 10),
            _buildMenuItem(
              context,
              iconAsset: 'assets/icons/help.svg',
              title: 'Aide et assistance',
              onTap: () {
                Navigator.pushNamed(context, '/chat');
              },
            ),
            const SizedBox(height: 24),
            _buildLogoutButton(context),
            const SizedBox(height: 20),
            const Center(
              child: Text(
                'École Eden • Espace parents',
                style: TextStyle(
                  color: _white,
                  fontSize: 12,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  // En-tête du profil : carte blanche avec avatar orange
  Widget _buildProfileHeader(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(32),
        border: Border.all(
          color: _black.withOpacity(0.08),
          width: 1.0,
        ),
      ),
      child: Column(
        children: [
          // Avatar circulaire orange avec initiales noires
          Container(
            width: 88,
            height: 88,
            decoration: const BoxDecoration(
              color: _orange,
              shape: BoxShape.circle,
            ),
            alignment: Alignment.center,
            child: const Text(
              'NP',
              style: TextStyle(
                color: _black,
                fontSize: 28,
                fontWeight: FontWeight.bold,
                letterSpacing: 0.5,
              ),
            ),
          ),
          const SizedBox(height: 16),
          const Text(
            'Nom du parent',
            style: TextStyle(
              color: _black,
              fontSize: 20,
              fontWeight: FontWeight.bold,
              letterSpacing: -0.3,
            ),
          ),
          const SizedBox(height: 6),
          const Text(
            'Compte parent',
            style: TextStyle(
              color: _black,
              fontSize: 14,
              fontWeight: FontWeight.w500,
            ),
          ),
          const SizedBox(height: 14),
          // Badge "Espace parents" noir avec texte blanc
          Container(
            padding: const EdgeInsets.symmetric(
              horizontal: 12,
              vertical: 6,
            ),
            decoration: BoxDecoration(
              color: _black,
              borderRadius: BorderRadius.circular(20),
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Container(
                  width: 6,
                  height: 6,
                  decoration: const BoxDecoration(
                    color: _orange,
                    shape: BoxShape.circle,
                  ),
                ),
                const SizedBox(width: 6),
                const Text(
                  'Espace parents',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: _white,
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSectionTitle(BuildContext context, String title) {
    return Text(
      title,
      style: const TextStyle(
        color: _white,
        fontSize: 16,
        fontWeight: FontWeight.bold,
        letterSpacing: -0.2,
      ),
    );
  }

  // Carte des informations personnelles (blanche)
  Widget _buildInfoCard(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(
          color: _black.withOpacity(0.08),
          width: 1.0,
        ),
      ),
      child: Column(
        children: [
          _InfoRow(
            iconAsset: 'assets/icons/user.svg',
            label: 'Nom complet',
            value: 'À renseigner',
          ),
          Divider(height: 24, color: _black.withOpacity(0.08)),
          _InfoRow(
            iconAsset: 'assets/icons/email.svg',
            label: 'Adresse e-mail',
            value: 'À renseigner',
          ),
          Divider(height: 24, color: _black.withOpacity(0.08)),
          _InfoRow(
            iconAsset: 'assets/icons/phone.svg',
            label: 'Téléphone',
            value: 'À renseigner',
          ),
        ],
      ),
    );
  }

  // Élément de menu (carte blanche avec icône dans un cercle orange)
  Widget _buildMenuItem(
    BuildContext context, {
    required String iconAsset,
    required String title,
    required VoidCallback onTap,
  }) {
    return Material(
      color: _white,
      borderRadius: BorderRadius.circular(20),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(20),
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            border: Border.all(
              color: _black.withOpacity(0.08),
              width: 1.0,
            ),
          ),
          child: Row(
            children: [
              // Icône dans un cercle orange
              Container(
                width: 40,
                height: 40,
                decoration: const BoxDecoration(
                  color: _orange,
                  shape: BoxShape.circle,
                ),
                padding: const EdgeInsets.all(10),
                child: _svg(
                  asset: iconAsset,
                  color: _black,
                  size: 20,
                ),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Text(
                  title,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    color: _black,
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                  ),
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

  // Bouton de déconnexion (fond noir, texte/icône blancs)
  Widget _buildLogoutButton(BuildContext context) {
    return Material(
      color: Colors.transparent,
      borderRadius: BorderRadius.circular(16),
      child: InkWell(
        onTap: () {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text(
                'La déconnexion sera connectée à Laravel.',
              ),
            ),
          );
        },
        borderRadius: BorderRadius.circular(16),
        child: Container(
          padding: const EdgeInsets.symmetric(vertical: 15),
          decoration: BoxDecoration(
            color: _black,
            borderRadius: BorderRadius.circular(16),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              _svg(
                asset: 'assets/icons/logout.svg',
                color: _white,
                size: 20,
              ),
              const SizedBox(width: 10),
              const Flexible(
                child: Text(
                  'Se déconnecter',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: _white,
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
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

// Ligne d'information (icône dans un cercle orange)
class _InfoRow extends StatelessWidget {
  final String iconAsset;
  final String label;
  final String value;

  const _InfoRow({
    required this.iconAsset,
    required this.label,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        // Icône dans un petit cercle orange
        Container(
          width: 40,
          height: 40,
          decoration: const BoxDecoration(
            color: Color(0xFFE67E22),
            shape: BoxShape.circle,
          ),
          padding: const EdgeInsets.all(10),
          child: SvgPicture.asset(
            iconAsset,
            colorFilter: const ColorFilter.mode(
              Color(0xFF000000),
              BlendMode.srcIn,
            ),
          ),
        ),
        const SizedBox(width: 12),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                label,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  color: Color(0xFF000000),
                  fontSize: 12,
                  fontWeight: FontWeight.w500,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                value,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  color: Color(0xFF000000),
                  fontSize: 14,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }
}