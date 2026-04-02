<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle publication - InstaClone</title>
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
                <a href="<?php echo BASE_PATH; ?>/post/create" class="nav-link active" title="Nouvelle publication">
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

    <!-- Main Content -->
    <main class="main">
        <div class="container create-page">
            <div class="create-card">
                <h1 class="gradient-text">Nouvelle publication</h1>

                <form action="<?php echo BASE_PATH; ?>/post/create" method="POST" enctype="multipart/form-data">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <!-- Image Upload -->
                    <div id="upload-container">
                        <div class="upload-area" onclick="document.getElementById('image-input').click()">
                            <div class="upload-icon">
                                <img src="<?php echo BASE_PATH; ?>/uploads/upload.svg" alt="Ajouter une photo">
                            </div>
                            <div class="upload-text">
                                <p>Ajouter une photo</p>
                                <span>Cliquez pour sélectionner</span>
                            </div>
                        </div>
                    </div>

                    <div id="preview-container" class="image-preview" style="display: none;">
                        <img id="image-preview" src="" alt="Preview">
                        <button type="button" class="remove-image" onclick="removeImage()">
                            <img src="<?php echo BASE_PATH; ?>/uploads/close.svg" width="20" height="20" alt="Supprimer l'image">
                        </button>
                    </div>

                    <input type="file" id="image-input" name="image" accept="image/*" onchange="previewImage(this)" style="display: none;">

                    <!-- Description -->
                    <div style="margin-top: 24px;">
                        <label style="display: block; font-weight: 500; margin-bottom: 8px;">Description</label>
                        <textarea name="description" id="description" class="form-input" placeholder="Écrivez une légende..." rows="4" maxlength="500" oninput="updateCharCount()"></textarea>
                        <p class="char-count"><span id="char-count">0</span>/500</p>
                    </div>

                    <!-- Submit -->
                    <button type="submit" id="submit-btn" class="btn btn-gradient btn-full btn-lg" style="margin-top: 24px;" disabled>
                        Publier
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        let imageSelected = false;

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('upload-container').style.display = 'none';
                    document.getElementById('preview-container').style.display = 'block';
                    imageSelected = true;
                    updateSubmitButton();
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage() {
            document.getElementById('image-input').value = '';
            document.getElementById('upload-container').style.display = 'block';
            document.getElementById('preview-container').style.display = 'none';
            imageSelected = false;
            updateSubmitButton();
        }

        function updateCharCount() {
            const count = document.getElementById('description').value.length;
            document.getElementById('char-count').textContent = count;
        }

        function updateSubmitButton() {
            document.getElementById('submit-btn').disabled = !imageSelected;
        }
    </script>
</body>
</html>