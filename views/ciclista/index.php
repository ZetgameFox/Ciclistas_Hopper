<?php

/** @var yii\web\View $this */
/** @var app\models\FiltroCiclistaForm $filtros */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $equipos */

use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Buscador de ciclistas';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="ciclista-index">
    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'La plantilla',
        'titulo' => $this->title,
        'entradilla' => 'Busca por nombre, equipo, edad o resultados y abre la ficha de cada corredor.',
        'acciones' => Html::a('Simular un fichaje →', ['/ciclista/fichaje'], ['class' => 'btn btn-outline-secondary btn-sm']),
    ]) ?>

    <div class="caja-filtros">
        <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['index']]) ?>
        <div class="row g-3 align-items-end">
            <div class="col-md-4 col-lg-3">
                <?= $form->field($filtros, 'nombre')->textInput(['maxlength' => true, 'placeholder' => 'Nombre del ciclista']) ?>
            </div>
            <div class="col-md-4 col-lg-3">
                <?= $form->field($filtros, 'equipo')->dropDownList($equipos, ['prompt' => 'Todos los equipos']) ?>
            </div>
            <div class="col-6 col-md-2 col-lg-2">
                <?= $form->field($filtros, 'edadMin')->input('number', ['min' => 16, 'max' => 60]) ?>
            </div>
            <div class="col-6 col-md-2 col-lg-2">
                <?= $form->field($filtros, 'edadMax')->input('number', ['min' => 16, 'max' => 60]) ?>
            </div>
            <div class="col-lg-2 filtro-casilla">
                <span class="form-label d-block">Resultados</span>
                <?= $form->field($filtros, 'soloGanadores', ['options' => ['class' => 'mb-0']])->checkbox([
                    'value' => '1',
                    'uncheck' => '0',
                    'title' => 'Solo ciclistas con victorias de etapa o de puerto',
                ])->label('Solo ganadores') ?>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Limpiar', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>
        <?php ActiveForm::end() ?>
    </div>

    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
            'summary' => 'Mostrando {begin}-{end} de {totalCount} ciclistas',
            'emptyText' => '<div class="vacio">No hay ciclistas con esos filtros.</div>',
            'columns' => [
                ['attribute' => 'dorsal', 'contentOptions' => ['class' => 'text-nowrap']],
                [
                    'attribute' => 'nombre',
                    'format' => 'raw',
                    'value' => static fn($c) => Html::a(Html::encode($c->nombre), ['view', 'id' => $c->dorsal]),
                ],
                ['attribute' => 'edad', 'value' => static fn($c) => $c->edad ?? '—'],
                ['attribute' => 'nomequipo'],
            ],
        ]) ?>
    </div>
</div>
