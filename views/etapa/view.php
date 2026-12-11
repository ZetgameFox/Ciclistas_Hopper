<?php

/** @var yii\web\View $this */
/** @var app\models\Etapa $etapa */

use yii\helpers\Html;

$this->title = 'Etapa ' . $etapa->numetapa;
$this->params['breadcrumbs'][] = [
    'label' => 'Etapas',
    'url' => ['index'],
];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="etapa-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::encode($etapa->salida) ?>
        &rarr;
        <?= Html::encode($etapa->llegada) ?>
        (<?= Html::encode($etapa->kms) ?> km)
    </p>

    <h2>Ganador de la etapa</h2>
    <?php if ($etapa->ciclista !== null): ?>
        <?= Html::a(
            Html::encode($etapa->ciclista->nombre),
            ['/ciclista/view', 'id' => $etapa->ciclista->dorsal],
        ) ?>
    <?php else: ?>
        <p>Sin ganador asignado.</p>
    <?php endif; ?>

    <h2>Puertos</h2>
    <?php if ($etapa->puertos === []): ?>
        <p>No hay puertos registrados en esta etapa.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($etapa->puertos as $puerto): ?>
                <li>
                    <?= Html::encode($puerto->nompuerto) ?> —
                    categoría <?= Html::encode($puerto->categoria) ?>,
                    <?= Html::encode($puerto->altura) ?> m.
                    <?php if ($puerto->ciclista !== null): ?>
                        Ganado por
                        <?= Html::a(
                            Html::encode($puerto->ciclista->nombre),
                            ['/ciclista/view', 'id' => $puerto->ciclista->dorsal],
                        ) ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Maillots al final de la etapa</h2>
    <?php if ($etapa->llevas === []): ?>
        <p>No hay maillots asignados en esta etapa.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($etapa->llevas as $lleva): ?>
                <li>
                    <?= Html::encode($lleva->maillot?->tipo ?? $lleva->código) ?>:
                    <?php if ($lleva->ciclista !== null): ?>
                        <?= Html::a(
                            Html::encode($lleva->ciclista->nombre),
                            ['/ciclista/view', 'id' => $lleva->ciclista->dorsal],
                        ) ?>
                    <?php else: ?>
                        ciclista no disponible
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>