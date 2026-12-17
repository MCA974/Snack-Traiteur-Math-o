<?php
/**
 * Écran 8 — Gestion de la carte du jour et des fiches repas (US14).
 *
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plat> $plats
 * @var array<int, \App\Model\Entity\CarteDuJour> $lignesDuJour
 * @var string $aujourdHui
 */

$this->assign('title', 'Gestion de la carte');
$nbPlats = $plats->count();
?>

<?= $this->element('gestion_nav', ['actif' => 'carte']) ?>

<section class="gestion-carte">
    <div class="section-header">
        <div>
            <h1>Fiches repas</h1>
            <p class="gestion-refresh-note">
                Activez les plats proposés aujourd'hui (<?= h($aujourdHui) ?>)
            </p>
        </div>
        <?= $this->Html->link('+ Nouveau plat', ['controller' => 'Plats', 'action' => 'add'], [
            'class' => 'btn-primary',
        ]) ?>
    </div>

    <?php if ($nbPlats === 0) : ?>
        <div class="empty-carte">
            <h2>Aucune fiche repas créée</h2>
            <p>Ajoutez votre premier plat pour composer la carte du jour.</p>
            <div class="empty-carte-actions">
                <?= $this->Html->link('+ Nouveau plat', ['controller' => 'Plats', 'action' => 'add'], [
                    'class' => 'btn-primary',
                ]) ?>
            </div>
        </div>
    <?php else : ?>
        <div class="gestion-plats-list">
            <?php foreach ($plats as $plat) : ?>
                <?php
                $ligne = $lignesDuJour[$plat->id] ?? null;
                $auMenu = $ligne !== null && $ligne->au_menu;
                $imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
                ?>
                <article class="gestion-plat-card <?= $auMenu ? 'gestion-plat-card--actif' : '' ?>">
                    <div class="gestion-plat-main">
                        <div class="gestion-plat-thumb">
                            <?= $this->Html->image($imagePath, [
                                'alt' => h($plat->nom),
                                'class' => 'gestion-plat-img',
                            ]) ?>
                        </div>
                        <div class="gestion-plat-info">
                            <div class="gestion-plat-top">
                                <h2><?= h($plat->nom) ?></h2>
                                <?= $this->Html->link(
                                    '✏️ Modifier',
                                    ['controller' => 'Plats', 'action' => 'edit', $plat->id],
                                    ['class' => 'btn-edit-plat'],
                                ) ?>
                            </div>
                            <div class="gestion-plat-price">
                                <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> €
                            </div>
                        </div>
                    </div>

                    <div class="gestion-plat-toggle-row">
                        <span class="gestion-plat-status">
                            <?= $auMenu ? '✅ Au menu aujourd\'hui' : '⏸️ Hors carte aujourd\'hui' ?>
                        </span>
                        <?= $this->Form->postButton(
                            $auMenu ? 'Retirer du menu' : 'Mettre au menu',
                            ['controller' => 'CarteDuJour', 'action' => 'basculer', $plat->id],
                            ['class' => $auMenu ? 'toggle-btn is-on' : 'toggle-btn is-off'],
                        ) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
