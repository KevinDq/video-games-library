<?php /** @var array $item */ ?>
<?php /** @var array $categories */ ?>

<section class="slug">
    <?php if (!empty($item['image'])): ?>
    <div class="imgBx">
        <img 
            src="/uploads/<?= htmlspecialchars($item['image']) ?>"             
        >
    </div>
    <?php endif; ?>

    <h1><?= htmlspecialchars($item['title']) ?></h1>

    <p><?= nl2br(htmlspecialchars($item['description'])) ?></p>

    <?php if (!empty($categories)): ?>
        <div class="ctgBox">
            <h3>Catégories</h3>            
            <?php foreach ($categories as $category): ?>
                <span><?= htmlspecialchars($category) ?></span>
            <?php endforeach; ?>            
        </div>        
    <?php endif; ?>

    <a href="/jeux">&lsaquo; Retour à la liste des jeux</a>
</section>
