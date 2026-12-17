<?php
/**
 * Layout principal de l'application « Le p'tit Payet », pensé mobile-first et responsive.
 *
 * @var \App\View\AppView $this
 */

$siteTitle = "Le p'tit Payet";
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
        </div>
    </header>

    <main class="main-container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <footer class="site-footer">
        <p>Le p'tit Payet — Paiement en espèces uniquement au retrait</p>
    </footer>
</body>
</html>
