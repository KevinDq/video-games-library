<?php /** @var array $errors */ ?>
<?php /** @var array $old */ ?>
<?php /** @var array $categories */ ?>

<h1>Ajouter un jeu</h1>

<form class="create-edit-form" method="POST" action="/admin/jeu/create" enctype="multipart/form-data">

    <div>
        <label>Titre</label><br>
        <input 
            class="input-text"
            type="text" 
            name="title"
            value="<?= htmlspecialchars($old['title'] ?? '') ?>"
        >
        <?php if (!empty($errors['title'])): ?>
            <div style="color:red">
                <?= $errors['title'] ?>
            </div>
        <?php endif; ?>
    </div>

    <div>
        <label>Description</label><br>
        <textarea name="description"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
    </div>

    <div>
        <label>Image</label><br>
        <input 
            class="input-img"
            type="file"
            name="image"
            id="imageInput"
            accept="image/*"
        >
        <div style="margin-top:10px;">
            <img 
                id="imagePreview"
                src=""
                alt="Preview"                
            >
        </div>
    </div>

    <div class="ctgBox">
        <label>Catégories</label><br>
        <div class="ctg-list">
            <?php foreach ($categories as $category): ?>
            <label>
                <input 
                    type="checkbox" 
                    name="categories[]" 
                    value="<?= $category['id'] ?>"
                >
                <?= htmlspecialchars($category['name']) ?>
            </label>
            <?php endforeach; ?>
        </div>
    </div>

    <button class="create-edit" type="submit">Créer</button>
</form>

<button><a href="/jeux">Annuler</a></button>