<?php /** @var array $errors */ ?>
<?php /** @var array $old */ ?>

<h1>Ajouter une catégorie</h1>

<?php if (!empty($_GET['success'])): ?>
    <div style="color:green">Catégorie ajoutée ✅</div>
<?php endif; ?>

<form class="create-edit-form" method="POST">

    <div>
        <label>Nom</label><br>
        <input 
            class="input-text"
            type="text" 
            name="name"
            value="<?= htmlspecialchars($old['name'] ?? '') ?>"
        >

        <?php if (!empty($errors['name'])): ?>
            <div style="color:red">
                <?= $errors['name'] ?>
            </div>
        <?php endif; ?>
    </div>

    <button class="create-edit" type="submit">Créer</button>
</form>

<button><a href="/jeux">Annuler</a></button>