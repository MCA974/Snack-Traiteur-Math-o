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

<nav class="subpage-nav" aria-label="Navigation du panier">
    <?= $this->Html->link('← Retour à la carte du jour', ['controller' => 'Plats', 'action' => 'index'], [
        'class' => 'back-link',
    ]) ?>
</nav>

<section class="panier-section">
    <div class="section-header">
        <h1>Mon panier</h1>
        <span class="plats-count">
            <?= h((string)$nbArticles) ?> <?= $nbArticles > 1 ? 'portions' : 'portion' ?>
        </span>
    </div>

    <?php if ($lignesPanier === []) : ?>
        <div class="empty-carte">
            <h2>Votre panier est vide</h2>
            <p>Ajoutez un ou plusieurs plats depuis la carte du jour pour préparer votre commande.</p>
            <div class="empty-carte-actions">
                <?= $this->Html->link('Voir la carte du jour', ['controller' => 'Plats', 'action' => 'index'], [
                    'class' => 'btn-primary',
                ]) ?>
            </div>
        </div>
    <?php else : ?>
        <div class="panier-list">
            <?php foreach ($lignesPanier as $ligne) : ?>
                <?php
                $plat = $ligne['plat'];
                $quantite = $ligne['quantite'];
                $sousTotal = $ligne['sousTotal'];
                $imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
                ?>
                <article class="panier-item">
                    <div class="panier-item-main">
                        <div class="panier-item-thumb">
                            <?= $this->Html->image($imagePath, [
                                'alt' => h($plat->nom),
                                'class' => 'panier-item-img',
                            ]) ?>
                        </div>
                        <div class="panier-item-info">
                            <div class="panier-item-top">
                                <h2 class="panier-item-title">
                                    <?= $this->Html->link(
                                        $plat->nom,
                                        ['controller' => 'Plats', 'action' => 'view', $plat->id],
                                        ['class' => 'panier-item-link']
                                    ) ?>
                                </h2>
                                <span class="panier-item-subtotal">
                                    <?= h(number_format($sousTotal, 2, ',', ' ')) ?> €
                                </span>
                            </div>
                            <span class="panier-item-unit">
                                <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> € / u.
                            </span>

                            <div class="panier-item-controls">
                                <div class="qty-stepper" aria-label="Quantité pour <?= h($plat->nom) ?>">
                                    <?= $this->Form->postButton(
                                        '−',
                                        ['controller' => 'Panier', 'action' => 'modifier', $plat->id],
                                        [
                                            'data' => ['operation' => 'moins'],
                                            'class' => 'qty-btn',
                                            'aria-label' => 'Retirer une portion de ' . $plat->nom,
                                        ]
                                    ) ?>
                                    <span class="qty-value"><?= h((string)$quantite) ?></span>
                                    <?= $this->Form->postButton(
                                        '+',
                                        ['controller' => 'Panier', 'action' => 'modifier', $plat->id],
                                        [
                                            'data' => ['operation' => 'plus'],
                                            'class' => 'qty-btn',
                                            'aria-label' => 'Ajouter une portion de ' . $plat->nom,
                                        ]
                                    ) ?>
                                </div>

                                <?= $this->Form->postButton(
                                    'Retirer',
                                    ['controller' => 'Panier', 'action' => 'retirer', $plat->id],
                                    ['class' => 'btn-remove']
                                ) ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="panier-summary">
            <div class="panier-total-row">
                <span>Total</span>
                <strong class="panier-total-value">
                    <?= h(number_format($total, 2, ',', ' ')) ?> €
                </strong>
            </div>
            <p class="panier-cash-note">
                Paiement uniquement en espèces au retrait sur place.
            </p>
            <div class="panier-actions">
                <?= $this->Html->link('Valider ma commande →', ['controller' => 'Commandes', 'action' => 'add'], [
                    'class' => 'btn-primary btn-block',
                ]) ?>
                <?= $this->Html->link('← Ajouter d\'autres plats', ['controller' => 'Plats', 'action' => 'index'], [
                    'class' => 'btn-secondary btn-block',
                ]) ?>
            </div>
        </div>
    <?php endif; ?>
</section>
