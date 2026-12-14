<?php

/** @var yii\web\View $this */
/** @var app\models\Equipo $model */
/** @var array $cascada */
/** @var bool $bloqueado */

use yii\helpers\Html;

$this->title = 'Borrar ' . $model->nomequipo;
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Equipos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$formato = Yii::$app->formatter;
$arrastra = $cascada['ciclistas'] > 0;
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<div class="card border-danger" style="max-width: 720px">
    <div class="card-body">

        <?php if (!$arrastra): ?>

            <p>
                El equipo <strong><?= Html::encode($model->nomequipo) ?></strong>
                no tiene ningún ciclista, así que borrarlo no afecta a nada más
                de la carrera.
            </p>

        <?php else: ?>

            <p>
                El equipo <strong><?= Html::encode($model->nomequipo) ?></strong>
                tiene estos datos relacionados:
            </p>

            <ul>
                <li>
                    <strong><?= $formato->asInteger($cascada['ciclistas']) ?></strong>
                    ciclistas de la plantilla.
                </li>
                <?php if ($cascada['etapas'] > 0): ?>
                <li>
                    <strong><?= $formato->asInteger($cascada['etapas']) ?></strong>
                    etapas ganadas por sus ciclistas.
                </li>
                <?php endif; ?>
                <?php if ($cascada['puertos'] > 0): ?>
                <li>
                    <strong><?= $formato->asInteger($cascada['puertos']) ?></strong>
                    puertos ganados por sus ciclistas.
                </li>
                <?php endif; ?>
                <?php if ($cascada['maillots'] > 0): ?>
                <li>
                    <strong><?= $formato->asInteger($cascada['maillots']) ?></strong>
                    asignaciones de maillot.
                </li>
                <?php endif; ?>
            </ul>

            <?php if ($bloqueado): ?>
                <p class="text-danger mb-0">
                    No se puede borrar este equipo: la cascada eliminaría resultados de la carrera.
                    Puedes <?= Html::a('editar el equipo', ['update', 'id' => $model->nomequipo]) ?>
                    o <?= Html::a('trasladar sus ciclistas', ['/admin/ciclista/index']) ?>
                    a otro equipo para conservarlos.
                </p>
            <?php else: ?>
                <p class="text-danger mb-0">
                    Si confirmas, se borrarán también sus ciclistas. Esta operación no se puede deshacer.
                    Si solo quieres cambiarle el nombre o el director, usa
                    <?= Html::a('editar', ['update', 'id' => $model->nomequipo]) ?>.
                </p>
            <?php endif; ?>

        <?php endif; ?>

    </div>

    <div class="card-footer d-flex gap-2">
        <?php if (!$bloqueado): ?>
            <?= Html::beginForm(['delete', 'id' => $model->nomequipo], 'post') ?>
                <?= Html::submitButton('Sí, borrar el equipo', ['class' => 'btn btn-danger']) ?>
            <?= Html::endForm() ?>
        <?php endif; ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-link']) ?>
    </div>
</div>
