<?php

/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Etapa;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Gestionar etapas';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-etapa-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Crear etapa', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'numetapa',
            'salida',
            'llegada',
            'kms',
            [
                'label' => 'Ganador',
                'value' => static fn (Etapa $model): string =>
                    $model->ciclista?->nombre ?? 'Sin ganador asignado',
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{update} {delete}',
                'urlCreator' => static function ($action, Etapa $model): array {
                    return [$action, 'id' => $model->numetapa];
                },
            ],
        ],
    ]) ?>
</div>