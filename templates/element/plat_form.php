<?php
/**
 * Élément partagé pour le formulaire de fiche repas (écran 9 — US13).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Plat $plat
 * @var array<string> $allergenesDisponibles
 */

$imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
$allergenesActuels = is_array($plat->allergenes) ? $plat->allergenes : [];
?>

<div class="payet-panel">
    <?= $this->Form->create($plat, ['type' => 'file', 'novalidate' => true]) ?>
        <div class="payet-photo-preview">
            <?= $this->Html->image($imagePath, [
                'alt' => h($plat->nom ?: 'Aperçu du plat'),
                'class' => 'payet-card-img',
            ]) ?>
        </div>

        <div class="payet-form-group">
            <?= $this->Form->control('photo_file', [
                'label' => 'Photo du plat (JPEG, PNG ou WebP, max 5 Mo)',
                'type' => 'file',
                'class' => 'payet-input',
                'accept' => 'image/jpeg,image/png,image/webp',
            ]) ?>
        </div>

        <div class="payet-form-group">
            <?= $this->Form->control('nom', [
                'label' => 'Nom du plat *',
                'class' => 'payet-input',
                'placeholder' => 'Ex. Rougail saucisses & riz',
                'required' => true,
            ]) ?>
        </div>

        <div class="payet-form-group">
            <?= $this->Form->control('prix', [
                'label' => 'Prix (€) *',
                'type' => 'number',
                'class' => 'payet-input tabular-nums',
                'step' => '0.10',
                'min' => '0.10',
                'placeholder' => '11.50',
                'required' => true,
            ]) ?>
        </div>

        <div class="payet-form-group">
            <?= $this->Form->control('description', [
                'label' => 'Description',
                'type' => 'textarea',
                'class' => 'payet-input',
                'rows' => 4,
                'placeholder' => 'Ingrédients, accompagnement et mode de préparation...',
            ]) ?>
        </div>

        <fieldset class="payet-allergen-fieldset">
            <legend>Allergènes présents</legend>
            <div class="payet-allergen-grid">
                <?php foreach ($allergenesDisponibles as $index => $allergene) : ?>
                    <?php
                    $checkboxId = 'allergene-' . $index;
                    $coche = in_array($allergene, $allergenesActuels, true);
                    ?>
                    <label class="payet-allergen-option" for="<?= h($checkboxId) ?>">
                        <input
                            type="checkbox"
                            id="<?= h($checkboxId) ?>"
                            name="allergenes[]"
                            value="<?= h($allergene) ?>"
                            <?= $coche ? 'checked' : '' ?>
                        >
                        <span><?= h($allergene) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="payet-stack-actions">
            <?= $this->Form->button('Enregistrer la fiche', [
                'class' => 'payet-btn-primary payet-btn-block',
            ]) ?>
            <?= $this->Html->link('Annuler', ['controller' => 'CarteDuJour', 'action' => 'index'], [
                'class' => 'payet-btn-secondary payet-btn-block',
            ]) ?>
        </div>
    <?= $this->Form->end() ?>
</div>
