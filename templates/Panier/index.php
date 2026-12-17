<?php
/**
 * Écran 3 — Panier du client (US5).
 *
 * @var \App\View\AppView $this
 * @var array<int, array{plat: \App\Model\Entity\Plat, quantite: int, sousTotal: float}> $lignesPanier
 * @var float $total
 * @var int|null $panierCount
 */

$this->assign('title', 'Mon panier');
$nbArticles = $panierCount ?? 0;
?>

<nav class="payet-subnav" aria-label="Navigation du panier">
    <a class="payet-back-link" href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'index']) ?>">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Retour à la carte du jour</span>
    </a>
</nav>

<section class="panier-section">
    <div class="payet-section-header">
        <h1 class="font-headline-lg">Mon panier</h1>
        <span class="payet-count-label tabular-nums">
            <?= h((string)$nbArticles) ?> <?= $nbArticles > 1 ? 'portions' : 'portion' ?>
        </span>
    </div>

    <?php if ($lignesPanier === []) : ?>
        <div class="payet-empty-box">
            <h2 class="font-headline-md">Votre panier est vide</h2>
            <p>Ajoutez un ou plusieurs plats depuis la carte du jour pour préparer votre commande.</p>
            <?= $this->Html->link('Voir la carte du jour', ['controller' => 'Plats', 'action' => 'index'], [
                'class' => 'payet-btn-primary',
            ]) ?>
        </div>
    <?php else : ?>
        <div class="payet-cart-list">
            <?php foreach ($lignesPanier as $ligne) : ?>
                <?php
                $plat = $ligne['plat'];
                $quantite = $ligne['quantite'];
                $sousTotal = $ligne['sousTotal'];
                $imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
                ?>
                <article class="payet-cart-item">
                    <div class="payet-cart-thumb">
                        <?= $this->Html->image($imagePath, [
                            'alt' => h($plat->nom),
                            'class' => 'payet-cart-img',
                        ]) ?>
                    </div>
                    <div class="payet-cart-info">
                        <div class="payet-cart-top">
                            <h2 class="payet-cart-title">
                                <?= $this->Html->link(
                                    $plat->nom,
                                    ['controller' => 'Plats', 'action' => 'view', $plat->id],
                                ) ?>
                            </h2>
                            <span class="payet-cart-subtotal tabular-nums">
                                <?= h(number_format($sousTotal, 2, ',', ' ')) ?> €
                            </span>
                        </div>
                        <span class="payet-cart-unit tabular-nums">
                            <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> € / u.
                        </span>

                        <div class="payet-cart-controls">
                            <div class="payet-qty-stepper" aria-label="Quantité pour <?= h($plat->nom) ?>">
                                <?= $this->Form->postButton(
                                    '−',
                                    ['controller' => 'Panier', 'action' => 'modifier', $plat->id],
                                    [
                                        'data' => ['operation' => 'moins'],
                                        'class' => 'payet-qty-btn',
                                        'aria-label' => 'Retirer une portion de ' . $plat->nom,
                                    ],
                                ) ?>
                                <span class="payet-qty-value tabular-nums"><?= h((string)$quantite) ?></span>
                                <?= $this->Form->postButton(
                                    '+',
                                    ['controller' => 'Panier', 'action' => 'modifier', $plat->id],
                                    [
                                        'data' => ['operation' => 'plus'],
                                        'class' => 'payet-qty-btn',
                                        'aria-label' => 'Ajouter une portion de ' . $plat->nom,
                                    ],
                                ) ?>
                            </div>

                            <?= $this->Form->postButton(
                                'Retirer',
                                ['controller' => 'Panier', 'action' => 'retirer', $plat->id],
                                ['class' => 'payet-btn-remove'],
                            ) ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="payet-summary-card">
            <div class="payet-total-row">
                <span>Total</span>
                <strong class="payet-total-value tabular-nums">
                    <?= h(number_format($total, 2, ',', ' ')) ?> €
                </strong>
            </div>
            <p class="payet-cash-note">
                <span class="material-symbols-outlined" aria-hidden="true">payments</span>
                <span>Paiement uniquement en espèces au retrait sur place.</span>
            </p>
            <div class="payet-stack-actions">
                <?= $this->Html->link('Valider ma commande →', ['controller' => 'Commandes', 'action' => 'add'], [
                    'class' => 'payet-btn-primary payet-btn-block',
                ]) ?>
                <?= $this->Html->link("Ajouter d'autres plats", ['controller' => 'Plats', 'action' => 'index'], [
                    'class' => 'payet-btn-secondary payet-btn-block',
                ]) ?>
            </div>
        </div>
    <?php endif; ?>
</section>
