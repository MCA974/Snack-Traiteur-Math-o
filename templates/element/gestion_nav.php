<?php
/**
 * Barre de navigation de l'espace gérant de M. Payet (écrans 7 à 9).
 *
 * @var \App\View\AppView $this
 * @var string $actif Onglet actif ('commandes', 'carte' ou 'plats').
 */

$ongletActif = $actif ?? 'commandes';
?>

<nav class="gestion-nav" aria-label="Navigation de l'espace gérant">
    <div class="gestion-nav-tabs">
        <?= $this->Html->link(
            '📋 Commandes',
            ['controller' => 'Commandes', 'action' => 'index'],
            ['class' => 'gestion-tab' . ($ongletActif === 'commandes' ? ' is-active' : '')],
        ) ?>
        <?= $this->Html->link(
            '🍽️ Carte du jour',
            ['controller' => 'CarteDuJour', 'action' => 'index'],
            ['class' => 'gestion-tab' . ($ongletActif === 'carte' ? ' is-active' : '')],
        ) ?>
        <?= $this->Html->link(
            '👀 Voir site',
            ['controller' => 'Plats', 'action' => 'index'],
            ['class' => 'gestion-tab'],
        ) ?>
    </div>
    <?= $this->Form->postButton(
        'Déconnexion',
        ['controller' => 'Users', 'action' => 'logout'],
        ['class' => 'gestion-logout-btn'],
    ) ?>
</nav>
