<?php $isLogged = !empty($_SESSION['user']); ?>
<?php /** @var array $items */ ?>
<?php /** @var int $currentPage */ ?>
<?php /** @var int $pages */ ?>

<h1>Liste des jeux</h1>

<?php if ($isLogged): ?>
    <div class="add-game">
        <a href="/admin/jeu/create">➕ Ajouter un jeu</a>
    </div>
<?php endif; ?>

<?php if (!empty($_GET['success'])): ?>
    <div style="color:green">Action réussie ✅</div>
<?php endif; ?>

<div class="sort-by">
    Trier :

    <a href="/jeux?sort=title&direction=asc">
        A → Z
    </a>

    |

    <a href="/jeux?sort=title&direction=desc">
        Z → A
    </a>
</div>

<section class="game-list">
    <?php foreach ($items as $item): ?>        
            <article class="card">
                <div class="card-header">
                     <?php if (!empty($item['image'])): ?>
                        <div class="imgBx">
                            <img src="/uploads/<?= htmlspecialchars($item['image']) ?>">
                        </div>                    
                    <?php endif; ?>
                    <div class="card-header-title">
                        <a href="/jeu/<?= urlencode($item['slug']) ?>">
                            <h2><?= htmlspecialchars($item['title']) ?></h2>
                        </a>
                    </div>                    
                </div>      
                <div class="descr">
                    <?= htmlspecialchars($item['description']) ?> 
                </div>                       
                <?php if ($isLogged): ?>
                <div class="buttons">
                    <a class="button" href="/admin/jeu/edit/<?= $item['id'] ?>">✏️ Modifier</a>

                    <form method="POST" action="/admin/jeu/delete/<?= $item['id'] ?>" style="display:inline">
                        <button type="submit" onclick="return confirm('Supprimer ce jeu ?')">
                            🗑️ Supprimer
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </article>        
    <?php endforeach; ?>
</section>

<article class="pagination">
    <?php if ($currentPage > 1): ?>
        <a  href="/jeux?page=<?= $currentPage - 1 ?>">&lsaquo; Précédent</a>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
        <div>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a 
                    href="/jeux?page=<?= $i ?>"                     
                    style="<?= $i === $currentPage ? 'font-weight:bold;' : '' ?>"
                >
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>

    <?php if ($currentPage < $pages): ?>
        <a href="/jeux?page=<?= $currentPage + 1 ?>">Suivant &rsaquo;</a>
    <?php endif; ?>
</article>
