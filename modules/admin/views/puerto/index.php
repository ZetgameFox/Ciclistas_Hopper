<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Puerto;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Puertos';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">Alta, edición y baja de puertos: categoría, altura, pendiente, etapa y quién lo ganó.</p>
    </div>
    <?= Html::a('+ Nuevo puerto', ['create'], ['class' => 'btn btn-dark']) ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
    'summary' => 'Mostrando {begin}-{end} de {totalCount} puertos',
    'emptyText' => '<div class="vacio">Todavía no hay ningún puerto registrado.</div>',
    'columns' => [
        'nompuerto',
        [
            'attribute' => 'categoria',
            'format' => 'raw',
            'value' => fn(Puerto $model) => '<span class="chapa chapa-' . Html::encode($model->categoria) . '">'
                . ($model->categoria === 'E' ? 'ESP' : Html::encode($model->categoria) . '.ª') . '</span>',
        ],
        [
            'attribute' => 'altura',
            'label' => 'Altura (m)',
            'contentOptions' => ['class' => 'text-end'],
            'headerOptions' => ['class' => 'text-end'],
        ],
        [
            'attribute' => 'pendiente',
            'label' => 'Pendiente (%)',
            'contentOptions' => ['class' => 'text-end'],
            'headerOptions' => ['class' => 'text-end'],
        ],
        [
            'attribute' => 'numetapa',
            'value' => fn(Puerto $model) => 'Etapa ' . $model->numetapa,
        ],
        [
            'label' => 'Ganador',
            'format' => 'raw',
            'value' => static fn(Puerto $model): string => $model->ciclista !== null
                ? Html::encode($model->ciclista->nombre)
                : '<span class="text-secondary">sin ganador</span>',
        ],
        [
            'class' => ActionColumn::class,
            'header' => '<span class="visually-hidden">Acciones</span>',
            'template' => '{update} {delete}',
            'urlCreator' => static fn($accion, Puerto $model): array => [$accion, 'id' => $model->nompuerto],
            'buttons' => [
                'update' => fn($url) => Html::a('Editar', $url, ['class' => 'btn btn-sm btn-outline-dark']),
                'delete' => fn($url) => Html::a('Borrar', $url, [
                    'class' => 'btn btn-sm btn-outline-danger',
                    'data' => ['confirm' => '¿Seguro que quieres borrar este puerto?', 'method' => 'post'],
                ]),
            ],
            'contentOptions' => ['class' => 'text-end text-nowrap'],
        ],
    ],
]) ?>
