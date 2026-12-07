import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_svg/flutter_svg.dart';

import '../../core/routes/app_routes.dart';
import '../../services/auth_service.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen>
    with TickerProviderStateMixin {
  final _formKey = GlobalKey<FormState>();

  final _phoneController = TextEditingController();
  final _codeController = TextEditingController();

  bool _obscureCode = true;
  bool _isLoading = false;

  // Palette stricte : Orange, Blanc, Noir
  static const Color _orange = Color(0xFFE67E22);
  static const Color _black = Color(0xFF000000);
  static const Color _white = Color(0xFFFFFFFF);

  @override
  void dispose() {
    _phoneController.dispose();
    _codeController.dispose();
    super.dispose();
  }

  // Connexion parent (logique inchangée)
  Future<void> _login() async {
    if (!_formKey.currentState!.validate()) {
      return;
    }

    setState(() {
      _isLoading = true;
    });

    try {
      final response = await AuthService.login(
        phone: _phoneController.text.trim(),
        code: _codeController.text.trim(),
      );

      if (!mounted) return;

      debugPrint('Connexion réussie : ${response['user']}');

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Connexion réussie.'),
          backgroundColor: Colors.green,
        ),
      );

      Navigator.pushReplacementNamed(
        context,
        AppRoutes.home,
      );
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            e.toString().replaceFirst('Exception: ', ''),
          ),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  // Affiche une icône SVG avec la couleur souhaitée
  Widget _svg({
    required String asset,
    required Color color,
    double size = 20,
  }) {
    return SvgPicture.asset(
      asset,
      width: size,
      height: size,
      colorFilter: ColorFilter.mode(
        color,
        BlendMode.srcIn,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      // Fond orange vif, comme l'écran central de référence
      backgroundColor: _orange,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.symmetric(
            horizontal: 24,
            vertical: 24,
          ),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const SizedBox(height: 20),

                // Logo de l'école
                Center(
                  child: _FadeSlideIn(
                    delay: 0,
                    child: _buildLogo(),
                  ),
                ),

                const SizedBox(height: 24),

                _FadeSlideIn(
                  delay: 80,
                  child: const Text(
                    'Bienvenue sur',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: 15,
                      color: _white,
                      fontWeight: FontWeight.w500,
                      letterSpacing: 0.3,
                    ),
                  ),
                ),

                const SizedBox(height: 4),

                _FadeSlideIn(
                  delay: 140,
                  child: const Text(
                    'École Eden',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: 34,
                      fontWeight: FontWeight.bold,
                      color: _white,
                      letterSpacing: -1,
                    ),
                  ),
                ),

                const SizedBox(height: 8),

                _FadeSlideIn(
                  delay: 200,
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Container(
                        width: 6,
                        height: 6,
                        decoration: const BoxDecoration(
                          color: _black,
                          shape: BoxShape.circle,
                        ),
                      ),
                      const SizedBox(width: 8),
                      const Text(
                        'Espace Parent',
                        style: TextStyle(
                          fontSize: 14,
                          color: _white,
                          fontWeight: FontWeight.w600,
                          letterSpacing: 0.5,
                        ),
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 44),

                // Carte de connexion blanche avec coins arrondis
                _FadeSlideIn(
                  delay: 260,
                  child: Container(
                    padding: const EdgeInsets.all(24),
                    decoration: BoxDecoration(
                      color: _white,
                      borderRadius: BorderRadius.circular(32),
                      boxShadow: [
                        BoxShadow(
                          color: _black.withOpacity(0.15),
                          blurRadius: 30,
                          offset: const Offset(0, 12),
                        ),
                      ],
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.stretch,
                      children: [
                        // En-tête de la carte
                        Row(
                          children: [
                            Container(
                              width: 4,
                              height: 22,
                              decoration: BoxDecoration(
                                color: _orange,
                                borderRadius: BorderRadius.circular(4),
                              ),
                            ),
                            const SizedBox(width: 10),
                            const Text(
                              'Connexion',
                              style: TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.bold,
                                color: _black,
                                letterSpacing: -0.4,
                              ),
                            ),
                          ],
                        ),

                        const SizedBox(height: 6),

                        Text(
                          'Connectez-vous pour accéder à votre espace.',
                          style: TextStyle(
                            fontSize: 13.5,
                            color: _black.withOpacity(0.6),
                            height: 1.4,
                            fontWeight: FontWeight.w500,
                          ),
                        ),

                        const SizedBox(height: 22),

                        // Champ numéro de téléphone
                        TextFormField(
                          controller: _phoneController,
                          keyboardType: TextInputType.phone,
                          inputFormatters: [
                            FilteringTextInputFormatter.digitsOnly,
                            LengthLimitingTextInputFormatter(30),
                          ],
                          enabled: !_isLoading,
                          style: const TextStyle(
                            color: _black,
                            fontWeight: FontWeight.w600,
                            fontSize: 14.5,
                          ),
                          decoration: InputDecoration(
                            labelText: 'Numéro de téléphone',
                            hintText: 'Ex : 70381818',
                            labelStyle: TextStyle(
                              color: _black.withOpacity(0.5),
                              fontWeight: FontWeight.w500,
                            ),
                            floatingLabelStyle: const TextStyle(
                              color: _orange,
                              fontWeight: FontWeight.w600,
                            ),
                            filled: true,
                            fillColor: _white,
                            prefixIcon: const Icon(
                              Icons.phone_rounded,
                              color: _black,
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 16,
                              vertical: 18,
                            ),
                            enabledBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: BorderSide(
                                color: _black.withOpacity(0.15),
                                width: 1.5,
                              ),
                            ),
                            focusedBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: const BorderSide(
                                color: _orange,
                                width: 2,
                              ),
                            ),
                            errorBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: const BorderSide(
                                color: _black,
                                width: 1.5,
                              ),
                            ),
                            focusedErrorBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: const BorderSide(
                                color: _black,
                                width: 2,
                              ),
                            ),
                          ),
                          validator: (value) {
                            if (value == null ||
                                value.trim().isEmpty) {
                              return 'Veuillez saisir votre numéro de téléphone';
                            }

                            return null;
                          },
                        ),

                        const SizedBox(height: 16),

                        // Champ code personnel
                        TextFormField(
                          controller: _codeController,
                          obscureText: _obscureCode,
                          keyboardType: TextInputType.number,
                          inputFormatters: [
                            FilteringTextInputFormatter.digitsOnly,
                            LengthLimitingTextInputFormatter(6),
                          ],
                          maxLength: 6,
                          enabled: !_isLoading,
                          style: const TextStyle(
                            color: _black,
                            fontWeight: FontWeight.w600,
                            fontSize: 14.5,
                            letterSpacing: 5,
                          ),
                          decoration: InputDecoration(
                            counterText: '',
                            labelText: 'Code personnel à 6 chiffres',
                            hintText: '••••••',
                            labelStyle: TextStyle(
                              color: _black.withOpacity(0.5),
                              fontWeight: FontWeight.w500,
                            ),
                            floatingLabelStyle: const TextStyle(
                              color: _orange,
                              fontWeight: FontWeight.w600,
                            ),
                            filled: true,
                            fillColor: _white,
                            prefixIcon: Padding(
                              padding: const EdgeInsets.all(14),
                              child: _svg(
                                asset: 'assets/icons/lock.svg',
                                color: _black,
                                size: 20,
                              ),
                            ),
                            suffixIcon: IconButton(
                              onPressed: _isLoading
                                  ? null
                                  : () {
                                      setState(() {
                                        _obscureCode = !_obscureCode;
                                      });
                                    },
                              icon: _svg(
                                asset: _obscureCode
                                    ? 'assets/icons/eye.svg'
                                    : 'assets/icons/eye_off.svg',
                                color: _black,
                                size: 20,
                              ),
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 16,
                              vertical: 18,
                            ),
                            enabledBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: BorderSide(
                                color: _black.withOpacity(0.15),
                                width: 1.5,
                              ),
                            ),
                            focusedBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: const BorderSide(
                                color: _orange,
                                width: 2,
                              ),
                            ),
                            errorBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: const BorderSide(
                                color: _black,
                                width: 1.5,
                              ),
                            ),
                            focusedErrorBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(16),
                              borderSide: const BorderSide(
                                color: _black,
                                width: 2,
                              ),
                            ),
                          ),
                          validator: (value) {
                            if (value == null || value.isEmpty) {
                              return 'Veuillez saisir votre code personnel';
                            }

                            if (value.length != 6) {
                              return 'Le code doit contenir exactement 6 chiffres';
                            }

                            return null;
                          },
                        ),

                        const SizedBox(height: 12),

                        Text(
                          'Votre code personnel vous est fourni par '
                          'l’administration de l’école.',
                          textAlign: TextAlign.center,
                          style: TextStyle(
                            fontSize: 12.5,
                            color: _black.withOpacity(0.5),
                            height: 1.5,
                          ),
                        ),

                        const SizedBox(height: 22),

                        // Bouton de connexion noir avec texte blanc
                        _PressablePrimaryButton(
                          onTap: _isLoading ? null : _login,
                          isLoading: _isLoading,
                          child: const Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Text(
                                'Se connecter',
                                style: TextStyle(
                                  fontSize: 15.5,
                                  fontWeight: FontWeight.bold,
                                  color: _white,
                                  letterSpacing: 0.3,
                                ),
                              ),
                              SizedBox(width: 8),
                              Icon(
                                Icons.arrow_forward_rounded,
                                color: _white,
                                size: 20,
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),

                const SizedBox(height: 16),

                // Mention de sécurité
                _FadeSlideIn(
                  delay: 340,
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Container(
                        padding: const EdgeInsets.all(4),
                        decoration: const BoxDecoration(
                          color: _black,
                          shape: BoxShape.circle,
                        ),
                        child: _svg(
                          asset: 'assets/icons/lock.svg',
                          color: _white,
                          size: 12,
                        ),
                      ),
                      const SizedBox(width: 8),
                      const Text(
                        'Accès réservé aux parents autorisés',
                        style: TextStyle(
                          fontSize: 12,
                          color: _white,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 30),

                // Pied de page
                _FadeSlideIn(
                  delay: 420,
                  child: Text(
                    'École Eden • Espace Parent',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      color: _white.withOpacity(0.8),
                      fontSize: 12.5,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ),

                const SizedBox(height: 12),
              ],
            ),
          ),
        ),
      ),
    );
  }

  // Logo circulaire de l'école avec badge de validation
  Widget _buildLogo() {
    return Stack(
      alignment: Alignment.center,
      children: [
        // Halo orange léger
        Container(
          width: 130,
          height: 130,
          decoration: BoxDecoration(
            shape: BoxShape.circle,
            gradient: RadialGradient(
              colors: [
                _orange.withOpacity(0.25),
                _orange.withOpacity(0.0),
              ],
            ),
          ),
        ),

        // Cercle noir principal
        Container(
          width: 104,
          height: 104,
          decoration: BoxDecoration(
            color: _black,
            shape: BoxShape.circle,
            boxShadow: [
              BoxShadow(
                color: _black.withOpacity(0.3),
                blurRadius: 24,
                offset: const Offset(0, 10),
              ),
            ],
          ),
          padding: const EdgeInsets.all(26),
          child: SvgPicture.asset(
            'assets/icons/school.svg',
            fit: BoxFit.contain,
            colorFilter: const ColorFilter.mode(
              _white,
              BlendMode.srcIn,
            ),
          ),
        ),

        // Badge orange de validation
        Positioned(
          right: 4,
          bottom: 4,
          child: Container(
            padding: const EdgeInsets.all(6),
            decoration: BoxDecoration(
              color: _orange,
              shape: BoxShape.circle,
              border: Border.all(
                color: _white,
                width: 2,
              ),
              boxShadow: [
                BoxShadow(
                  color: _black.withOpacity(0.2),
                  blurRadius: 10,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: const Icon(
              Icons.check_rounded,
              color: _black,
              size: 14,
            ),
          ),
        ),
      ],
    );
  }
}

// Animation d'apparition en fondu et glissement
class _FadeSlideIn extends StatefulWidget {
  final Widget child;
  final int delay;

  const _FadeSlideIn({
    required this.child,
    this.delay = 0,
  });

  @override
  State<_FadeSlideIn> createState() => _FadeSlideInState();
}

class _FadeSlideInState extends State<_FadeSlideIn>
    with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _opacity;
  late Animation<Offset> _slide;

  @override
  void initState() {
    super.initState();

    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 500),
    );

    _opacity = CurvedAnimation(
      parent: _controller,
      curve: Curves.easeOut,
    );

    _slide = Tween<Offset>(
      begin: const Offset(0, 0.15),
      end: Offset.zero,
    ).animate(
      CurvedAnimation(
        parent: _controller,
        curve: Curves.easeOutCubic,
      ),
    );

    Future.delayed(
      Duration(milliseconds: widget.delay),
      () {
        if (mounted) {
          _controller.forward();
        }
      },
    );
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return FadeTransition(
      opacity: _opacity,
      child: SlideTransition(
        position: _slide,
        child: widget.child,
      ),
    );
  }
}

// Bouton principal avec animation d'appui (noir / blanc)
class _PressablePrimaryButton extends StatefulWidget {
  final Widget child;
  final VoidCallback? onTap;
  final bool isLoading;

  const _PressablePrimaryButton({
    required this.child,
    required this.onTap,
    this.isLoading = false,
  });

  @override
  State<_PressablePrimaryButton> createState() =>
      _PressablePrimaryButtonState();
}

class _PressablePrimaryButtonState
    extends State<_PressablePrimaryButton> {
  bool _isPressed = false;

  @override
  Widget build(BuildContext context) {
    final enabled = widget.onTap != null;

    return GestureDetector(
      onTapDown: enabled
          ? (_) => setState(() => _isPressed = true)
          : null,
      onTapUp: enabled
          ? (_) => setState(() => _isPressed = false)
          : null,
      onTapCancel: enabled
          ? () => setState(() => _isPressed = false)
          : null,
      onTap: widget.onTap,
      child: AnimatedScale(
        scale: _isPressed ? 0.97 : 1.0,
        duration: const Duration(milliseconds: 120),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 180),
          height: 54,
          decoration: BoxDecoration(
            color: enabled ? const Color(0xFF000000) : Colors.black26,
            borderRadius: BorderRadius.circular(16),
            boxShadow: enabled
                ? [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.25),
                      blurRadius: 18,
                      offset: const Offset(0, 8),
                    ),
                  ]
                : null,
          ),
          child: Material(
            color: Colors.transparent,
            borderRadius: BorderRadius.circular(16),
            child: Center(
              child: widget.isLoading
                  ? const SizedBox(
                      width: 24,
                      height: 24,
                      child: CircularProgressIndicator(
                        strokeWidth: 2.5,
                        color: Color(0xFFFFFFFF),
                      ),
                    )
                  : widget.child,
            ),
          ),
        ),
      ),
    );
  }
}