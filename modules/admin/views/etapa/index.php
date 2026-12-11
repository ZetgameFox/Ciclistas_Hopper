<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Etapa;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Etapas';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">Alta, edición y baja de etapas. Una etapa con puertos o maillots asignados no se puede borrar.</p>
    </div>
    <?= Html::a('+ Nueva etapa', ['create'], ['class' => 'btn btn-dark']) ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
    'summary' => 'Mostrando {begin}-{end} de {totalCount} etapas',
    'emptyText' => '<div class="vacio">Todavía no hay ninguna etapa registrada.</div>',
    'columns' => [
        [
            'attribute' => 'numetapa',
            'value' => fn(Etapa $model) => 'Etapa ' . $model->numetapa,
        ],
        'salida',
        'llegada',
        [
            'attribute' => 'kms',
            'label' => 'Kilómetros',
            'contentOptions' => ['class' => 'text-end'],
            'headerOptions' => ['class' => 'text-end'],
        ],
        [
            'label' => 'Ganador',
            'format' => 'raw',
            'value' => static fn(Etapa $model): string => $model->ciclista !== null
                ? Html::encode($model->ciclista->nombre)
                : '<span class="text-secondary">sin ganador</span>',
        ],
        [
            'class' => ActionColumn::class,
            'header' => '<span class="visually-hidden">Acciones</span>',
            'template' => '{update} {delete}',
            'urlCreator' => static fn($accion, Etapa $model): array => [$accion, 'id' => $model->numetapa],
            'buttons' => [
                'update' => fn($url) => Html::a('Editar', $url, ['class' => 'btn btn-sm btn-outline-dark']),
                'delete' => fn($url) => Html::a('Borrar', $url, [
                    'class' => 'btn btn-sm btn-outline-danger',
                    'data' => ['confirm' => '¿Seguro que quieres borrar esta etapa?', 'method' => 'post'],
                ]),
            ],
            'contentOptions' => ['class' => 'text-end text-nowrap'],
        ],
    ],
]) ?>
