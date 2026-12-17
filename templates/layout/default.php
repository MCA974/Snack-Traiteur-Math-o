<?php
/**
 * Layout principal de l'application « Le p'tit Payet », pensé mobile-first et responsive.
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
    <?= $this->Html->css('app') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="<?= $this->Url->build('/') ?>">
                <span class="brand-name"><?= h($siteTitle) ?></span>
                <span class="brand-subtitle">Snack traiteur • Retrait sur place</span>
            </a>
            <a class="header-cart-link" href="<?= $this->Url->build(['controller' => 'Panier', 'action' => 'index']) ?>">
                <span aria-hidden="true">🛒</span>
                <span>Panier</span>
                <span class="header-cart-badge"><?= h((string)$nbArticlesPanier) ?></span>
            </a>
        </div>
    </header>

    <main class="main-container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <footer class="site-footer">
        <p>Le p'tit Payet — Paiement en espèces uniquement au retrait</p>
        <p class="footer-gerant">
            <?php if ($estGerant) : ?>
                <?= $this->Html->link('Espace gérant', ['controller' => 'Commandes', 'action' => 'index']) ?>
            <?php else : ?>
                <?= $this->Html->link('Accès gérant', ['controller' => 'Users', 'action' => 'login']) ?>
            <?php endif; ?>
        </p>
    </footer>
</body>
</html>
