<?php
/**
 * Barre de navigation de l'espace gérant de M. Payet (écrans 7 à 9).
 *
 * @var \App\View\AppView $this
 * @var string $actif Onglet actif ('commandes' ou 'carte').
 */

$ongletActif = $actif ?? 'commandes';
?>

<nav class="payet-gestion-nav" aria-label="Navigation de l'espace gérant">
    <div class="payet-gestion-tabs">
        <a
            class="payet-gestion-tab<?= $ongletActif === 'commandes' ? ' is-active' : '' ?>"
            href="<?= $this->Url->build(['controller' => 'Commandes', 'action' => 'index']) ?>"
        >
            <span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>
            <span>Commandes</span>
        </a>
        <a
            class="payet-gestion-tab<?= $ongletActif === 'carte' ? ' is-active' : '' ?>"
            href="<?= $this->Url->build(['controller' => 'CarteDuJour', 'action' => 'index']) ?>"
        >
            <span class="material-symbols-outlined" aria-hidden="true">restaurant_menu</span>
            <span>Carte du jour</span>
        </a>
        <a
            class="payet-gestion-tab"
            href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'index']) ?>"
        >
            <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
            <span>Voir site</span>
        </a>
    </div>
    <?= $this->Form->postButton(
        'Déconnexion',
        ['controller' => 'Users', 'action' => 'logout'],
        ['class' => 'payet-logout-btn'],
    ) ?>
</nav>
