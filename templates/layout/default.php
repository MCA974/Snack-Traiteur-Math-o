<?php
/**
 * Layout principal de l'application « Le p'tit Payet », fidèle à la charte Castoro / Lato / Material Symbols.
 *
 * @var \App\View\AppView $this
 * @var int|null $panierCount
 * @var bool|null $gerantConnecte
 */

$siteTitle = "Le p'tit Payet";
$nbArticlesPanier = $panierCount ?? 0;
$estGerant = $gerantConnecte ?? false;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= h($siteTitle) ?>
        <?php if ($this->fetch('title')) : ?>
            — <?= h($this->fetch('title')) ?>
        <?php endif; ?>
    </title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Castoro:ital@0;1&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <?= $this->Html->css('payet') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <header class="payet-header">
        <div class="payet-header-inner">
            <a class="payet-brand" href="<?= $this->Url->build('/') ?>">
                <span class="payet-brand-name"><?= h($siteTitle) ?></span>
                <span class="payet-brand-subtitle">Snack traiteur • Retrait sur place</span>
            </a>
            <a
                class="payet-btn-icon payet-cart-btn"
                href="<?= $this->Url->build(['controller' => 'Panier', 'action' => 'index']) ?>"
                aria-label="Panier (<?= h((string)$nbArticlesPanier) ?>)"
            >
                <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                <span class="payet-cart-count tabular-nums"><?= h((string)$nbArticlesPanier) ?></span>
            </a>
        </div>
    </header>

    <main class="payet-container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <footer class="payet-footer">
        <p>Le p'tit Payet — Paiement en espèces uniquement au retrait</p>
        <p class="payet-footer-gerant">
            <?php if ($estGerant) : ?>
                <a href="<?= $this->Url->build(['controller' => 'Commandes', 'action' => 'index']) ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
                    <span>Espace gérant</span>
                </a>
            <?php else : ?>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                    <span>Accès gérant</span>
                </a>
            <?php endif; ?>
        </p>
    </footer>
</body>
</html>
