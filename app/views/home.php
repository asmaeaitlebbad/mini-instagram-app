<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - InstaClone</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/css/style.css">
    <style>
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient);
            color: white;
            text-align: center;
            padding: 40px 20px;
            margin-top: 60px;
        }

        .hero-content h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.6s ease-out;
        }

        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 40px;
            opacity: 0.95;
            animation: slideUp 0.6s ease-out 0.2s both;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: slideUp 0.6s ease-out 0.4s both;
        }

        .btn {
            padding: 14px 32px;
            border-radius: var(--radius-sm);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: white;
            color: #e1306c;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .features-section {
            padding: 80px 20px;
            background: var(--background);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            text-align: center;
            padding: 40px;
            border-radius: var(--radius);
            background: var(--card);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-glow);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            color: var(--foreground);
        }

        .feature-card p {
            color: var(--foreground-light);
            line-height: 1.6;
        }

        .stats-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .stat {
            padding: 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--foreground-light);
            font-size: 1rem;
        }

        .cta-section {
            padding: 80px 20px;
            background: var(--gradient);
            color: white;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .section-title {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 60px;
            color: var(--foreground);
        }

        .section-subtitle {
            text-align: center;
            color: var(--foreground-light);
            font-size: 1.1rem;
            margin-top: -40px;
            margin-bottom: 60px;
        }

        footer {
            background: var(--foreground);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        footer p {
            opacity: 0.8;
        }

        .divider {
            width: 60px;
            height: 4px;
            background: var(--gradient);
            margin: 20px auto;
            border-radius: 2px;
        }
    </style>
</head>
<body>
    <!-- Header Navigation -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo gradient-text">InstaClone</div>
                <nav class="nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo BASE_PATH; ?>/profile" class="nav-link" title="Profil">👤</a>
                        <a href="<?php echo BASE_PATH; ?>/post/create" class="nav-link" title="Créer">✚</a>
                        <a href="<?php echo BASE_PATH; ?>/" class="nav-link active" title="Accueil">🏠</a>
                        <a href="<?php echo BASE_PATH; ?>/auth/logout" class="nav-link" title="Déconnexion">🚪</a>
                    <?php else: ?>
                        <a href="<?php echo BASE_PATH; ?>/auth/login" class="btn btn-primary" style="display: inline-block; margin: 0 10px;">Se connecter</a>
                        <a href="<?php echo BASE_PATH; ?>/auth/register" class="btn btn-secondary" style="display: inline-block;">S'inscrire</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>InstaClone</h1>
            <p>Partagez vos moments les plus beaux</p>
            <div class="hero-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo BASE_PATH; ?>/post/create" class="btn btn-primary">📸 Créer un post</a>
                    <a href="<?php echo BASE_PATH; ?>/profile" class="btn btn-secondary">👤 Mon profil</a>
                <?php else: ?>
                    <a href="<?php echo BASE_PATH; ?>/auth/register" class="btn btn-primary">Commencer</a>
                    <a href="<?php echo BASE_PATH; ?>/auth/login" class="btn btn-secondary">Se connecter</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <h2 class="section-title">Découvrez InstaClone</h2>
        <div class="divider"></div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📸</div>
                <h3>Partagez vos photos</h3>
                <p>Publiez vos plus beaux moments avec des descriptions détaillées et impressionnez votre communauté.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">❤️</div>
                <h3>Aimez & Commentez</h3>
                <p>Likez les photos que vous aimez et interagissez avec d'autres utilisateurs via les commentaires.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Explorez les profils</h3>
                <p>Découvrez les profils d'autres utilisateurs, consultez leurs publications et suivez leur actualité.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎨</div>
                <h3>Design moderne</h3>
                <p>Interface intuitive et élégante pour une expérience utilisateur fluide et agréable.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Sécurisé</h3>
                <p>Vos données sont protégées avec les meilleures pratiques de sécurité et de confidentialité.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Responsive</h3>
                <p>Accédez à InstaClone depuis n'importe quel appareil (mobile, tablette, ordinateur).</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat">
                <div class="stat-number">∞</div>
                <div class="stat-label">Utilisateurs</div>
            </div>
            <div class="stat">
                <div class="stat-number">📷</div>
                <div class="stat-label">Photos partagées</div>
            </div>
            <div class="stat">
                <div class="stat-number">💬</div>
                <div class="stat-label">Interactions</div>
            </div>
            <div class="stat">
                <div class="stat-number">🌍</div>
                <div class="stat-label">Disponible partout</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <?php if (!isset($_SESSION['user_id'])): ?>
    <section class="cta-section">
        <h2>Prêt à commencer?</h2>
        <p>Rejoignez notre communauté et commencez à partager vos moments dès maintenant</p>
        <div class="hero-buttons">
            <a href="<?php echo BASE_PATH; ?>/auth/register" class="btn btn-primary">Créer un compte</a>
            <a href="<?php echo BASE_PATH; ?>/auth/login" class="btn btn-secondary">Se connecter</a>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 InstaClone - Tous droits réservés. Partagez vos moments, connectez-vous avec le monde.</p>
    </footer>
</body>
</html>
