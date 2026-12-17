<?php
/**
 * Écran 2 — Fiche détaillée d'un plat (US3).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Plat $plat
 */

$this->assign('title', $plat->nom);

$imagePath = !empty($plat->photo)
    ? 'plats/' . $plat->photo
    : 'plat-defaut.svg';

$allergenes = is_array($plat->allergenes) ? $plat->allergenes : [];
?>

<nav class="subpage-nav" aria-label="Navigation de la fiche plat">
    <?= $this->Html->link('← Retour à la carte du jour', ['controller' => 'Plats', 'action' => 'index'], [
        'class' => 'back-link',
    ]) ?>
</nav>

<article class="plat-detail">
    <div class="plat-detail-media">
        <?= $this->Html->image($imagePath, [
            'alt' => h($plat->nom),
            'class' => 'plat-detail-img',
        ]) ?>
    </div>

    <div class="plat-detail-content">
        <div class="plat-detail-header">
            <h1 class="plat-detail-title"><?= h($plat->nom) ?></h1>
            <span class="plat-detail-price">
                <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> €
            </span>
        </div>

        <?php if (!empty($plat->description)) : ?>
            <p class="plat-detail-desc"><?= h($plat->description) ?></p>
        <?php else : ?>
            <p class="plat-detail-desc plat-detail-desc--empty">Aucune description complémentaire.</p>
        <?php endif; ?>

        <div class="plat-meta-badges">
            <span class="meta-pill">Fait maison le matin</span>
            <span class="meta-pill">Paiement en espèces au retrait</span>
        </div>

        <section class="allergenes-box" aria-labelledby="allergenes-title">
            <h2 id="allergenes-title" class="allergenes-title">Allergènes présents</h2>

            <?php if (!empty($allergenes)) : ?>
                <ul class="allergenes-list">
                    <?php foreach ($allergenes as $allergene) : ?>
                        <li class="allergene-badge"><?= h((string)$allergene) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="allergenes-none">Aucun allergène déclaré sur cette fiche.</p>
            <?php endif; ?>

            <p class="allergenes-note">
                En cas d'allergie sévère, demandez conseil à M. Payet au comptoir avant de commander.
            </p>
        </section>

        <div class="plat-detail-actions">
            <?= $this->Form->postButton(
                sprintf('Ajouter au panier • %s €', number_format((float)$plat->prix, 2, ',', ' ')),
                ['controller' => 'Panier', 'action' => 'ajouter', $plat->id],
                [
                    'data' => ['redirect' => 'panier'],
                    'class' => 'btn-primary btn-block',
                ]
            ) ?>
            <?= $this->Html->link('← Retour à la carte', ['controller' => 'Plats', 'action' => 'index'], [
                'class' => 'btn-secondary btn-block',
            ]) ?>
        </div>
    </div>
</article>
