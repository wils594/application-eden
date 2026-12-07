import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';

import '../../core/theme/app_theme.dart';

class ReglagesScreen extends StatefulWidget {
  const ReglagesScreen({super.key});

  @override
  State<ReglagesScreen> createState() => _ReglagesScreenState();
}

class _ReglagesScreenState extends State<ReglagesScreen> {
  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  // États inchangés
  bool notificationsEnabled = true;
  bool bulletinNotifications = true;
  bool announcementNotifications = true;
  bool messageNotifications = true;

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
            Container(
              width: 42,
              height: 42,
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              padding: const EdgeInsets.all(10),
              child: _svg(
                asset: 'assets/icons/settings.svg',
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
                  'Réglages',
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
                  'Préférences et sécurité',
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
            _buildHeader(),
            const SizedBox(height: 28),

            // Notifications
            _buildSectionTitle(context, 'Notifications'),
            _buildCard([
              _buildSwitchTile(
                iconAsset: 'assets/icons/bell.svg',
                title: 'Toutes les notifications',
                subtitle: 'Activer ou désactiver les alertes',
                value: notificationsEnabled,
                onChanged: (value) {
                  setState(() {
                    notificationsEnabled = value;
                    if (!value) {
                      bulletinNotifications = false;
                      announcementNotifications = false;
                      messageNotifications = false;
                    }
                  });
                },
              ),
              _buildDivider(context),
              _buildSwitchTile(
                iconAsset: 'assets/icons/document.svg',
                title: 'Bulletins scolaires',
                subtitle: 'Recevoir les alertes de publication',
                value: bulletinNotifications,
                onChanged: notificationsEnabled
                    ? (value) {
                        setState(() {
                          bulletinNotifications = value;
                        });
                      }
                    : null,
              ),
              _buildDivider(context),
              _buildSwitchTile(
                iconAsset: 'assets/icons/megaphone.svg',
                title: 'Annonces de l’école',
                subtitle: 'Être informé des activités et communiqués',
                value: announcementNotifications,
                onChanged: notificationsEnabled
                    ? (value) {
                        setState(() {
                          announcementNotifications = value;
                        });
                      }
                    : null,
              ),
              _buildDivider(context),
              _buildSwitchTile(
                iconAsset: 'assets/icons/chat.svg',
                title: 'Messages',
                subtitle: 'Recevoir les alertes de nouvelles réponses',
                value: messageNotifications,
                onChanged: notificationsEnabled
                    ? (value) {
                        setState(() {
                          messageNotifications = value;
                        });
                      }
                    : null,
              ),
            ]),

            const SizedBox(height: 24),

            // Apparence
            _buildSectionTitle(context, 'Apparence'),
            _buildCard([
              ValueListenableBuilder<bool>(
                valueListenable: AppTheme.isDarkMode,
                builder: (context, isDark, child) {
                  return _buildSwitchTile(
                    iconAsset: 'assets/icons/moon.svg',
                    title: 'Mode sombre',
                    subtitle: 'Préférer une interface sombre',
                    value: isDark,
                    onChanged: (value) async {
                      await AppTheme.setDarkMode(value);
                    },
                  );
                },
              ),
            ]),

            const SizedBox(height: 24),

            // Compte et sécurité
            _buildSectionTitle(context, 'Compte et sécurité'),
            _buildCard([
              _buildActionTile(
                iconAsset: 'assets/icons/lock.svg',
                title: 'Changer le mot de passe',
                subtitle: 'Protéger votre compte',
                onTap: () => _showMessage(
                  'Le changement de mot de passe sera connecté à Laravel.',
                ),
              ),
              _buildDivider(context),
              _buildActionTile(
                iconAsset: 'assets/icons/user.svg',
                title: 'Informations personnelles',
                subtitle: 'Consulter les informations de votre profil',
                onTap: () {
                  Navigator.pushNamed(context, '/profil');
                },
              ),
              _buildDivider(context),
              _buildActionTile(
                iconAsset: 'assets/icons/logout.svg',
                title: 'Se déconnecter',
                subtitle: 'Quitter votre compte École Eden',
                color: _black,
                onTap: _confirmLogout,
              ),
            ]),

            const SizedBox(height: 24),

            // À propos
            _buildSectionTitle(context, 'À propos'),
            _buildCard([
              _buildActionTile(
                iconAsset: 'assets/icons/info.svg',
                title: 'À propos d’École Eden',
                subtitle: 'Informations sur l’application',
                onTap: () {
                  showAboutDialog(
                    context: context,
                    applicationName: 'École Eden',
                    applicationVersion: '1.0.0',
                    applicationLegalese:
                        'Application de suivi scolaire et de '
                        'communication entre les parents et l’école.',
                  );
                },
              ),
              _buildDivider(context),
              _buildActionTile(
                iconAsset: 'assets/icons/shield.svg',
                title: 'Confidentialité',
                subtitle: 'Protection de vos informations',
                onTap: () => _showMessage(
                  'La politique de confidentialité sera ajoutée.',
                ),
              ),
            ]),

            const SizedBox(height: 24),
            const Center(
              child: Text(
                'École Eden · Version 1.0.0',
                style: TextStyle(
                  color: _white,
                  fontSize: 12,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  // Header : carte blanche avec zone orange
  Widget _buildHeader() {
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
                asset: 'assets/icons/settings.svg',
                color: _white,
                size: 40,
              ),
            ),
          ),
          const Padding(
            padding: EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Personnalisez votre espace',
                  style: TextStyle(
                    color: _black,
                    fontSize: 17,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  'Gérez vos préférences et la sécurité de votre compte.',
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

  Widget _buildSectionTitle(BuildContext context, String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        children: [
          Container(
            width: 4,
            height: 18,
            decoration: BoxDecoration(
              color: _white,
              borderRadius: BorderRadius.circular(4),
            ),
          ),
          const SizedBox(width: 10),
          Flexible(
            child: Text(
              title,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                color: _white,
                fontSize: 18,
                fontWeight: FontWeight.bold,
                letterSpacing: -0.3,
              ),
            ),
          ),
        ],
      ),
    );
  }

  // Carte blanche avec grands arrondis
  Widget _buildCard(List<Widget> children) {
    return Container(
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(
          color: _black.withOpacity(0.08),
          width: 1.0,
        ),
      ),
      child: Column(children: children),
    );
  }

  Widget _buildDivider(BuildContext context) {
    return Divider(
      height: 1,
      thickness: 1,
      indent: 66,
      color: _black.withOpacity(0.08),
    );
  }

  // Switch tile : icône dans un cercle orange
  Widget _buildSwitchTile({
    required String iconAsset,
    required String title,
    required String subtitle,
    required bool value,
    required ValueChanged<bool>? onChanged,
  }) {
    final active = onChanged != null;

    return SwitchListTile(
      contentPadding: const EdgeInsets.symmetric(
        horizontal: 16,
        vertical: 4,
      ),
      secondary: Container(
        width: 40,
        height: 40,
        decoration: BoxDecoration(
          color: active ? _orange : _black.withOpacity(0.1),
          shape: BoxShape.circle,
        ),
        padding: const EdgeInsets.all(10),
        child: _svg(
          asset: iconAsset,
          color: active ? _black : _black.withOpacity(0.4),
          size: 20,
        ),
      ),
      title: Text(
        title,
        maxLines: 1,
        overflow: TextOverflow.ellipsis,
        style: TextStyle(
          color: active ? _black : _black.withOpacity(0.4),
          fontSize: 14,
          fontWeight: FontWeight.w600,
        ),
      ),
      subtitle: Text(
        subtitle,
        maxLines: 2,
        overflow: TextOverflow.ellipsis,
        style: TextStyle(
          color: _black.withOpacity(0.6),
          fontSize: 12,
          height: 1.4,
          fontWeight: FontWeight.w500,
        ),
      ),
      value: value,
      activeTrackColor: _orange,
      activeColor: _black,
      onChanged: onChanged,
    );
  }

  // Action tile : icône dans un cercle orange ou noir
  Widget _buildActionTile({
    required String iconAsset,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
    Color? color,
  }) {
    final isDestructive = color != null;
    final itemColor = color ?? _black;

    return ListTile(
      contentPadding: const EdgeInsets.symmetric(
        horizontal: 16,
        vertical: 6,
      ),
      leading: Container(
        width: 40,
        height: 40,
        decoration: BoxDecoration(
          color: isDestructive ? _black : _orange,
          shape: BoxShape.circle,
        ),
        padding: const EdgeInsets.all(10),
        child: _svg(
          asset: iconAsset,
          color: isDestructive ? _white : _black,
          size: 20,
        ),
      ),
      title: Text(
        title,
        maxLines: 1,
        overflow: TextOverflow.ellipsis,
        style: TextStyle(
          color: isDestructive ? _black : _black,
          fontSize: 14,
          fontWeight: FontWeight.w600,
        ),
      ),
      subtitle: Text(
        subtitle,
        maxLines: 2,
        overflow: TextOverflow.ellipsis,
        style: TextStyle(
          color: _black.withOpacity(0.6),
          fontSize: 12,
          fontWeight: FontWeight.w500,
        ),
      ),
      trailing: _svg(
        asset: 'assets/icons/chevron_right.svg',
        color: _black,
        size: 18,
      ),
      onTap: onTap,
    );
  }

  void _showMessage(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(message)),
    );
  }

  void _confirmLogout() {
    showDialog<void>(
      context: context,
      builder: (dialogContext) => AlertDialog(
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(24),
        ),
        backgroundColor: _white,
        title: const Text(
          'Se déconnecter ?',
          style: TextStyle(color: _black, fontWeight: FontWeight.bold),
        ),
        content: const Text(
          'Voulez-vous vraiment quitter votre compte ?',
          style: TextStyle(color: _black),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(dialogContext),
            child: const Text(
              'Annuler',
              style: TextStyle(color: _black),
            ),
          ),
          TextButton(
            onPressed: () {
              Navigator.pop(dialogContext);
              _showMessage(
                'La déconnexion sera connectée à Laravel.',
              );
            },
            child: const Text(
              'Se déconnecter',
              style: TextStyle(
                color: _orange,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
        ],
      ),
    );
  }
}