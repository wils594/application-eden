import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';

class HomeScreen extends StatefulWidget {
  final String parentName;

  const HomeScreen({
    super.key,
    this.parentName = 'Parent',
  });

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _selectedIndex = 0;

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  final List<_MenuItem> _menuItems = const [
    _MenuItem(title: 'Accueil', iconAsset: 'assets/icons/home.svg'),
    _MenuItem(title: 'Enfants', iconAsset: 'assets/icons/family.svg'),
    _MenuItem(title: 'Bulletins', iconAsset: 'assets/icons/document.svg'),
    _MenuItem(title: 'Annonces', iconAsset: 'assets/icons/megaphone.svg'),
    _MenuItem(title: 'Messages', iconAsset: 'assets/icons/chat.svg'),
    _MenuItem(title: 'Profil', iconAsset: 'assets/icons/user.svg'),
    _MenuItem(title: 'Réglages', iconAsset: 'assets/icons/settings.svg'),
  ];

  // Helper pour les SVG
  Widget _svg(String asset, {Color? color, double size = 22}) {
    return SvgPicture.asset(
      asset,
      width: size,
      height: size,
      colorFilter: ColorFilter.mode(
        color ?? _black,
        BlendMode.srcIn,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _orange,

      // AppBar blanche avec texte noir pour contraster avec le fond orange
      appBar: AppBar(
        backgroundColor: _white,
        elevation: 0,
        scrolledUnderElevation: 0,
        automaticallyImplyLeading: false,
        titleSpacing: 20,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(bottom: Radius.circular(24)),
        ),
        title: Row(
          children: [
            // Logo circulaire noir
            Container(
              width: 40,
              height: 40,
              decoration: const BoxDecoration(
                color: _black,
                shape: BoxShape.circle,
              ),
              padding: const EdgeInsets.all(10),
              child: _svg(
                'assets/icons/school.svg',
                color: _white,
                size: 20,
              ),
            ),
            const SizedBox(width: 12),
            const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  'École Eden',
                  style: TextStyle(
                    color: _black,
                    fontSize: 17,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                Text(
                  'Espace parent',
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
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 12),
            child: GestureDetector(
              onTap: _showNotifications,
              child: Container(
                padding: const EdgeInsets.all(10),
                decoration: const BoxDecoration(
                  color: _orange,
                  shape: BoxShape.circle,
                ),
                child: _svg(
                  'assets/icons/bell.svg',
                  color: _white,
                  size: 20,
                ),
              ),
            ),
          ),
        ],
      ),

      // Transition simple
      body: AnimatedSwitcher(
        duration: const Duration(milliseconds: 300),
        switchInCurve: Curves.easeOut,
        switchOutCurve: Curves.easeIn,
        transitionBuilder: (child, animation) {
          return FadeTransition(opacity: animation, child: child);
        },
        child: KeyedSubtree(
          key: ValueKey(_selectedIndex),
          child: _buildCurrentPage(),
        ),
      ),

      // Menu inférieur style image (Noir avec item actif en Blanc)
      bottomNavigationBar: _buildBottomMenu(),
    );
  }

  Widget _buildCurrentPage() {
    if (_selectedIndex == 0) {
      return _buildHomePage();
    }
    return _buildComingSoonPage(
      _menuItems[_selectedIndex].title,
      _menuItems[_selectedIndex].iconAsset,
    );
  }

  Widget _buildHomePage() {
    return SafeArea(
      child: SingleChildScrollView(
        padding: const EdgeInsets.fromLTRB(20, 20, 20, 25),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // En-tête de salutation
            Text(
              'Bonjour, ${widget.parentName} !',
              style: const TextStyle(
                color: _white,
                fontSize: 27,
                fontWeight: FontWeight.bold,
                letterSpacing: -0.5,
              ),
            ),
            const SizedBox(height: 8),
            const Text(
              'Ravi de vous revoir dans votre espace parent.',
              style: TextStyle(
                color: _white,
                fontSize: 16,
                height: 1.4,
                fontWeight: FontWeight.w500,
              ),
            ),
            const SizedBox(height: 25),

            // CARTE PRINCIPALE : Inspirée du centre de l'image
            // Une carte blanche avec un grand arrondi, contenant une zone noire
            Container(
              width: double.infinity,
              decoration: BoxDecoration(
                color: _white,
                borderRadius: BorderRadius.circular(32),
              ),
              child: Column(
                children: [
                  // Zone supérieure : image/svg avec fond orange clair
                  Container(
                    height: 120,
                    width: double.infinity,
                    decoration: const BoxDecoration(
                      color: _orange,
                      borderRadius: BorderRadius.vertical(
                        top: Radius.circular(32),
                      ),
                    ),
                    child: Center(
                      child: _svg(
                        'assets/icons/school.svg',
                        color: _white,
                        size: 50,
                      ),
                    ),
                  ),
                  // Zone inférieure : texte sur fond blanc
                  Padding(
                    padding: const EdgeInsets.all(20),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Votre espace scolaire',
                          style: TextStyle(
                            color: _black,
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                            letterSpacing: -0.3,
                          ),
                        ),
                        const SizedBox(height: 6),
                        const Text(
                          'Retrouvez facilement les informations importantes concernant vos enfants.',
                          style: TextStyle(
                            color: _black,
                            fontSize: 13,
                            height: 1.4,
                          ),
                        ),
                        const SizedBox(height: 16),
                        // Bouton noir avec texte blanc (comme "Booking Now")
                        Container(
                          padding: const EdgeInsets.symmetric(
                            horizontal: 20,
                            vertical: 12,
                          ),
                          decoration: BoxDecoration(
                            color: _black,
                            borderRadius: BorderRadius.circular(24),
                          ),
                          child: const Text(
                            'Explorer',
                            style: TextStyle(
                              color: _white,
                              fontSize: 13,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 28),

            // Titre de section avec badge orange
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Votre suivi scolaire',
                  style: TextStyle(
                    color: _white,
                    fontSize: 19,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 10,
                    vertical: 4,
                  ),
                  decoration: BoxDecoration(
                    color: _black,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Text(
                    '4',
                    style: TextStyle(
                      color: _white,
                      fontSize: 12,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 15),

            // GRILLE DE CARTES STYLE "IMAGE DE DROITE"
            // Cartes blanches avec icône dans un cercle noir/orange
            Row(
              children: [
                Expanded(
                  child: _InfoCard(
                    iconAsset: 'assets/icons/family.svg',
                    title: 'Mes enfants',
                    subtitle: 'Suivre leur scolarité',
                    svgBuilder: _svg,
                    onTap: () {},
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: _InfoCard(
                    iconAsset: 'assets/icons/document.svg',
                    title: 'Bulletins',
                    subtitle: 'Consulter les résultats',
                    svgBuilder: _svg,
                    onTap: () {},
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: _InfoCard(
                    iconAsset: 'assets/icons/megaphone.svg',
                    title: 'Annonces',
                    subtitle: 'Actualités de l’école',
                    svgBuilder: _svg,
                    onTap: () {},
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: _InfoCard(
                    iconAsset: 'assets/icons/chat.svg',
                    title: 'Messages',
                    subtitle: 'Échanger avec l’école',
                    svgBuilder: _svg,
                    onTap: () {},
                  ),
                ),
              ],
            ),
            const SizedBox(height: 30),

            // Bandeau info style "carte noire" (comme la barre de sélection en bas de l'image)
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(18),
              decoration: BoxDecoration(
                color: _black,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Row(
                children: [
                  Container(
                    width: 42,
                    height: 42,
                    decoration: const BoxDecoration(
                      color: _orange,
                      shape: BoxShape.circle,
                    ),
                    padding: const EdgeInsets.all(10),
                    child: _svg(
                      'assets/icons/info.svg',
                      color: _white,
                      size: 22,
                    ),
                  ),
                  const SizedBox(width: 13),
                  const Expanded(
                    child: Text(
                      'Les informations importantes de l’école apparaîtront ici.',
                      style: TextStyle(
                        color: _white,
                        fontSize: 13,
                        height: 1.4,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildComingSoonPage(String title, String iconAsset) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(30),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            // Icône dans une carte noire arrondie (style bouton de l'image)
            Container(
              width: 88,
              height: 88,
              decoration: BoxDecoration(
                color: _black,
                borderRadius: BorderRadius.circular(26),
              ),
              padding: const EdgeInsets.all(24),
              child: _svg(iconAsset, color: _white, size: 40),
            ),
            const SizedBox(height: 22),
            Text(
              title,
              style: const TextStyle(
                color: _white,
                fontSize: 22,
                fontWeight: FontWeight.bold,
                letterSpacing: -0.3,
              ),
            ),
            const SizedBox(height: 8),
            const Text(
              'Cette fonctionnalité sera bientôt disponible.',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: _white,
                fontSize: 14,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBottomMenu() {
    return Container(
      padding: const EdgeInsets.only(top: 8, bottom: 8),
      decoration: const BoxDecoration(
        color: _black,
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: SafeArea(
        top: false,
        child: LayoutBuilder(
          builder: (context, constraints) {
            final itemWidth = (constraints.maxWidth - 16) / 4;

            return Wrap(
              alignment: WrapAlignment.center,
              runAlignment: WrapAlignment.center,
              spacing: 0,
              runSpacing: 5,
              children: List.generate(
                _menuItems.length,
                (index) {
                  final item = _menuItems[index];
                  final selected = _selectedIndex == index;

                  return SizedBox(
                    width: itemWidth,
                    height: 54,
                    child: GestureDetector(
                      onTap: () {
                        // LOGIQUE DE NAVIGATION INTACTE
                        switch (index) {
                          case 0:
                            setState(() => _selectedIndex = 0);
                            break;
                          case 1:
                            Navigator.pushNamed(context, '/enfants');
                            break;
                          case 2:
                            Navigator.pushNamed(context, '/bulletins');
                            break;
                          case 3:
                            Navigator.pushNamed(context, '/annonces');
                            break;
                          case 4:
                            Navigator.pushNamed(context, '/chat');
                            break;
                          case 5:
                            Navigator.pushNamed(context, '/profil');
                            break;
                          case 6:
                            Navigator.pushNamed(context, '/reglages');
                            break;
                        }
                      },
                      behavior: HitTestBehavior.opaque,
                      child: Container(
                        margin: const EdgeInsets.symmetric(horizontal: 3),
                        decoration: BoxDecoration(
                          color: selected ? _white : Colors.transparent,
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            _svg(
                              item.iconAsset,
                              color: selected ? _black : _white,
                              size: 21,
                            ),
                            const SizedBox(height: 3),
                            Text(
                              item.title,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              textAlign: TextAlign.center,
                              style: TextStyle(
                                fontSize: 10,
                                fontWeight: selected
                                    ? FontWeight.bold
                                    : FontWeight.w500,
                                color: selected ? _black : _white,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  );
                },
              ),
            );
          },
        ),
      ),
    );
  }

  void _showNotifications() {
    showModalBottomSheet(
      context: context,
      backgroundColor: _white,
      showDragHandle: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      builder: (context) {
        return Padding(
          padding: const EdgeInsets.fromLTRB(20, 10, 20, 30),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    width: 40,
                    height: 40,
                    decoration: const BoxDecoration(
                      color: _orange,
                      shape: BoxShape.circle,
                    ),
                    padding: const EdgeInsets.all(10),
                    child: _svg(
                      'assets/icons/bell.svg',
                      color: _white,
                      size: 20,
                    ),
                  ),
                  const SizedBox(width: 12),
                  const Text(
                    'Notifications',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                      color: _black,
                      letterSpacing: -0.3,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 24),
              Center(
                child: Column(
                  children: [
                    Container(
                      width: 64,
                      height: 64,
                      decoration: const BoxDecoration(
                        color: _black,
                        shape: BoxShape.circle,
                      ),
                      padding: const EdgeInsets.all(20),
                      child: _svg(
                        'assets/icons/bell_off.svg',
                        color: _white,
                        size: 24,
                      ),
                    ),
                    const SizedBox(height: 14),
                    const Text(
                      'Aucune nouvelle notification.',
                      style: TextStyle(
                        color: _black,
                        fontSize: 14,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }
}

// Widget de carte d'information style "image de droite"
// Forme : Fond blanc, bordure noire subtile, icône dans un cercle orange
class _InfoCard extends StatelessWidget {
  final String iconAsset;
  final String title;
  final String subtitle;
  final Widget Function(String asset, {Color? color, double size}) svgBuilder;
  final VoidCallback onTap;

  const _InfoCard({
    required this.iconAsset,
    required this.title,
    required this.subtitle,
    required this.svgBuilder,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: const Color(0xFFFFFFFF), // Blanc
          borderRadius: BorderRadius.circular(24), // Grand arrondi
          border: Border.all(
            color: const Color(0xFF000000).withOpacity(0.08), // Bordure noire subtile
            width: 1.0,
          ),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Icône dans un cercle orange (style "blob" de l'image)
            Container(
              width: 44,
              height: 44,
              decoration: const BoxDecoration(
                color: Color(0xFFE67E22), // Orange
                shape: BoxShape.circle,
              ),
              padding: const EdgeInsets.all(11),
              child: svgBuilder(
                iconAsset,
                color: const Color(0xFF000000), // Noir
                size: 22,
              ),
            ),
            const SizedBox(height: 13),
            Text(
              title,
              style: const TextStyle(
                color: Color(0xFF000000), // Noir
                fontSize: 14,
                fontWeight: FontWeight.bold,
                letterSpacing: -0.2,
              ),
            ),
            const SizedBox(height: 4),
            Text(
              subtitle,
              style: const TextStyle(
                color: Color(0xFF000000), // Noir
                fontSize: 11,
                height: 1.3,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _MenuItem {
  final String title;
  final String iconAsset;

  const _MenuItem({
    required this.title,
    required this.iconAsset,
  });
}