<?php

/** @var yii\web\View $this */
/** @var app\models\FichajeForm $form */
/** @var array|null $resultado */
/** @var array $ciclistas */
/** @var array $equipos */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Simulador de fichajes';
$this->params['breadcrumbs'][] = ['label' => 'Ciclistas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$formato = Yii::$app->formatter;
$metricas = [
    'ciclistas' => 'Ciclistas',
    'edad_media' => 'Edad media',
    'victorias' => 'Victorias de etapa',
    'puertos' => 'Puertos',
    'maillots' => 'Maillots llevados',
];
?>

<div class="ciclista-fichaje">
    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Planifica',
        'titulo' => $this->title,
        'entradilla' => 'Elige un ciclista y un destino para comparar las cifras de ambos equipos. La simulación no guarda cambios.',
    ]) ?>

    <div class="card mb-4" style="max-width: 720px"><div class="card-body">
        <?php $activeForm = ActiveForm::begin() ?>
        <?= $activeForm->errorSummary($form) ?>
        <?= $activeForm->field($form, 'dorsal')->dropDownList($ciclistas, ['prompt' => 'Elige un ciclista']) ?>
        <?= $activeForm->field($form, 'equipoDestino')->dropDownList($equipos, ['prompt' => 'Elige el equipo de destino']) ?>
        <?= Html::submitButton('Calcular fichaje', ['class' => 'btn btn-primary']) ?>
        <?php ActiveForm::end() ?>
    </div></div>

    <?php if ($resultado !== null): ?>
        <div class="alert alert-info" role="status">
            <span>
                <?= Html::encode($resultado['ciclista']) ?> pasaría de
                <b><?= Html::encode($resultado['origen']) ?></b> a
                <b><?= Html::encode($resultado['destino']) ?></b>. Los datos reales siguen igual.
            </span>
        </div>

        <div class="row g-3">
            <?php foreach ([$resultado['origen'], $resultado['destino']] as $nombre): ?>
                <section class="col-lg-6" aria-label="Simulación para <?= Html::encode($nombre) ?>">
                    <div class="panel-caja">
                        <div class="d-flex justify-content-between align-items-baseline gap-2 mb-3">
                            <h2 class="mb-0"><?= Html::encode($nombre) ?></h2>
                            <span class="chapa <?= $nombre === $resultado['destino'] ? 'chapa-acento' : '' ?>"><?= $nombre === $resultado['destino'] ? 'FICHA' : 'PIERDE' ?></span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead><tr><th scope="col">Dato</th><th scope="col" class="text-end d-none d-sm-table-cell">Antes</th><th scope="col" class="text-end">Después</th><th scope="col" class="text-end">Cambio</th></tr></thead>
                                <tbody>
                                    <?php foreach ($metricas as $clave => $etiqueta): ?>
                                        <?php
                                        $antes = $resultado['antes'][$nombre][$clave];
                                        $despues = $resultado['despues'][$nombre][$clave];
                                        $mostrar = static fn($n): string => $n === null ? '—' : ($clave === 'edad_media' ? $formato->asDecimal($n, 1) : $formato->asInteger($n));
                                        ?>
                                        <?php
                                        // Cambio: sube (lima), baja (rojo) o igual. La edad no es ni buena ni mala: gris.
                                        $diferencia = ($antes === null || $despues === null) ? 0 : round($despues - $antes, 1);
                                        $tipo = $diferencia == 0 ? 'igual' : ($clave === 'edad_media' ? 'neutro' : ($diferencia > 0 ? 'sube' : 'baja'));
                                        $textoCambio = $diferencia == 0 ? '=' : (($diferencia > 0 ? '▲ +' : '▼ ') . ($clave === 'edad_media' ? $formato->asDecimal($diferencia, 1) : $formato->asInteger($diferencia)));
                                        ?>
                                        <tr>
                                            <th scope="row"><?= Html::encode($etiqueta) ?></th>
                                            <td class="text-end text-secondary d-none d-sm-table-cell"><?= $mostrar($antes) ?></td>
                                            <td class="text-end fw-semibold"><?= $mostrar($despues) ?></td>
                                            <td class="text-end"><span class="cambio cambio-<?= $tipo ?>"><?= Html::encode($textoCambio) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
