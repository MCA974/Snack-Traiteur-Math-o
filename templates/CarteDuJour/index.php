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
    <div class="payet-section-header">
        <div>
            <h1 class="font-headline-lg">Fiches repas</h1>
            <p class="payet-refresh-note tabular-nums">
                Activez les plats proposés aujourd'hui (<?= h($aujourdHui) ?>)
            </p>
        </div>
        <a class="payet-btn-primary" href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'add']) ?>">
            <span class="material-symbols-outlined" aria-hidden="true">add</span>
            <span>Nouveau plat</span>
        </a>
    </div>

    <?php if ($nbPlats === 0) : ?>
        <div class="payet-empty-box">
            <h2 class="font-headline-md">Aucune fiche repas créée</h2>
            <p>Ajoutez votre premier plat pour composer la carte du jour.</p>
            <?= $this->Html->link('+ Nouveau plat', ['controller' => 'Plats', 'action' => 'add'], [
                'class' => 'payet-btn-primary',
            ]) ?>
        </div>
    <?php else : ?>
        <div class="payet-grid">
            <?php foreach ($plats as $plat) : ?>
                <?php
                $ligne = $lignesDuJour[$plat->id] ?? null;
                $auMenu = $ligne !== null && $ligne->au_menu;
                $estEpuise = $auMenu && $ligne->epuise;
                $imagePath = !empty($plat->photo) ? 'plats/' . $plat->photo : 'plat-defaut.svg';
                ?>
                <article class="payet-card payet-menu-row-card<?= $auMenu ? ' is-active' : '' ?><?= $estEpuise ? ' payet-card-soldout' : '' ?>">
                    <div class="payet-menu-row-main">
                        <div class="payet-cart-thumb">
                            <?= $this->Html->image($imagePath, [
                                'alt' => h($plat->nom),
                                'class' => 'payet-cart-img',
                            ]) ?>
                        </div>
                        <div class="payet-menu-row-info">
                            <div class="payet-menu-row-top">
                                <h2 class="payet-card-title"><?= h($plat->nom) ?></h2>
                                <a
                                    class="payet-btn-icon"
                                    href="<?= $this->Url->build(['controller' => 'Plats', 'action' => 'edit', $plat->id]) ?>"
                                    aria-label="Modifier <?= h($plat->nom) ?>"
                                >
                                    <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                </a>
                            </div>
                            <div class="payet-card-price tabular-nums">
                                <?= h(number_format((float)$plat->prix, 2, ',', ' ')) ?> €
                            </div>
                        </div>
                    </div>

                    <div class="payet-menu-row-toggle">
                        <span class="font-label-lg">
                            <?php if ($estEpuise) : ?>
                                Épuisé aujourd'hui
                            <?php elseif ($auMenu) : ?>
                                Au menu aujourd'hui
                            <?php else : ?>
                                Hors carte aujourd'hui
                            <?php endif; ?>
                        </span>
                        <div class="payet-menu-actions">
                            <?php if ($auMenu) : ?>
                                <?= $this->Form->postButton(
                                    $estEpuise ? 'Remettre en stock' : 'Épuisé',
                                    ['controller' => 'CarteDuJour', 'action' => 'epuiser', $plat->id],
                                    ['class' => $estEpuise ? 'payet-toggle-pill is-soldout' : 'payet-toggle-pill is-off'],
                                ) ?>
                            <?php endif; ?>
                            <?= $this->Form->postButton(
                                $auMenu ? 'Retirer du menu' : 'Mettre au menu',
                                ['controller' => 'CarteDuJour', 'action' => 'basculer', $plat->id],
                                ['class' => $auMenu ? 'payet-toggle-pill is-on' : 'payet-toggle-pill is-off'],
                            ) ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
