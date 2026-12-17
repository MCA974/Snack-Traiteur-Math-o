<?php
/**
 * Écran 9 — Modification d'une fiche repas existante (US13).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Plat $plat
 * @var array<string> $allergenesDisponibles
 */

$this->assign('title', 'Modifier ' . $plat->nom);
?>

<?= $this->element('gestion_nav', ['actif' => 'carte']) ?>

<nav class="subpage-nav" aria-label="Retour à la gestion de la carte">
    <?= $this->Html->link('← Retour aux fiches repas', ['controller' => 'CarteDuJour', 'action' => 'index'], [
        'class' => 'back-link',
    ]) ?>
</nav>

<section class="fiche-form-section">
    <div class="section-header">
        <h1>Modifier la fiche repas</h1>
    </div>

    <?= $this->element('plat_form', compact('plat', 'allergenesDisponibles')) ?>
</section>
