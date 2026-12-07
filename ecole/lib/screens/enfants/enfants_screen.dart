import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import '../../services/api_service.dart';

class EnfantsScreen extends StatefulWidget {
  const EnfantsScreen({super.key});

  @override
  State<EnfantsScreen> createState() => _EnfantsScreenState();
}

class _EnfantsScreenState extends State<EnfantsScreen> {
  List<Map<String, dynamic>> enfants = [];
  bool isLoading = true;
  String? erreur;

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  @override
  void initState() {
    super.initState();
    chargerEnfants();
  }

  // LOGIQUE API INCHANGÉE
  Future<void> chargerEnfants() async {
    try {
      final response = await ApiService.get('/enfants');
      final donnees = response['data'] as List<dynamic>? ?? [];

      if (!mounted) return;

      setState(() {
        enfants = donnees
            .map((e) => Map<String, dynamic>.from(e as Map))
            .toList();
        isLoading = false;
        erreur = null;
      });
    } catch (e) {
      if (!mounted) return;

      setState(() {
        erreur = e.toString().replaceFirst('Exception: ', '');
        isLoading = false;
      });
    }
  }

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

  // Détecte le genre de l'enfant (logique inchangée)
  String _detecterGenre(Map<String, dynamic> enfant) {
    final valeur = (
      enfant['gender'] ??
      enfant['sexe'] ??
      enfant['sex'] ??
      enfant['genre'] ??
      ''
    ).toString().toLowerCase().trim();

    if (valeur == 'f' ||
        valeur == 'female' ||
        valeur == 'fille' ||
        valeur == 'femme' ||
        valeur.startsWith('f')) {
      return 'fille';
    }

    return 'garcon';
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      // Fond orange vif comme l'écran central de référence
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
                asset: 'assets/icons/school.svg',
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
                  'Mes enfants',
                  style: TextStyle(
                    color: _black,
                    fontSize: 17,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                SizedBox(height: 2),
                Text(
                  'Suivez leur parcours scolaire',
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
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildWelcomeCard(),
              const SizedBox(height: 28),
              const Text(
                'Liste de mes enfants',
                style: TextStyle(
                  color: _white,
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                  letterSpacing: -0.3,
                ),
              ),
              const SizedBox(height: 8),
              const Text(
                'Retrouvez ici les informations scolaires de vos enfants.',
                style: TextStyle(
                  color: _white,
                  fontSize: 14,
                  height: 1.5,
                  fontWeight: FontWeight.w500,
                ),
              ),
              const SizedBox(height: 24),
              _buildChildrenList(context),
            ],
          ),
        ),
      ),
    );
  }

  // Carte de bienvenue : Blanche avec une zone orange
  Widget _buildWelcomeCard() {
    return Container(
      width: double.infinity,
      decoration: BoxDecoration(
        color: _white,
        borderRadius: BorderRadius.circular(32),
      ),
      child: Column(
        children: [
          // Zone supérieure orange avec icône
          Container(
            height: 100,
            width: double.infinity,
            decoration: const BoxDecoration(
              color: _orange,
              borderRadius: BorderRadius.vertical(
                top: Radius.circular(32),
              ),
            ),
            child: Center(
              child: _svg(
                asset: 'assets/icons/family.svg',
                color: _white,
                size: 44,
              ),
            ),
          ),
          // Zone inférieure blanche avec texte
          Padding(
            padding: const EdgeInsets.all(20),
            child: const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'La réussite de vos enfants',
                  style: TextStyle(
                    color: _black,
                    fontSize: 17,
                    fontWeight: FontWeight.bold,
                    letterSpacing: -0.3,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  'Consultez leurs classes, leurs informations et leurs résultats scolaires depuis votre espace parent.',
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

  // État vide : Carte blanche avec icône dans un cercle orange
  Widget _buildEmptyState() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 35),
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
              color: _orange,
              shape: BoxShape.circle,
            ),
            alignment: Alignment.center,
            child: _svg(
              asset: 'assets/icons/users.svg',
              color: _black,
              size: 34,
            ),
          ),
          const SizedBox(height: 22),
          const Text(
            'Aucun enfant affiché',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: _black,
              fontSize: 18,
              fontWeight: FontWeight.bold,
              letterSpacing: -0.3,
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            'Les enfants associés à votre compte apparaîtront ici dès que l’administration aura enregistré leur dossier.',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: _black,
              fontSize: 14,
              height: 1.6,
              fontWeight: FontWeight.w500,
            ),
          ),
          const SizedBox(height: 20),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            decoration: BoxDecoration(
              color: _black,
              borderRadius: BorderRadius.circular(10),
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                _svg(
                  asset: 'assets/icons/info.svg',
                  color: _white,
                  size: 16,
                ),
                const SizedBox(width: 8),
                const Flexible(
                  child: Text(
                    'Données à charger depuis l’API',
                    style: TextStyle(
                      color: _white,
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // Liste des enfants
  Widget _buildChildrenList(BuildContext context) {
    // Chargement
    if (isLoading) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(30),
          child: CircularProgressIndicator(color: _white),
        ),
      );
    }

    // Erreur
    if (erreur != null) {
      return Center(
        child: Container(
          padding: const EdgeInsets.all(24),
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
              Text(
                erreur!,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  color: _black,
                  fontSize: 14,
                  fontWeight: FontWeight.w500,
                ),
              ),
              const SizedBox(height: 18),
              // Bouton Réessayer noir
              GestureDetector(
                onTap: () {
                  setState(() {
                    isLoading = true;
                    erreur = null;
                  });
                  chargerEnfants();
                },
                child: Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 20,
                    vertical: 11,
                  ),
                  decoration: BoxDecoration(
                    color: _black,
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      _svg(
                        asset: 'assets/icons/refresh.svg',
                        color: _white,
                        size: 15,
                      ),
                      const SizedBox(width: 8),
                      const Text(
                        'Réessayer',
                        style: TextStyle(
                          color: _white,
                          fontSize: 13.5,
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

    // Aucun enfant
    if (enfants.isEmpty) {
      return _buildEmptyState();
    }

    // Liste des enfants
    return Column(
      children: List.generate(enfants.length, (index) {
        final enfant = enfants[index];
        final prenom = enfant['first_name']?.toString() ?? '';
        final nom = enfant['last_name']?.toString() ?? '';
        final nomComplet = '$prenom $nom'.trim();
        final classe = enfant['class_name']?.toString() ?? 'Non renseignée';
        final matricule = enfant['matricule']?.toString() ?? 'Non renseigné';

        final genre = _detecterGenre(enfant);

        return _buildChildCard(
          context: context,
          nomComplet: nomComplet,
          classe: classe,
          matricule: matricule,
          avatarAsset: genre == 'fille'
              ? 'assets/icons/girl.svg'
              : 'assets/icons/boy.svg',
        );
      }),
    );
  }

  // Carte enfant style "portrait de l'image"
  Widget _buildChildCard({
    required BuildContext context,
    required String nomComplet,
    required String classe,
    required String matricule,
    required String avatarAsset,
  }) {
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
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          children: [
            // Avatar dans une forme organique (cercle orange avec bordure noire)
            Container(
              width: 64,
              height: 64,
              decoration: const BoxDecoration(
                color: _orange,
                shape: BoxShape.circle,
              ),
              padding: const EdgeInsets.all(14),
              child: SvgPicture.asset(
                avatarAsset,
                colorFilter: const ColorFilter.mode(
                  _black,
                  BlendMode.srcIn,
                ),
              ),
            ),
            const SizedBox(width: 16),
            // Infos
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    nomComplet.isEmpty ? 'Nom non renseigné' : nomComplet,
                    style: const TextStyle(
                      color: _black,
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      letterSpacing: -0.2,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 8),
                  // Badge classe noir
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 9,
                      vertical: 4,
                    ),
                    decoration: BoxDecoration(
                      color: _black,
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      classe,
                      style: const TextStyle(
                        color: _white,
                        fontSize: 11.5,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                  const SizedBox(height: 8),
                  // Matricule
                  Row(
                    children: [
                      _svg(
                        asset: 'assets/icons/badge.svg',
                        color: _black,
                        size: 13,
                      ),
                      const SizedBox(width: 5),
                      Expanded(
                        child: Text(
                          matricule,
                          style: const TextStyle(
                            color: _black,
                            fontSize: 12,
                            fontWeight: FontWeight.w500,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            // Chevron
            _svg(
              asset: 'assets/icons/chevron_right.svg',
              color: _black,
              size: 20,
            ),
          ],
        ),
      ),
    );
  }
}