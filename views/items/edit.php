<?php /** @var array $item */ ?>
<?php /** @var array $errors */ ?>
<?php /** @var array $old */ ?>
<?php /** @var array $categories */ ?>
<?php /** @var array $selectedCategories */ ?>

<h1>Modifier le jeu</h1>

<form class="create-edit-form" method="POST" enctype="multipart/form-data">

    <div>
        <label>Titre</label><br>
        <input 
            class="input-text"
            type="text" 
            name="title"
            value="<?= htmlspecialchars($old['title'] ?? $item['title']) ?>"
        >

        <?php if (!empty($errors['title'])): ?>
            <div style="color:red">
                <?= $errors['title'] ?>
            </div>
        <?php endif; ?>
    </div>

    <div>
        <label>Description</label><br>
        <textarea name="description"><?= htmlspecialchars($old['description'] ?? $item['description']) ?></textarea>
    </div>

    <?php if (!empty($item['image'])): ?>
        <div class="img-present">
            <img 
                src="/uploads/<?= htmlspecialchars($item['image']) ?>" 
                style="max-width:150px;"
            >
            <span>Image actuelle</span>
        </div>
    <?php endif; ?>

    <div>
        <label>Nouvelle image</label><br>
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
                    <?= in_array($category['id'], $selectedCategories) ? 'checked' : '' ?>
                >
                <span><?= htmlspecialchars($category['name']) ?></span>
            </label>
            <?php endforeach; ?>
        </div>
        
    </div>

    <button class="create-edit" type="submit">Modifier</button>
</form>

<button><a href="/jeux">Annuler</a></button>