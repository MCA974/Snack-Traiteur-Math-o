<?php
/**
 * Écran 4 — Validation de la commande client (US4, US7, US8).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Commande $commande
 * @var array<int, array{plat: \App\Model\Entity\Plat, quantite: int, prixUnitaire: float, sousTotal: float}> $lignesPanier
 * @var float $total
 * @var bool $dansCreneau
 */

$this->assign('title', 'Validation de la commande');
?>

<nav class="subpage-nav" aria-label="Navigation validation">
    <?= $this->Html->link('← Retour au panier', ['controller' => 'Panier', 'action' => 'index'], [
        'class' => 'back-link',
    ]) ?>
</nav>

<section class="commande-section">
    <div class="section-header">
        <h1>Validation</h1>
        <span class="plats-count"><?= h(number_format($total, 2, ',', ' ')) ?> €</span>
    </div>

    <div class="creneaux-banner" role="note">
        <div class="creneaux-icon" aria-hidden="true">💶</div>
        <div class="creneaux-text">
            <strong>Paiement en espèces au retrait</strong>
            <span>Aucun paiement en ligne. M. Payet valide votre commande avant préparation.</span>
        </div>
    </div>

    <?php if (!$dansCreneau) : ?>
        <div class="creneau-closed-alert" role="alert">
            <strong>Commandes fermées pour le moment</strong>
            <p>
                Les commandes sont acceptées uniquement le matin de <strong>9h à 11h</strong>
                et l'après-midi de <strong>16h à 19h</strong>.
            </p>
        </div>
    <?php endif; ?>

    <div class="commande-layout">
        <div class="commande-form-card">
            <h2>Vos coordonnées</h2>

            <?= $this->Form->create($commande, ['class' => 'commande-form', 'novalidate' => true]) ?>
                <div class="form-group">
                    <?= $this->Form->control('nom', [
                        'label' => 'Nom *',
                        'placeholder' => 'Ex. Martin',
                        'required' => true,
                        'autocomplete' => 'family-name',
                    ]) ?>
                </div>

                <div class="form-group">
                    <?= $this->Form->control('prenom', [
                        'label' => 'Prénom *',
                        'placeholder' => 'Ex. Camille',
                        'required' => true,
                        'autocomplete' => 'given-name',
                    ]) ?>
                </div>

                <div class="form-group">
                    <?= $this->Form->control('telephone', [
                        'label' => 'Numéro de téléphone *',
                        'type' => 'tel',
                        'placeholder' => 'Ex. 0692 12 34 56',
                        'required' => true,
                        'autocomplete' => 'tel',
                    ]) ?>
                </div>

                <div class="rgpd-notice">
                    Vos coordonnées servent uniquement à préparer votre commande du jour et à vous contacter si besoin.
                    Elles ne sont ni revendues ni conservées à des fins commerciales.
                </div>

                <div class="commande-total-bar">
                    <span>Total à régler sur place</span>
                    <strong><?= h(number_format($total, 2, ',', ' ')) ?> €</strong>
                </div>

                <?= $this->Form->button('Passer ma commande', [
                    'class' => 'btn-primary btn-block',
                    'disabled' => !$dansCreneau,
                ]) ?>
            <?= $this->Form->end() ?>
        </div>

        <aside class="commande-recap-card" aria-label="Récapitulatif du panier">
            <h2>Récapitulatif</h2>
            <ul class="recap-list">
                <?php foreach ($lignesPanier as $ligne) : ?>
                    <li class="recap-row">
                        <span>
                            <?= h((string)$ligne['quantite']) ?> × <?= h($ligne['plat']->nom) ?>
                        </span>
                        <strong><?= h(number_format($ligne['sousTotal'], 2, ',', ' ')) ?> €</strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="recap-total">
                <span>Total</span>
                <strong><?= h(number_format($total, 2, ',', ' ')) ?> €</strong>
            </div>
        </aside>
    </div>
</section>
