<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Ciclista;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Ciclistas';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">Alta, edición y baja de ciclistas. Un ciclista con resultados asociados no se puede borrar.</p>
    </div>
    <?= Html::a('+ Nuevo ciclista', ['create'], ['class' => 'btn btn-dark']) ?>
</div>

<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
        'summary' => 'Mostrando {begin}-{end} de {totalCount} ciclistas',
        'emptyText' => '<div class="vacio">Todavía no hay ciclistas registrados.</div>',
        'columns' => [
            'dorsal',
            [
                'attribute' => 'nombre',
                'format' => 'raw',
                'value' => static fn(Ciclista $c): string => Html::a(Html::encode($c->nombre), ['/ciclista/view', 'id' => $c->dorsal]),
            ],
            'edad',
            'nomequipo',
            [
                'class' => ActionColumn::class,
                'header' => '<span class="visually-hidden">Acciones</span>',
                'template' => '{update} {delete}',
                'urlCreator' => static fn($accion, Ciclista $c): array => [$accion, 'id' => $c->dorsal],
                'buttons' => [
                    'update' => static fn($url): string => Html::a('Editar', $url, ['class' => 'btn btn-sm btn-outline-dark']),
                    'delete' => static fn($url): string => Html::a('Borrar', $url, [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'data' => ['confirm' => '¿Seguro que quieres borrar este ciclista?', 'method' => 'post'],
                    ]),
                ],
                'contentOptions' => ['class' => 'text-end text-nowrap'],
            ],
        ],
    ]) ?>
</div>
