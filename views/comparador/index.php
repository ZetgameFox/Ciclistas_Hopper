<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ComparadorForm $model */
/** @var array $equipos */
/** @var array $datos */
/** @var bool $buscado */

$this->title = 'Comparador de equipos';
$this->params['breadcrumbs'][] = $this->title;

// Tabla de presentacion: etiqueta, formato y si un numero mas alto es mejor.
// Son decisiones de como se pinta, no de que se consulta, por eso viven aqui.
$metricas = [
    'n_ciclistas'  => ['Ciclistas',         'entero',  false],
    'edad_media'   => ['Edad media',        'decimal', false],
    'victorias'    => ['Etapas ganadas',    'entero',  true],
    'puertos'      => ['Puertos coronados', 'entero',  true],
    'maillots'     => ['Maillots llevados', 'entero',  true],
    'premio_total' => ['Premio acumulado',  'entero',  true],
];
?>

<div class="comparador">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        Elige dos equipos distintos y compara sus cifras en la carrera.
        Tambien puedes ver el
        <?= Html::a('reparto completo de maillots y premios', ['/maillot/index']) ?>.
    </p>

    <div class="card mb-4">
        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>
            <div class="row">
                <div class="col-md-5">
                    <?= $form->field($model, 'equipoA')
                             ->dropDownList($equipos, ['prompt' => 'Elige un equipo']) ?>
                </div>
                <div class="col-md-5">
                    <?= $form->field($model, 'equipoB')
                             ->dropDownList($equipos, ['prompt' => 'Elige un equipo']) ?>
                </div>
                <div class="col-md-2 d-grid align-self-start mt-md-4 pt-md-2">
                    <?= Html::submitButton('Comparar', ['class' => 'btn btn-dark']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <?php if ($buscado && empty($datos)): ?>
        <div class="vacio">
            No hay datos para los equipos seleccionados.
        </div>
    <?php endif; ?>

    <?php if (!empty($datos)):
        $a = $datos[$model->equipoA];
        $b = $datos[$model->equipoB];
    ?>
    <div class="row">
        <?php foreach ([[$a, $b], [$b, $a]] as [$equipo, $rival]): ?>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="h5 mb-0"><?= Html::encode($equipo['nomequipo']) ?></h2>
                    <small class="text-secondary">
                        Director: <?= Html::encode($equipo['director'] ?? 'sin director') ?>
                    </small>
                </div>

                <div class="card-body text-center">
                    <div class="indicador-valor">
                        <?= Yii::$app->formatter->asInteger($equipo['premio_total']) ?>
                    </div>
                    <div class="text-secondary">premio acumulado</div>
                </div>

                <table class="table table-striped table-hover mb-0">
                    <caption class="visually-hidden">
                        Cifras del equipo <?= Html::encode($equipo['nomequipo']) ?>
                    </caption>
                    <tbody>
                    <?php foreach ($metricas as $campo => $metrica): ?>
                        <?php [$etiqueta, $formato, $masEsMejor] = $metrica; ?>
                        <tr>
                            <th scope="row"><?= Html::encode($etiqueta) ?></th>
                            <td class="text-end">
                                <?php if ($equipo[$campo] === null): ?>
                                    <span class="text-secondary">sin ciclistas</span>
                                <?php else: ?>
                                    <?php
                                    $texto = $formato === 'decimal'
                                        ? Yii::$app->formatter->asDecimal($equipo[$campo], 2)
                                        : Yii::$app->formatter->asInteger($equipo[$campo]);

                                    $gana = $masEsMejor
                                         && $rival[$campo] !== null
                                         && $equipo[$campo] > $rival[$campo];
                                    ?>
                                    <?php if ($gana): ?>
                                        <strong><?= $texto ?></strong>
                                    <?php else: ?>
                                        <?= $texto ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>
