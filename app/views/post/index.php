<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fil d'actualité - InstaClone</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container header-content">
            <a href="<?php echo BASE_PATH; ?>/" class="logo gradient-text">InstaClone</a>
            
            <nav class="nav">
                <a href="<?php echo BASE_PATH; ?>/" class="nav-link active" title="Accueil">
                    <img src="<?php echo BASE_PATH; ?>/uploads/home.svg" class="nav-icon" alt="Accueil">
                </a>
                <a href="<?php echo BASE_PATH; ?>/post/create" class="nav-link" title="Nouvelle publication">
                    <img src="<?php echo BASE_PATH; ?>/uploads/plus.svg" class="nav-icon" alt="Nouvelle publication">
                </a>
                <a href="<?php echo BASE_PATH; ?>/profile" class="nav-link" title="Profil">
                    <img src="<?php echo BASE_PATH; ?>/uploads/user.svg" class="nav-icon" alt="Profil">
                </a>
                <a href="<?php echo BASE_PATH; ?>/auth/logout" class="nav-link" title="Déconnexion">
                    <img src="<?php echo BASE_PATH; ?>/uploads/logout.svg" class="nav-icon" alt="Déconnexion">
                </a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container feed">
            <div class="feed-actions" style="display:flex; justify-content:flex-end; margin-bottom:12px;">
                <a href="<?php echo BASE_PATH; ?>/home" class="btn btn-primary btn-sm">Accueil</a>
            </div>
            <?php if (empty($posts)): ?>
                <div class="post-card" style="padding: 40px; text-align: center;">
                    <p style="color: var(--foreground-light);">Aucune publication pour le moment.</p>
                    <a href="<?php echo BASE_PATH; ?>/post/create" class="btn btn-gradient" style="margin-top: 16px;">Créer une publication</a>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <div class="post-header">
                            <a href="<?php echo BASE_PATH; ?>/profile/<?php echo htmlspecialchars($post['username']); ?>" class="post-user">
                                <div class="avatar">
                                    <?php if (!empty($post['avatar'])): ?>
                                        <img src="<?php echo BASE_PATH; ?>/uploads/<?php echo htmlspecialchars($post['avatar']); ?>" alt="">
                                    <?php else: ?>
                                        <span class="avatar-initial"><?php echo strtoupper(substr($post['username'], 0, 1)); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="post-user-info">
                                    <h4><?php echo htmlspecialchars($post['username']); ?></h4>
                                    <span><?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                                </div>
                            </a>
                            
                            <?php if ($post['is_owner']): ?>
                                <div class="dropdown">
                                    <button class="btn btn-ghost btn-icon" onclick="toggleDropdown(this)">
                                        <img src="<?php echo BASE_PATH; ?>/uploads/menu.svg" width="20" height="20" alt="Menu">
                                    </button>
                                    <div class="dropdown-menu">
                                        <form action="<?php echo BASE_PATH; ?>/post/delete/<?php echo $post['id']; ?>" method="POST" style="margin: 0;">
                                            <button type="submit" class="dropdown-item danger" onclick="return confirm('Supprimer cette publication?')" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 8px 12px; display: flex; align-items: center; gap: 8px;">
                                                <img src="<?php echo BASE_PATH; ?>/uploads/trash.svg" width="20" height="20" alt="Supprimer">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <img src="<?php echo BASE_PATH; ?>/uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="" class="post-image">

                        <div class="post-actions">
                            <div class="post-actions-row">
                                <form action="<?php echo BASE_PATH; ?>/post/like/<?php echo $post['id']; ?>" method="POST" style="display: inline;">
                                    <button type="submit" class="action-btn <?php echo $post['is_liked'] ? 'liked' : ''; ?>" style="background: none; border: none; cursor: pointer; padding: 0;">
                                        <img src="<?php echo BASE_PATH; ?>/uploads/heart.svg" width="20" height="20" alt="Like">
                                    </button>
                                </form>
                                <button class="action-btn" onclick="toggleComments(<?php echo $post['id']; ?>)">
                                    <img src="<?php echo BASE_PATH; ?>/uploads/comment.svg" width="20" height="20" alt="Commentaire">
                                </button>
                            </div>

                            <p class="post-likes"><?php echo $post['likes_count']; ?> j'aime</p>

                            <p class="post-caption">
                                <strong><?php echo htmlspecialchars($post['username']); ?></strong>
                                <?php echo htmlspecialchars($post['description']); ?>
                            </p>

                            <?php if (count($post['comments']) > 0): ?>
                                <button class="view-comments" onclick="toggleComments(<?php echo $post['id']; ?>)">
                                    Voir les <?php echo count($post['comments']); ?> commentaires
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="comments-section" id="comments-<?php echo $post['id']; ?>" style="display: none;">
                            <?php foreach ($post['comments'] as $comment): ?>
                                <div class="comment">
                                    <p>
                                        <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                                        <?php echo htmlspecialchars($comment['content']); ?>
                                    </p>
                                    <?php if ($comment['user_id'] == $_SESSION['user_id']): ?>
                                        <form action="<?php echo BASE_PATH; ?>/post/comment/delete/<?php echo $post['id']; ?>/<?php echo $comment['id']; ?>" method="POST" style="display: inline;">
                                            <button type="submit" class="comment-delete" onclick="return confirm('Supprimer ce commentaire?')" style="background: none; border: none; cursor: pointer;">
                                                <img src="<?php echo BASE_PATH; ?>/uploads/close.svg" width="12" height="12" alt="Supprimer">
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>

                            <form class="comment-form" action="<?php echo BASE_PATH; ?>/post/comment/<?php echo $post['id']; ?>" method="POST">
                                <input type="text" name="content" class="comment-input" placeholder="Ajouter un commentaire..." maxlength="500" required>
                                <button type="submit" class="btn btn-ghost btn-sm">Publier</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function toggleDropdown(btn) {
            const dropdown = btn.closest('.dropdown');
            dropdown.classList.toggle('open');
        }

        function toggleComments(postId) {
            const section = document.getElementById('comments-' + postId);
            section.style.display = section.style.display === 'none' ? 'block' : 'none';
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown.open').forEach(d => d.classList.remove('open'));
            }
        });
    </script>
</body>
</html>