<?php
/**
 * Accueil de l'espace gérant protégé (US9).
 *
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface|null $identity
 */

$this->assign('title', 'Espace gérant');
$email = $identity !== null ? (string)$identity->get('email') : '';
?>

<section class="gestion-home">
    <div class="section-header">
        <h1>Espace gérant</h1>
        <?php if ($email !== '') : ?>
            <span class="plats-count">Connecté : <?= h($email) ?></span>
        <?php endif; ?>
    </div>

    <div class="gestion-card">
        <h2>Bienvenue M. Payet</h2>
        <p>
            Votre espace de gestion est désormais sécurisé. Les écrans « Commandes du jour » et « Gestion de la carte »
            arrivent aux prochaines étapes.
        </p>

        <div class="gestion-home-actions">
            <?= $this->Html->link('Voir la carte client', ['controller' => 'Plats', 'action' => 'index'], [
                'class' => 'btn-secondary btn-block',
            ]) ?>
            <?= $this->Form->postButton('Se déconnecter', ['controller' => 'Users', 'action' => 'logout'], [
                'class' => 'btn-primary btn-block',
            ]) ?>
        </div>
    </div>
</section>
