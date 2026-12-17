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

<nav class="payet-subnav" aria-label="Navigation validation">
    <a class="payet-back-link" href="<?= $this->Url->build(['controller' => 'Panier', 'action' => 'index']) ?>">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Retour au panier</span>
    </a>
</nav>

<section class="commande-section">
    <div class="payet-section-header">
        <h1 class="font-headline-lg">Validation</h1>
        <span class="payet-card-price tabular-nums"><?= h(number_format($total, 2, ',', ' ')) ?> €</span>
    </div>

    <div class="payet-banner-info" role="note">
        <span class="material-symbols-outlined" aria-hidden="true">payments</span>
        <div class="payet-banner-text">
            <strong>Paiement en espèces au retrait</strong>
            <span>Aucun paiement en ligne. M. Payet valide votre commande avant préparation.</span>
        </div>
    </div>

    <?php if (!$dansCreneau) : ?>
        <div class="payet-alert-error" role="alert">
            <strong>Commandes fermées pour le moment</strong>
            <p>
                Les commandes sont acceptées uniquement le matin de <strong>9h à 11h</strong>
                et l'après-midi de <strong>16h à 19h</strong>.
            </p>
        </div>
    <?php endif; ?>

    <div class="payet-checkout-grid">
        <div class="payet-panel">
            <h2 class="font-headline-md">Vos coordonnées</h2>

            <?= $this->Form->create($commande, ['novalidate' => true]) ?>
                <div class="payet-form-group">
                    <?= $this->Form->control('nom', [
                        'label' => 'Nom *',
                        'class' => 'payet-input',
                        'placeholder' => 'Ex. Martin',
                        'required' => true,
                        'autocomplete' => 'family-name',
                    ]) ?>
                </div>

                <div class="payet-form-group">
                    <?= $this->Form->control('prenom', [
                        'label' => 'Prénom *',
                        'class' => 'payet-input',
                        'placeholder' => 'Ex. Camille',
                        'required' => true,
                        'autocomplete' => 'given-name',
                    ]) ?>
                </div>

                <div class="payet-form-group">
                    <?= $this->Form->control('telephone', [
                        'label' => 'Numéro de téléphone *',
                        'type' => 'tel',
                        'class' => 'payet-input',
                        'placeholder' => 'Ex. 0692 12 34 56',
                        'required' => true,
                        'autocomplete' => 'tel',
                    ]) ?>
                </div>

                <div class="payet-rgpd-box">
                    <span class="material-symbols-outlined" aria-hidden="true">info</span>
                    <span>
                        Vos coordonnées servent uniquement à préparer votre commande du jour et à vous contacter si besoin.
                        Elles ne sont ni revendues ni conservées à des fins commerciales.
                    </span>
                </div>

                <div class="payet-recap-total">
                    <span>Total à régler sur place</span>
                    <strong class="tabular-nums"><?= h(number_format($total, 2, ',', ' ')) ?> €</strong>
                </div>

                <?= $this->Form->button('Passer ma commande', [
                    'class' => 'payet-btn-primary payet-btn-block',
                    'disabled' => !$dansCreneau,
                ]) ?>
            <?= $this->Form->end() ?>
        </div>

        <aside class="payet-panel" aria-label="Récapitulatif du panier">
            <h2 class="font-headline-md">Récapitulatif</h2>
            <ul class="payet-recap-list">
                <?php foreach ($lignesPanier as $ligne) : ?>
                    <li class="payet-recap-row">
                        <span>
                            <?= h((string)$ligne['quantite']) ?> × <?= h($ligne['plat']->nom) ?>
                        </span>
                        <strong class="tabular-nums">
                            <?= h(number_format($ligne['sousTotal'], 2, ',', ' ')) ?> €
                        </strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="payet-recap-total">
                <span>Total</span>
                <strong class="tabular-nums"><?= h(number_format($total, 2, ',', ' ')) ?> €</strong>
            </div>
        </aside>
    </div>
</section>
