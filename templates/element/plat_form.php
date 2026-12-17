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

<div class="fiche-form-card">
    <?= $this->Form->create($plat, ['type' => 'file', 'class' => 'fiche-form', 'novalidate' => true]) ?>
        <div class="fiche-photo-preview">
            <?= $this->Html->image($imagePath, [
                'alt' => h($plat->nom ?: 'Aperçu du plat'),
                'class' => 'fiche-photo-img',
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('photo_file', [
                'label' => 'Photo du plat (JPEG, PNG ou WebP, max 5 Mo)',
                'type' => 'file',
                'accept' => 'image/jpeg,image/png,image/webp',
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('nom', [
                'label' => 'Nom du plat *',
                'placeholder' => 'Ex. Rougail saucisses & riz',
                'required' => true,
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('prix', [
                'label' => 'Prix (€) *',
                'type' => 'number',
                'step' => '0.10',
                'min' => '0.10',
                'placeholder' => '11.50',
                'required' => true,
            ]) ?>
        </div>

        <div class="form-group">
            <?= $this->Form->control('description', [
                'label' => 'Description',
                'type' => 'textarea',
                'rows' => 4,
                'placeholder' => 'Ingrédients, accompagnement et mode de préparation...',
            ]) ?>
        </div>

        <fieldset class="allergenes-fieldset">
            <legend>Allergènes présents</legend>
            <div class="allergenes-checkbox-grid">
                <?php foreach ($allergenesDisponibles as $index => $allergene) : ?>
                    <?php
                    $checkboxId = 'allergene-' . $index;
                    $coche = in_array($allergene, $allergenesActuels, true);
                    ?>
                    <label class="allergene-check-item" for="<?= h($checkboxId) ?>">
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

        <div class="fiche-form-actions">
            <?= $this->Form->button('Enregistrer la fiche', [
                'class' => 'btn-primary btn-block',
            ]) ?>
            <?= $this->Html->link('Annuler', ['controller' => 'CarteDuJour', 'action' => 'index'], [
                'class' => 'btn-secondary btn-block',
            ]) ?>
        </div>
    <?= $this->Form->end() ?>
</div>
