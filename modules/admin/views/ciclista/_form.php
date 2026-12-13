<?php

/** @var yii\web\View $this */
/** @var app\models\Ciclista $model */
/** @var array $equipos */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

?>

<div class="card" style="max-width: 640px"><div class="card-body">
    <?php $form = ActiveForm::begin() ?>
    <?= $form->errorSummary($model) ?>
    <?= $form->field($model, 'dorsal')->input('number', [
        'min' => 1,
        'readonly' => !$model->isNewRecord,
    ])->hint('El dorsal identifica al ciclista y no se puede repetir.') ?>
    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'edad')->input('number', ['min' => 16, 'max' => 60]) ?>
    <?= $form->field($model, 'nomequipo')->dropDownList($equipos, ['prompt' => 'Selecciona un equipo']) ?>
    <div class="d-flex gap-2 mt-3">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-dark px-4']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-link']) ?>
    </div>
    <?php ActiveForm::end() ?>
</div></div>
