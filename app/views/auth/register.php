<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - InstaClone</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="gradient-text">InstaClone</h1>
                <p>Inscrivez-vous pour voir les photos de vos amis</p>
            </div>

            <form class="auth-form" action="<?php echo BASE_PATH; ?>/auth/register" method="POST">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <img src="<?php echo BASE_PATH; ?>/uploads/user.svg" class="form-icon" alt="Utilisateur">
                    <input type="text" name="username" class="form-input" placeholder="Nom d'utilisateur" required minlength="3" maxlength="50">
                </div>

                <div class="form-group">
                    <img src="<?php echo BASE_PATH; ?>/uploads/email.svg" class="form-icon" alt="Email">
                    <input type="email" name="email" class="form-input" placeholder="Adresse email" required>
                </div>

                <div class="form-group">
                    <img src="<?php echo BASE_PATH; ?>/uploads/lock.svg" class="form-icon" alt="Mot de passe">
                    <input type="password" name="password" id="password" class="form-input" placeholder="Mot de passe" required minlength="6">
                </div>

                <div class="form-group">
                    <img src="<?php echo BASE_PATH; ?>/uploads/lock.svg" class="form-icon" alt="Confirmer mot de passe">
                    <input type="password" name="confirm_password" class="form-input" placeholder="Confirmer le mot de passe" required>
                </div>

                <button type="submit" class="btn btn-gradient btn-full btn-lg">S'inscrire</button>
            </form>

            <div class="auth-footer">
                <p>Vous avez déjà un compte ? <a href="<?php echo BASE_PATH; ?>/auth/login">Connectez-vous</a></p>
            </div>
        </div>
    </div>
</body>
</html>