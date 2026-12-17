<?php
/**
 * Écran 6 — Connexion à l'espace gérant de M. Payet (US9).
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Connexion gérant');
?>

<section class="login-section">
    <div class="login-card">
        <div class="login-badge-icon" aria-hidden="true">🔒</div>
        <p class="login-tag">Espace gérant • Accès protégé</p>
        <h1>Le p'tit Payet</h1>
        <p class="login-subtitle">
            Connectez-vous pour gérer les commandes du jour et la carte du snack.
        </p>

        <?= $this->Form->create(null, ['class' => 'login-form']) ?>
            <div class="form-group">
                <?= $this->Form->control('email', [
                    'label' => 'Adresse e-mail',
                    'type' => 'email',
                    'required' => true,
                    'placeholder' => 'payet@leptitpayet.re',
                    'autocomplete' => 'username',
                ]) ?>
            </div>

            <div class="form-group">
                <?= $this->Form->control('password', [
                    'label' => 'Mot de passe',
                    'type' => 'password',
                    'required' => true,
                    'placeholder' => 'Saisir votre mot de passe',
                    'autocomplete' => 'current-password',
                ]) ?>
            </div>

            <?= $this->Form->button('Se connecter', [
                'class' => 'btn-primary btn-block',
            ]) ?>
        <?= $this->Form->end() ?>

        <div class="login-back">
            <?= $this->Html->link('← Retour à l\'espace client', ['controller' => 'Plats', 'action' => 'index'], [
                'class' => 'back-link',
            ]) ?>
        </div>
    </div>
</section>
