<?php

/** @var yii\widgets\ActiveForm $form */
/** @var app\models\Etapa $model */
/** @var array $ciclistas */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="card etapa-form" style="max-width: 640px"><div class="card-body">
    <?php $form = ActiveForm::begin() ?>

    <?= $form->errorSummary($model) ?>

    <?= $form->field($model, 'numetapa')->input('number', [
        'min' => 1,
        'readonly' => !$model->isNewRecord,
    ]) ?>

    <?= $form->field($model, 'salida')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'llegada')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'kms')->input('number', ['min' => 1]) ?>

    <?= $form->field($model, 'dorsal')->dropDownList($ciclistas, [
        'prompt' => 'Sin ganador asignado',
    ]) ?>

    <div class="d-flex gap-2 mt-3">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-dark px-4']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-link']) ?>
    </div>

    <?php ActiveForm::end() ?>
</div></div>
