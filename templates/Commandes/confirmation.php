<?php
/**
 * Écran 5 — Confirmation de commande client (US8).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Commande $commande
 */

$this->assign('title', 'Commande confirmée');
?>

<section class="confirmation-section">
    <div class="confirmation-card">
        <div class="confirmation-header">
            <div class="confirmation-check" aria-hidden="true">✓</div>
            <span class="commande-numero-badge">N° <?= h((string)$commande->numero) ?></span>
        </div>

        <h1>Merci <?= h($commande->prenom) ?> !</h1>
        <p class="confirmation-subtitle">
            Votre commande a bien été transmise à M. Payet. Elle est en attente de validation avant préparation.
        </p>

        <div class="confirmation-recap">
            <div class="confirmation-client-row">
                <div>
                    <strong><?= h($commande->prenom . ' ' . $commande->nom) ?></strong>
                    <div class="confirmation-phone"><?= h($commande->telephone) ?></div>
                </div>
                <span class="etat-badge etat-badge--attente">En attente</span>
            </div>

            <ul class="recap-list">
                <?php foreach ($commande->lignes_commande as $ligne) : ?>
                    <?php $sousTotal = (float)$ligne->prix_unitaire * (int)$ligne->quantite; ?>
                    <li class="recap-row">
                        <span>
                            <?= h((string)$ligne->quantite) ?> × <?= h($ligne->plat->nom) ?>
                        </span>
                        <strong><?= h(number_format($sousTotal, 2, ',', ' ')) ?> €</strong>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="recap-total">
                <span>Total à régler</span>
                <strong><?= h(number_format((float)$commande->total, 2, ',', ' ')) ?> €</strong>
            </div>
        </div>

        <div class="creneaux-banner" role="note">
            <div class="creneaux-icon" aria-hidden="true">💶</div>
            <div class="creneaux-text">
                <strong>Paiement en espèces au retrait</strong>
                <span>Présentez votre nom au comptoir du P'tit Payet pour retirer votre repas.</span>
            </div>
        </div>

        <?= $this->Html->link('Retour à la carte du jour', ['controller' => 'Plats', 'action' => 'index'], [
            'class' => 'btn-primary btn-block',
        ]) ?>
    </div>
</section>
