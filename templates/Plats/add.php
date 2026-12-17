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

<nav class="payet-subnav" aria-label="Retour à la gestion de la carte">
    <a class="payet-back-link" href="<?= $this->Url->build(['controller' => 'CarteDuJour', 'action' => 'index']) ?>">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Retour aux fiches repas</span>
    </a>
</nav>

<section class="payet-narrow">
    <div class="payet-section-header">
        <h1 class="font-headline-lg">Nouveau plat</h1>
    </div>

    <?= $this->element('plat_form', compact('plat', 'allergenesDisponibles')) ?>
</section>
