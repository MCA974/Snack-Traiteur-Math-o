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
    <div class="section-header">
        <div>
            <h1>Commandes du jour</h1>
            <p class="gestion-refresh-note">Actualisation automatique toutes les 15 secondes</p>
        </div>
        <span class="plats-count">
            <?= h((string)$nbCommandes) ?> <?= $nbCommandes > 1 ? 'commandes' : 'commande' ?>
        </span>
    </div>

    <?php if ($nbCommandes === 0) : ?>
        <div class="empty-carte">
            <h2>Aucune commande pour le moment</h2>
            <p>Les nouvelles commandes passées par vos clients apparaîtront ici automatiquement.</p>
        </div>
    <?php else : ?>
        <div class="commandes-grid">
            <?php foreach ($commandes as $commande) : ?>
                <?php
                $estEnAttente = $commande->etat === Commande::ETAT_EN_ATTENTE;
                $estValidee = $commande->etat === Commande::ETAT_VALIDEE;
                $heure = $commande->created->setTimezone('Indian/Reunion')->format('H\hi');
                $telHref = preg_replace('/\s+/', '', $commande->telephone);
                ?>
                <article class="commande-card <?= $estValidee ? 'commande-card--validee' : '' ?>">
                    <div class="commande-card-head">
                        <div>
                            <div class="commande-card-identity">
                                <span class="commande-numero-mini">N° <?= h((string)$commande->numero) ?></span>
                                <strong><?= h($commande->prenom . ' ' . $commande->nom) ?></strong>
                            </div>
                            <div class="commande-card-meta">
                                <a class="commande-tel-link" href="tel:<?= h((string)$telHref) ?>">
                                    📞 <?= h($commande->telephone) ?>
                                </a>
                                <span class="commande-heure">• <?= h($heure) ?></span>
                            </div>
                        </div>

                        <?php if ($estEnAttente) : ?>
                            <span class="etat-badge etat-badge--attente">En attente</span>
                        <?php elseif ($estValidee) : ?>
                            <span class="etat-badge etat-badge--validee">Validée</span>
                        <?php else : ?>
                            <span class="etat-badge etat-badge--refusee">Refusée</span>
                        <?php endif; ?>
                    </div>

                    <ul class="commande-lignes">
                        <?php foreach ($commande->lignes_commande as $ligne) : ?>
                            <?php $sousTotal = (float)$ligne->prix_unitaire * (int)$ligne->quantite; ?>
                            <li class="commande-ligne-row">
                                <span>
                                    <strong><?= h((string)$ligne->quantite) ?> ×</strong>
                                    <?= h($ligne->plat->nom) ?>
                                </span>
                                <span><?= h(number_format($sousTotal, 2, ',', ' ')) ?> €</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="commande-card-footer">
                        <div class="commande-card-total">
                            <span>Total espèces</span>
                            <strong><?= h(number_format((float)$commande->total, 2, ',', ' ')) ?> €</strong>
                        </div>

                        <?php if ($estEnAttente) : ?>
                            <div class="commande-card-actions">
                                <?= $this->Form->postButton(
                                    '✓ Valider',
                                    ['controller' => 'Commandes', 'action' => 'valider', $commande->id],
                                    ['class' => 'btn-primary btn-block'],
                                ) ?>
                            </div>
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
