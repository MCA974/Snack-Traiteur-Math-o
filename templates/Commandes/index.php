<?php
/**
 * Écran 7 — Liste des commandes du jour pour M. Payet (US10, US11).
 *
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\Commande> $commandes
 */

use App\Model\Entity\Commande;

$this->assign('title', 'Commandes du jour');
$nbCommandes = $commandes->count();
?>

<?= $this->element('gestion_nav', ['actif' => 'commandes']) ?>

<section class="gestion-commandes">
    <div class="payet-section-header">
        <div>
            <h1 class="font-headline-lg">Commandes du jour</h1>
            <p class="payet-refresh-note">Actualisation automatique toutes les 15 secondes</p>
        </div>
        <span class="payet-count-label tabular-nums">
            <?= h((string)$nbCommandes) ?> <?= $nbCommandes > 1 ? 'commandes' : 'commande' ?>
        </span>
    </div>

    <?php if ($nbCommandes === 0) : ?>
        <div class="payet-empty-box">
            <h2 class="font-headline-md">Aucune commande pour le moment</h2>
            <p>Les nouvelles commandes passées par vos clients apparaîtront ici automatiquement.</p>
        </div>
    <?php else : ?>
        <div class="payet-grid">
            <?php foreach ($commandes as $commande) : ?>
                <?php
                $estEnAttente = $commande->etat === Commande::ETAT_EN_ATTENTE;
                $estValidee = $commande->etat === Commande::ETAT_VALIDEE;
                $heure = $commande->created->setTimezone('Indian/Reunion')->format('H\hi');
                $telHref = preg_replace('/\s+/', '', $commande->telephone);
                ?>
                <article class="payet-card payet-order-card">
                    <div class="payet-order-head">
                        <div>
                            <div class="payet-order-identity">
                                <span class="payet-order-num tabular-nums">N° <?= h((string)$commande->numero) ?></span>
                                <strong class="font-title-lg"><?= h($commande->prenom . ' ' . $commande->nom) ?></strong>
                            </div>
                            <div class="payet-order-meta">
                                <a class="payet-tel-link tabular-nums" href="tel:<?= h((string)$telHref) ?>">
                                    <span class="material-symbols-outlined" aria-hidden="true">call</span>
                                    <span><?= h($commande->telephone) ?></span>
                                </a>
                                <span class="tabular-nums">• <?= h($heure) ?></span>
                            </div>
                        </div>

                        <?php if ($estEnAttente) : ?>
                            <span class="payet-badge-pending">En attente</span>
                        <?php elseif ($estValidee) : ?>
                            <span class="payet-badge-validated">Validée</span>
                        <?php else : ?>
                            <span class="payet-badge-refused">Refusée</span>
                        <?php endif; ?>
                    </div>

                    <ul class="payet-order-lines">
                        <?php foreach ($commande->lignes_commande as $ligne) : ?>
                            <?php $sousTotal = (float)$ligne->prix_unitaire * (int)$ligne->quantite; ?>
                            <li class="payet-order-line">
                                <span>
                                    <strong class="tabular-nums"><?= h((string)$ligne->quantite) ?> ×</strong>
                                    <?= h($ligne->plat->nom) ?>
                                </span>
                                <span class="tabular-nums"><?= h(number_format($sousTotal, 2, ',', ' ')) ?> €</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="payet-order-footer">
                        <div class="payet-order-total">
                            <span>Total espèces</span>
                            <strong class="tabular-nums">
                                <?= h(number_format((float)$commande->total, 2, ',', ' ')) ?> €
                            </strong>
                        </div>

                        <?php if ($estEnAttente) : ?>
                            <?= $this->Form->postButton(
                                '✓ Valider',
                                ['controller' => 'Commandes', 'action' => 'valider', $commande->id],
                                ['class' => 'payet-btn-primary payet-btn-block'],
                            ) ?>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<script>
(function () {
    var enCoursDeSoumission = false;
    document.addEventListener('submit', function () {
        enCoursDeSoumission = true;
    });
    window.setInterval(function () {
        if (!enCoursDeSoumission && document.visibilityState === 'visible') {
            window.location.reload();
        }
    }, 15000);
})();
</script>
