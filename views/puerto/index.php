<?php

/** @var yii\web\View $this */
/** @var app\models\FiltroPuertoForm $filtros */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Puertos';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="puerto-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(['method' => 'get']) ?>

    <?= $form->field($filtros, 'categoria')->dropDownList(
        ['E' => 'Especial', '1' => '1.ª', '2' => '2.ª', '3' => '3.ª'],
        ['prompt' => 'Todas las categorías'],
    ) ?>

    <?= $form->field($filtros, 'alturaMin')->input('number', ['min' => 1]) ?>
    <?= $form->field($filtros, 'alturaMax')->input('number', ['min' => 1]) ?>

    <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Limpiar', ['index'], ['class' => 'btn btn-secondary']) ?>

    <?php ActiveForm::end() ?>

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
                'format' => 'raw',
                'value' => static function ($puerto) {
                    if ($puerto->ciclista === null) {
                        return 'Sin ganador asignado';
                    }

                    return Html::a(
                        Html::encode($puerto->ciclista->nombre),
                        ['/ciclista/view', 'id' => $puerto->ciclista->dorsal],
                    );
                },
            ],
        ],
    ]) ?>
</div>