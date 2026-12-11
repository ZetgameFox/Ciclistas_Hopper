<?php

/** @var yii\widgets\ActiveForm $form */
/** @var app\models\Etapa $model */
/** @var array $ciclistas */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="etapa-form">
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

    <div class="form-group">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Crear' : 'Guardar',
            ['class' => 'btn btn-success'],
        ) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end() ?>
</div>