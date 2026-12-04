<?php

/** @var yii\web\View $this */
/** @var app\modules\admin\models\LlevaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $listas */

use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Maillots por etapa';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">Quién lleva cada maillot al terminar cada etapa. Usa los filtros de la tabla para buscar.</p>
    </div>
    <?= Html::a('+ Asignar maillot', ['create'], ['class' => 'btn btn-dark']) ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
    'summary' => 'Mostrando {begin}-{end} de {totalCount} asignaciones',
    'emptyText' => '<div class="vacio">No hay asignaciones con esos filtros. Prueba a quitar algún filtro.</div>',
    'columns' => [
        [
            'attribute' => 'numetapa',
            'filter' => $listas['etapas'],
            'filterInputOptions' => ['class' => 'form-select', 'prompt' => 'Todas'],
            'value' => fn($l) => 'Etapa ' . $l->numetapa,
        ],
        [
            'attribute' => 'código',
            'filter' => $listas['maillots'],
            'filterInputOptions' => ['class' => 'form-select', 'prompt' => 'Todos'],
            'value' => fn($l) => $l->maillot->tipo,
        ],
        [
            'attribute' => 'dorsal',
            'format' => 'raw',
            'filter' => $listas['ciclistas'],
            'filterInputOptions' => ['class' => 'form-select', 'prompt' => 'Todos'],
            'value' => fn($l) => $l->dorsal . ' · ' . Html::encode($l->ciclista->nombre),
        ],
        [
            'class' => ActionColumn::class,
            'header' => '<span class="visually-hidden">Acciones</span>',
            'template' => '{update} {delete}',
            'urlCreator' => fn($accion, $l) => [$accion, 'numetapa' => $l->numetapa, 'codigo' => $l->código],
            'buttons' => [
                'update' => fn($url) => Html::a('Editar', $url, ['class' => 'btn btn-sm btn-outline-dark']),
                'delete' => fn($url) => Html::a('Borrar', $url, [
                    'class' => 'btn btn-sm btn-outline-danger',
                    'data' => ['confirm' => '¿Seguro que quieres borrar esta asignación?', 'method' => 'post'],
                ]),
            ],
            'contentOptions' => ['class' => 'text-end text-nowrap'],
        ],
    ],
]) ?>
