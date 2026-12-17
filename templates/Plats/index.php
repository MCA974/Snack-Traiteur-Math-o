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
$nbDisponibles = 0;
foreach ($platsDuJour as $ligne) {
    if (!$ligne->epuise) {
        $nbDisponibles++;
    }
}
$nbArticlesPanier = $panierCount ?? 0;
?>

<section class="payet-banner-info" aria-label="Informations de commande">
    <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
    <div class="payet-banner-text">
        <strong>Commandes ouvertes à toute heure</strong>
        <span>Retrait : 9h - 11h et 16h - 19h • Paiement en espèces au retrait</span>
    </div>
</section>

<section class="carte-section">
    <div class="payet-section-header">
        <h1 class="font-headline-lg">La carte du jour</h1>
        <?php if ($nbPlats > 0) : ?>
            <span class="payet-count-label tabular-nums">
                <?= h((string)$nbDisponibles) ?> <?= $nbDisponibles > 1 ? 'plats disponibles' : 'plat disponible' ?>
            </span>
        <?php endif; ?>
    </div>

    <?php if ($nbPlats === 0) : ?>
        <div class="payet-empty-box">
            <h2 class="font-headline-md">La carte du jour arrive bientôt</h2>
            <p>M. Payet prépare les plats d'aujourd'hui. Revenez dans quelques instants.</p>
        </div>
    <?php else : ?>
        <div class="payet-grid payet-grid-3">
            <?php foreach ($platsDuJour as $ligneCarte) : ?>
                <?php
                $plat = $ligneCarte->plat;
                $estEpuise = (bool)$ligneCarte->epuise;
                $imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
                $allergenes = is_array($plat->allergenes) ? $plat->allergenes : [];
                ?>
                <article class="payet-card <?= $estEpuise ? 'payet-card-soldout' : 'payet-card-interactive' ?>">
                    <a
                        class="payet-card-link"
                        href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'view', $plat->id]) ?>"
                    >
                        <div class="payet-card-media">
                            <?= $this->Html->image($imagePath, [
                                'alt' => h($plat->nom),
                                'class' => 'payet-card-img',
                                'loading' => 'lazy',
                            ]) ?>
                            <?php if ($estEpuise) : ?>
                                <span class="payet-badge-soldout payet-soldout-overlay">Épuisé</span>
                            <?php endif; ?>
                        </div>
                        <div class="payet-card-body">
                            <div class="payet-card-top">
                                <h2 class="payet-card-title"><?= h($plat->nom) ?></h2>
                                <span class="payet-card-price tabular-nums">
                                    <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> €
                                </span>
                            </div>
                            <?php if (!empty($plat->description)) : ?>
                                <p class="payet-card-desc"><?= h($plat->description) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="payet-card-allergens-strip">
                        <span class="material-symbols-outlined" aria-hidden="true">warning</span>
                        <span>Allergènes présents :</span>
                        <?php if ($allergenes !== []) : ?>
                            <?php foreach ($allergenes as $allergene) : ?>
                                <span class="payet-chip-mini"><?= h((string)$allergene) ?></span>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <span class="payet-allergens-empty">Aucun allergène déclaré</span>
                        <?php endif; ?>
                    </div>

                    <div class="payet-card-actions">
                        <?php if ($estEpuise) : ?>
                            <button type="button" class="payet-btn-disabled payet-btn-block" disabled>
                                Épuisé
                            </button>
                        <?php else : ?>
                            <?= $this->Form->postButton(
                                '+ Ajouter',
                                ['controller' => 'Panier', 'action' => 'ajouter', $plat->id],
                                ['class' => 'payet-btn-primary payet-btn-block'],
                            ) ?>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($nbArticlesPanier > 0) : ?>
        <div class="payet-sticky-bar">
            <?= $this->Html->link(
                sprintf(
                    'Voir le panier (%d %s) →',
                    $nbArticlesPanier,
                    $nbArticlesPanier > 1 ? 'plats' : 'plat',
                ),
                ['controller' => 'Panier', 'action' => 'index'],
                ['class' => 'payet-btn-primary payet-btn-block tabular-nums'],
            ) ?>
        </div>
    <?php endif; ?>
</section>
