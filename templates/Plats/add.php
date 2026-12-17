<?php
/**
 * Écran 9 — Ajout d'une fiche repas (US13).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Plat $plat
 * @var array<string> $allergenesDisponibles
 */

$this->assign('title', 'Nouveau plat');
?>

<?= $this->element('gestion_nav', ['actif' => 'carte']) ?>

<nav class="subpage-nav" aria-label="Retour à la gestion de la carte">
    <?= $this->Html->link('← Retour aux fiches repas', ['controller' => 'CarteDuJour', 'action' => 'index'], [
        'class' => 'back-link',
    ]) ?>
</nav>

<section class="fiche-form-section">
    <div class="section-header">
        <h1>Nouveau plat</h1>
    </div>

    <?= $this->element('plat_form', compact('plat', 'allergenesDisponibles')) ?>
</section>
