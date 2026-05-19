<h1 class="login-title">Connexion</h1>

<?php if (!empty($error)): ?>
    <div class="error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form class="login-form" method="POST" action="./login">
    <div>
        <label>Nom d'utilisateur</label><br>
        <input type="text" name="username">
    </div>

    <div>
        <label>Mot de passe</label><br>
        <input type="password" name="password">
    </div>

    <button type="submit">Se connecter</button>
</form>

