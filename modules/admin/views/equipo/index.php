<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $ciclistasPorEquipo */

use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Equipos';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">
            Alta, edición y baja de equipos. El nombre es la clave del equipo:
            al cambiarlo, sus ciclistas lo siguen automáticamente.
        </p>
    </div>
    <?= Html::a('+ Nuevo equipo', ['create'], ['class' => 'btn btn-dark']) ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
    'summary' => 'Mostrando {begin}-{end} de {totalCount} equipos',
    'emptyText' => '<div class="vacio">Todavía no hay ningún equipo registrado.</div>',
    'columns' => [
        'nomequipo',
        [
            'attribute' => 'director',
            'format' => 'raw',
            'value' => fn($e) => $e->director
                ? Html::encode($e->director)
                : '<span class="text-secondary">sin director</span>',
        ],
        [
            'label' => 'Ciclistas',
            'contentOptions' => ['class' => 'text-end'],
            'headerOptions' => ['class' => 'text-end'],
            'format' => 'raw',
            'value' => function ($e) use ($ciclistasPorEquipo) {
                $n = (int) ($ciclistasPorEquipo[$e->nomequipo] ?? 0);

                return $n === 0
                    ? '<span class="text-secondary">ninguno</span>'
                    : $n;
            },
        ],
        [
            'class' => ActionColumn::class,
            'header' => '<span class="visually-hidden">Acciones</span>',
            'template' => '{update} {delete}',
            'urlCreator' => function ($accion, $e) {
                // El borrado pasa primero por la pantalla de confirmación.
                $ruta = $accion === 'delete' ? 'confirmar-borrado' : $accion;

                return [$ruta, 'id' => $e->nomequipo];
            },
            'buttons' => [
                'update' => fn($url) => Html::a('Editar', $url, ['class' => 'btn btn-sm btn-outline-dark']),
                'delete' => fn($url) => Html::a('Borrar', $url, ['class' => 'btn btn-sm btn-outline-danger']),
            ],
            'contentOptions' => ['class' => 'text-end text-nowrap'],
        ],
    ],
]) ?>
