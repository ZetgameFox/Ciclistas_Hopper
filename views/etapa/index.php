<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Etapas';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="etapa-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            [
                'attribute' => 'numetapa',
                'label' => 'Etapa',
                'value' => static function ($etapa) {
                    return Html::a(
                        Html::encode((string) $etapa->numetapa),
                        ['view', 'id' => $etapa->numetapa],
                    );
                },
                'format' => 'raw',
            ],
            'salida',
            'llegada',
            [
                'attribute' => 'kms',
                'label' => 'Kilómetros',
            ],
            [
                'label' => 'Ganador',
                'value' => static function ($etapa) {
                    return $etapa->ciclista?->nombre ?? 'Sin ganador asignado';
                },
            ],
        ],
    ]) ?>
</div>