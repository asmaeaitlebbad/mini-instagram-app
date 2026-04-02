<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['username']); ?> - InstaClone</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <a href="<?php echo BASE_PATH; ?>/" class="logo gradient-text">InstaClone</a>
            <nav class="nav">
                <a href="<?php echo BASE_PATH; ?>/" class="nav-link" title="Accueil">
                    <img src="<?php echo BASE_PATH; ?>/uploads/home.svg" class="nav-icon" alt="Accueil">
                </a>
                <a href="<?php echo BASE_PATH; ?>/post/create" class="nav-link" title="Nouvelle publication">
                    <img src="<?php echo BASE_PATH; ?>/uploads/plus.svg" class="nav-icon" alt="Nouvelle publication">
                </a>
                <a href="<?php echo BASE_PATH; ?>/profile" class="nav-link active" title="Profil">
                    <img src="<?php echo BASE_PATH; ?>/uploads/user.svg" class="nav-icon" alt="Profil">
                </a>
                <a href="<?php echo BASE_PATH; ?>/auth/logout" class="nav-link" title="Déconnexion">
                    <img src="<?php echo BASE_PATH; ?>/uploads/logout.svg" class="nav-icon" alt="Déconnexion">
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="container profile-page">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-top">
                    <div class="avatar-wrapper">
                        <div class="avatar avatar-lg">
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?php echo BASE_PATH; ?>/uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="">
                            <?php else: ?>
                                <span class="avatar-initial"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ($isOwner): ?>
                            <button class="avatar-edit" onclick="document.getElementById('avatar-input').click()">
                                <img src="<?php echo BASE_PATH; ?>/uploads/edit.svg" width="20" height="20" alt="Modifier avatar">
                            </button>
                        <?php endif; ?>
                    </div>

                    <div class="profile-info">
                        <div class="profile-name-row">
                            <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                            <div class="profile-actions">
                                <a href="<?php echo BASE_PATH; ?>/home" class="btn btn-primary btn-sm" style="margin-left:10px;">Accueil</a>
                                <?php if ($isOwner): ?>
                                    <button class="btn btn-outline btn-sm" onclick="toggleBioEdit()" style="margin-left:8px;">
                                        <img src="<?php echo BASE_PATH; ?>/uploads/edit.svg" width="16" height="16" alt="Modifier profil">
                                        Modifier le profil
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="profile-stats">
                            <div class="stat">
                                <strong><?php echo $postsCount; ?></strong>
                                <span>publications</span>
                            </div>
                            <div class="stat">
                                <strong>0</strong>
                                <span>abonnés</span>
                            </div>
                            <div class="stat">
                                <strong>0</strong>
                                <span>abonnements</span>
                            </div>
                        </div>

                        <div id="bio-display">
                            <p class="profile-bio"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></p>
                        </div>

                        <?php if ($isOwner): ?>
                            <form id="bio-form" class="bio-edit" action="<?php echo BASE_PATH; ?>/profile/update" method="POST" enctype="multipart/form-data" style="display: none;">
                                <textarea name="bio" class="form-input" rows="3" maxlength="150" placeholder="Votre bio..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                                <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display: none;" onchange="this.form.submit()">
                                <div class="bio-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">Enregistrer</button>
                                    <button type="button" class="btn btn-outline btn-sm" onclick="toggleBioEdit()">Annuler</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Posts Grid -->
            <div class="posts-section">
                <div class="posts-header">
                    <span style="font-size: 1.2rem;">📸</span>
                    <span>Publications</span>
                </div>

                <?php if (empty($posts)): ?>
                    <div style="text-align: center; color: var(--foreground-light); padding: 80px 40px;">
                        <div style="font-size: 3rem; margin-bottom: 20px;">📸</div>
                        <p>Aucune publication pour le moment</p>
                        <?php if ($isOwner): ?>
                            <p style="margin-top: 10px; font-size: 0.9rem;">Commencez à partager vos moments!</p>
                            <a href="<?php echo BASE_PATH; ?>/post/create" class="btn btn-primary" style="display: inline-block; margin-top: 20px;">Créer une publication</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="posts-grid">
                        <?php foreach ($posts as $post): ?>
                            <div class="grid-item" onclick="openPost(this)">
                                <img src="<?php echo BASE_PATH; ?>/uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="Post">
                                <div class="grid-overlay">
                                    <div class="grid-stats">
                                        <div class="grid-stat">
                                            <span>❤️</span>
                                            <small><?php echo $post['likes_count'] ?? 0; ?></small>
                                        </div>
                                        <div class="grid-stat">
                                            <span>💬</span>
                                            <small><?php echo count($post['comments'] ?? []); ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Modal pour afficher les posts -->
            <div id="postModal" class="modal" onclick="closePost(event)">
                <div class="modal-content" onclick="event.stopPropagation()">
                    <button class="modal-close" onclick="closePost()">&times;</button>
                    <div id="modalBody"></div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleBioEdit() {
            const display = document.getElementById('bio-display');
            const form = document.getElementById('bio-form');
            if (form.style.display === 'none') {
                display.style.display = 'none';
                form.style.display = 'block';
            } else {
                display.style.display = 'block';
                form.style.display = 'none';
            }
        }

        function openPost(element) {
            const img = element.querySelector('img');
            const modal = document.getElementById('postModal');
            const modalBody = document.getElementById('modalBody');
            
            modalBody.innerHTML = `
                <img src="${img.src}" alt="Post" style="width: 100%; height: auto;">
            `;
            
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closePost(event) {
            const modal = document.getElementById('postModal');
            modal.classList.remove('open');
            document.body.style.overflow = 'auto';
        }

        // Fermer le modal en appuyant sur Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('postModal');
                modal.classList.remove('open');
                document.body.style.overflow = 'auto';
            }
        });
    </script>
</body>
</html>