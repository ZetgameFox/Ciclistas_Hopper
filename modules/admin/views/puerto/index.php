<?php

/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Puerto;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Gestionar puertos';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-puerto-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Crear puerto', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'nompuerto',
            'categoria',
            [
                'attribute' => 'altura',
                'label' => 'Altura (m)',
            ],
            [
                'attribute' => 'pendiente',
                'label' => 'Pendiente (%)',
            ],
            'numetapa',
            [
                'label' => 'Ganador',
                'value' => static fn (Puerto $model): string =>
                    $model->ciclista?->nombre ?? 'Sin ganador asignado',
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{update} {delete}',
                'urlCreator' => static function ($action, Puerto $model): array {
                    return [$action, 'id' => $model->nompuerto];
                },
            ],
        ],
    ]) ?>
</div>