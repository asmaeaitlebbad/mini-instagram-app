<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - InstaClone</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="gradient-text">InstaClone</h1>
                <p>Connectez-vous pour voir les photos de vos amis</p>
            </div>

            <form class="auth-form" action="<?php echo BASE_PATH; ?>/auth/login" method="POST">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <img src="<?php echo BASE_PATH; ?>/uploads/email.svg" class="form-icon" alt="Email">
                    <input type="email" name="email" class="form-input" placeholder="Adresse email" required>
                </div>

                <div class="form-group">
                    <img src="<?php echo BASE_PATH; ?>/uploads/lock.svg" class="form-icon" alt="Mot de passe">
                    <input type="password" name="password" id="password" class="form-input" placeholder="Mot de passe" required>
                    <button type="button" class="form-toggle" onclick="togglePassword()">
                        <img src="<?php echo BASE_PATH; ?>/uploads/eye.svg" id="eye-icon" width="20" height="20" alt="Afficher/Masquer">
                    </button>
                </div>

                <button type="submit" class="btn btn-gradient btn-full btn-lg">Se connecter</button>
            </form>

            <div class="auth-footer">
                <p>Vous n'avez pas de compte ? <a href="<?php echo BASE_PATH; ?>/auth/register">Inscrivez-vous</a></p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>