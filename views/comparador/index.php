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
    'premio_total' => ['Premio acumulado',  'millones', true],
];
?>

<div class="comparador">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Cara a cara',
        'titulo' => $this->title,
        'entradilla' => 'Elige dos equipos distintos y compara sus cifras en la carrera.',
        'acciones' => Html::a('Reparto de maillots y premios →', ['/maillot/index'], ['class' => 'btn btn-outline-secondary btn-sm']),
    ]) ?>

    <div class="caja-filtros">
        <?php $form = ActiveForm::begin(); ?>
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <?= $form->field($model, 'equipoA', ['options' => ['class' => 'mb-0 campo-a']])
                         ->dropDownList($equipos, ['prompt' => 'Elige un equipo']) ?>
            </div>
            <div class="col-md-5">
                <?= $form->field($model, 'equipoB', ['options' => ['class' => 'mb-0 campo-b']])
                         ->dropDownList($equipos, ['prompt' => 'Elige un equipo']) ?>
            </div>
            <div class="col-md-2 d-grid">
                <?= Html::submitButton('Comparar', ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

    <?php if ($buscado && empty($datos)): ?>
        <div class="vacio">
            No hay datos para los equipos seleccionados.
        </div>
    <?php endif; ?>

    <?php if (!empty($datos)):
        $a = $datos[$model->equipoA];
        $b = $datos[$model->equipoB];
        $puntosA = 0;
        $puntosB = 0;
    ?>
    <section aria-label="Comparación de <?= Html::encode($a['nomequipo']) ?> y <?= Html::encode($b['nomequipo']) ?>">

        <div class="duelo-cabecera" data-aparece>
            <div class="lado a">
                <b><?= Html::encode($a['nomequipo']) ?></b>
                <span>Director: <?= Html::encode($a['director'] ?? 'sin director') ?></span>
            </div>
            <div class="vs">VS</div>
            <div class="lado b">
                <b><?= Html::encode($b['nomequipo']) ?></b>
                <span>Director: <?= Html::encode($b['director'] ?? 'sin director') ?></span>
            </div>
        </div>

        <div class="duelo" data-aparece>
            <?php foreach ($metricas as $campo => $metrica): ?>
                <?php
                [$etiqueta, $formato, $masEsMejor] = $metrica;
                $va = $a[$campo];
                $vb = $b[$campo];
                $max = max((float) $va, (float) $vb);
                $texto = function ($valor) use ($formato) {
                    if ($valor === null) {
                        return '—';
                    }
                    if ($formato === 'millones') {
                        return Yii::$app->formatter->asDecimal($valor / 1000000, 0) . ' M';
                    }
                    return $formato === 'decimal'
                        ? Yii::$app->formatter->asDecimal($valor, 1)
                        : Yii::$app->formatter->asInteger($valor);
                };
                $ganaA = $masEsMejor && $va !== null && $vb !== null && $va > $vb;
                $ganaB = $masEsMejor && $va !== null && $vb !== null && $vb > $va;
                $puntosA += $ganaA ? 1 : 0;
                $puntosB += $ganaB ? 1 : 0;
                ?>
                <div class="duelo-fila<?= $masEsMejor ? '' : ' neutra' ?>">
                    <span class="valor a<?= $ganaA ? ' gana-a' : '' ?>"><?= $texto($va) ?></span>
                    <span class="pista a" aria-hidden="true"><span style="--valor: <?= $max > 0 ? round($va / $max * 100, 1) : 0 ?>%"></span></span>
                    <span class="que"><?= Html::encode($etiqueta) ?></span>
                    <span class="pista b" aria-hidden="true"><span style="--valor: <?= $max > 0 ? round($vb / $max * 100, 1) : 0 ?>%"></span></span>
                    <span class="valor b<?= $ganaB ? ' gana-b' : '' ?>"><?= $texto($vb) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="veredicto" data-aparece>
            <div class="marcador"><span class="a"><?= $puntosA ?></span> – <span class="b"><?= $puntosB ?></span></div>
            <p>
                <?php if ($puntosA === $puntosB): ?>
                    <b>Empate.</b> Los dos equipos ganan en el mismo número de apartados.
                <?php else: ?>
                    <b><?= Html::encode($puntosA > $puntosB ? $a['nomequipo'] : $b['nomequipo']) ?></b> gana en más apartados
                <?php endif; ?>
                (cuentan etapas, puertos, maillots y premio; plantilla y edad no suman a nadie).
            </p>
        </div>
    </section>
    <?php endif; ?>

</div>
