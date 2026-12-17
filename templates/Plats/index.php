<?php
/**
 * Écran 1 — Carte du jour côté client (US1 / US2).
 *
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\CarteDuJour> $platsDuJour
 * @var int|null $panierCount
 */

$this->assign('title', 'Carte du jour');
$nbPlats = $platsDuJour->count();
$nbArticlesPanier = $panierCount ?? 0;
?>

<section class="creneaux-banner" aria-label="Horaires de commande">
    <div class="creneaux-icon" aria-hidden="true">🕒</div>
    <div class="creneaux-text">
        <strong>Commandes : 9h - 11h et 16h - 19h</strong>
        <span>Paiement en espèces au retrait</span>
    </div>
</section>

<section class="carte-section">
    <div class="section-header">
        <h1>La carte du jour</h1>
        <?php if ($nbPlats > 0) : ?>
            <span class="plats-count">
                <?= h((string)$nbPlats) ?> <?= $nbPlats > 1 ? 'plats disponibles' : 'plat disponible' ?>
            </span>
        <?php endif; ?>
    </div>

    <?php if ($nbPlats === 0) : ?>
        <div class="empty-carte">
            <h2>La carte du jour arrive bientôt</h2>
            <p>M. Payet prépare les plats d'aujourd'hui. Revenez dans quelques instants.</p>
        </div>
    <?php else : ?>
        <div class="plats-grid">
            <?php foreach ($platsDuJour as $ligneCarte) : ?>
                <?php $plat = $ligneCarte->plat; ?>
                <?php
                $imagePath = !empty($plat->photo)
                    ? 'plats/' . $plat->photo
                    : 'plat-defaut.svg';
                ?>
                <article class="plat-card">
                    <a class="plat-card-link" href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'view', $plat->id]) ?>">
                        <div class="plat-card-media">
                            <?= $this->Html->image($imagePath, [
                                'alt' => h($plat->nom),
                                'class' => 'plat-card-img',
                                'loading' => 'lazy',
                            ]) ?>
                        </div>
                        <div class="plat-card-body">
                            <div class="plat-card-top">
                                <h2 class="plat-card-title"><?= h($plat->nom) ?></h2>
                                <span class="plat-card-price">
                                    <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> €
                                </span>
                            </div>
                            <?php if (!empty($plat->description)) : ?>
                                <p class="plat-card-desc"><?= h($plat->description) ?></p>
                            <?php endif; ?>
                            <span class="plat-card-more">Voir la fiche et les allergènes →</span>
                        </div>
                    </a>
                    <div class="plat-card-actions">
                        <?= $this->Form->postButton(
                            '+ Ajouter',
                            ['controller' => 'Panier', 'action' => 'ajouter', $plat->id],
                            ['class' => 'btn-primary btn-block']
                        ) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($nbArticlesPanier > 0) : ?>
        <div class="sticky-cart-bar">
            <?= $this->Html->link(
                sprintf(
                    'Voir le panier (%d %s) →',
                    $nbArticlesPanier,
                    $nbArticlesPanier > 1 ? 'plats' : 'plat'
                ),
                ['controller' => 'Panier', 'action' => 'index'],
                ['class' => 'btn-primary btn-block sticky-cart-btn']
            ) ?>
        </div>
    <?php endif; ?>
</section>
