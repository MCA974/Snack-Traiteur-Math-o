<?php
/**
 * Écran 6 — Connexion à l'espace gérant de M. Payet (US9).
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Connexion gérant');
?>

<section class="payet-login-box">
    <div class="payet-panel">
        <div class="payet-login-icon" aria-hidden="true">
            <span class="material-symbols-outlined">lock</span>
        </div>
        <p class="payet-login-tag">Espace gérant • Accès protégé</p>
        <h1 class="font-display-lg">Le p'tit Payet</h1>
        <p class="payet-confirm-sub">
            Connectez-vous pour gérer les commandes du jour et la carte du snack.
        </p>

        <?= $this->Form->create(null, ['class' => 'payet-login-form']) ?>
            <div class="payet-form-group">
                <?= $this->Form->control('email', [
                    'label' => 'Adresse e-mail',
                    'type' => 'email',
                    'class' => 'payet-input',
                    'required' => true,
                    'placeholder' => 'payet@leptitpayet.re',
                    'autocomplete' => 'username',
                ]) ?>
            </div>

            <div class="payet-form-group">
                <?= $this->Form->control('password', [
                    'label' => 'Mot de passe',
                    'type' => 'password',
                    'class' => 'payet-input',
                    'required' => true,
                    'placeholder' => 'Saisir votre mot de passe',
                    'autocomplete' => 'current-password',
                ]) ?>
            </div>

            <?= $this->Form->button('Se connecter', [
                'class' => 'payet-btn-primary payet-btn-block',
            ]) ?>
        <?= $this->Form->end() ?>

        <div class="payet-login-back">
            <a class="payet-back-link" href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'index']) ?>">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                <span>Retour à l'espace client</span>
            </a>
        </div>
    </div>
</section>
