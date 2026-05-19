<?php /** @var string $content */ ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Games Library</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header>
    <a href="/jeux">Accueil</a>

    <?php if (!empty($_SESSION['user'])): ?>
        | Connecté en tant que <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Utilisateur') ?></strong>             
        | <a href="/admin/jeu/create">➕ Ajouter un jeu</a>
        | <a href="/admin/category/create">➕ Ajouter une catégorie</a>
        | <a href="/logout">Se déconnecter</a>   
    <?php else: ?>
        | <a href="/login">Se connecter</a>
    <?php endif; ?>    
</header>

<main>
    <?= $content ?>
</main>

<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput) {

        imageInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };

                reader.readAsDataURL(file);
            }
        });
    }
</script>
</body>
</html>