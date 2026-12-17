<?php
/**
 * Écran 5 — Confirmation de commande client (US8).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Commande $commande
 */

$this->assign('title', 'Commande confirmée');
?>

<section class="payet-narrow">
    <div class="payet-panel">
        <div class="payet-confirm-head">
            <div class="payet-confirm-icon" aria-hidden="true">
                <span class="material-symbols-outlined">check</span>
            </div>
            <span class="payet-badge-pending tabular-nums">N° <?= h((string)$commande->numero) ?></span>
        </div>

        <h1 class="font-display-lg">Merci <?= h($commande->prenom) ?> !</h1>
        <p class="payet-confirm-sub">
            Votre commande a bien été transmise à M. Payet. Elle est en attente de validation avant préparation.
        </p>

        <div class="payet-confirm-recap">
            <div class="payet-confirm-client">
                <div>
                    <strong><?= h($commande->prenom . ' ' . $commande->nom) ?></strong>
                    <div class="payet-confirm-phone tabular-nums"><?= h($commande->telephone) ?></div>
                </div>
                <span class="payet-badge-pending">En attente</span>
            </div>

            <ul class="payet-recap-list">
                <?php foreach ($commande->lignes_commande as $ligne) : ?>
                    <?php $sousTotal = (float)$ligne->prix_unitaire * (int)$ligne->quantite; ?>
                    <li class="payet-recap-row">
                        <span>
                            <?= h((string)$ligne->quantite) ?> × <?= h($ligne->plat->nom) ?>
                        </span>
                        <strong class="tabular-nums">
                            <?= h(number_format($sousTotal, 2, ',', ' ')) ?> €
                        </strong>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="payet-recap-total" style="margin-bottom: 0;">
                <span>Total à régler</span>
                <strong class="tabular-nums"><?= h(number_format((float)$commande->total, 2, ',', ' ')) ?> €</strong>
            </div>
        </div>

        <div class="payet-banner-info" role="note">
            <span class="material-symbols-outlined" aria-hidden="true">payments</span>
            <div class="payet-banner-text">
                <strong>Paiement en espèces au retrait</strong>
                <span>Présentez votre nom au comptoir du P'tit Payet pour retirer votre repas.</span>
            </div>
        </div>

        <?= $this->Html->link('Retour à la carte du jour', ['controller' => 'Plats', 'action' => 'index'], [
            'class' => 'payet-btn-primary payet-btn-block',
        ]) ?>
    </div>
</section>
