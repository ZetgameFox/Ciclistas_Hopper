<?php

/** @var array $items  [['etiqueta','valor','porcentaje','texto','url','detalle'], ...] */
/** @var string $unidad */
/** @var string $vacio */
/** @var string $color */

use yii\helpers\Html;
?>
<?php if ($items === []): ?>
    <p class="vacio"><?= Html::encode($vacio) ?></p>
<?php else: ?>
    <ol class="barras barras-<?= Html::encode($color) ?>" data-barras>
        <?php foreach ($items as $i => $item): ?>
            <li style="--valor: <?= $item['porcentaje'] ?>%; --retardo: <?= $i * 40 ?>ms">
                <span class="barras-nombre">
                    <?= $item['url'] ? Html::a(Html::encode($item['etiqueta']), $item['url']) : Html::encode($item['etiqueta']) ?>
                    <?php if ($item['detalle'] !== null): ?><small><?= Html::encode($item['detalle']) ?></small><?php endif ?>
                </span>
                <span class="barras-pista" aria-hidden="true"><span class="barras-relleno"></span></span>
                <span class="barras-valor"><?= Html::encode($item['texto'] . $unidad) ?></span>
            </li>
        <?php endforeach ?>
    </ol>
<?php endif ?>
