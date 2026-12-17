<?php
/**
 * Écran 2 — Fiche détaillée d'un plat (US3).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Plat $plat
 * @var bool|null $auMenuAujourdHui
 * @var bool|null $estEpuise
 */

$this->assign('title', $plat->nom);

$imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
$allergenes = is_array($plat->allergenes) ? $plat->allergenes : [];
$auMenu = $auMenuAujourdHui ?? true;
$epuise = $estEpuise ?? false;
?>

<nav class="payet-subnav" aria-label="Navigation de la fiche plat">
    <a class="payet-back-link" href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'index']) ?>">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Retour à la carte du jour</span>
    </a>
</nav>

<article class="payet-detail-card<?= $epuise ? ' payet-card-soldout' : '' ?>">
    <div class="payet-detail-media">
        <?= $this->Html->image($imagePath, [
            'alt' => h($plat->nom),
            'class' => 'payet-detail-img',
        ]) ?>
        <?php if ($epuise) : ?>
            <span class="payet-badge-soldout payet-soldout-overlay">Épuisé</span>
        <?php endif; ?>
    </div>

    <div class="payet-detail-content">
        <div class="payet-detail-header">
            <h1 class="font-headline-lg"><?= h($plat->nom) ?></h1>
            <span class="payet-detail-price tabular-nums">
                <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> €
            </span>
        </div>

        <?php if (!empty($plat->description)) : ?>
            <p class="payet-detail-desc"><?= h($plat->description) ?></p>
        <?php else : ?>
            <p class="payet-detail-desc payet-detail-desc--empty">Aucune description complémentaire.</p>
        <?php endif; ?>

        <div class="payet-meta-pills">
            <span class="payet-meta-pill">
                <span class="material-symbols-outlined" aria-hidden="true">restaurant</span>
                <span>Fait maison le matin</span>
            </span>
            <span class="payet-meta-pill">
                <span class="material-symbols-outlined" aria-hidden="true">payments</span>
                <span>Espèces au retrait</span>
            </span>
        </div>

        <section class="payet-allergen-box" aria-labelledby="allergenes-title">
            <h2 id="allergenes-title" class="payet-allergen-title">
                <span class="material-symbols-outlined" aria-hidden="true">warning</span>
                <span>Allergènes présents</span>
            </h2>

            <?php if (!empty($allergenes)) : ?>
                <ul class="payet-allergen-list">
                    <?php foreach ($allergenes as $allergene) : ?>
                        <li class="payet-allergen-chip"><?= h((string)$allergene) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="payet-allergen-note">Aucun allergène déclaré sur cette fiche.</p>
            <?php endif; ?>

            <p class="payet-allergen-note">
                En cas d'allergie sévère, demandez conseil à M. Payet au comptoir avant de commander.
            </p>
        </section>

        <div class="payet-detail-actions">
            <?php if ($epuise) : ?>
                <button type="button" class="payet-btn-disabled payet-btn-block" disabled>
                    Épuisé — indisponible aujourd'hui
                </button>
            <?php elseif (!$auMenu) : ?>
                <button type="button" class="payet-btn-disabled payet-btn-block" disabled>
                    Non proposé à la carte aujourd'hui
                </button>
            <?php else : ?>
                <?= $this->Form->postButton(
                    sprintf('Ajouter au panier • %s €', number_format((float)$plat->prix, 2, ',', ' ')),
                    ['controller' => 'Panier', 'action' => 'ajouter', $plat->id],
                    [
                        'data' => ['redirect' => 'panier'],
                        'class' => 'payet-btn-primary payet-btn-block tabular-nums',
                    ],
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link('Retour à la carte', ['controller' => 'Plats', 'action' => 'index'], [
                'class' => 'payet-btn-secondary payet-btn-block',
            ]) ?>
        </div>
    </div>
</article>
