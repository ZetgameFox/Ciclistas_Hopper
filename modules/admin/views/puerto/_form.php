<?php

/** @var yii\widgets\ActiveForm $form */
/** @var app\models\Puerto $model */
/** @var array $listas */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="puerto-form">
    <?php $form = ActiveForm::begin() ?>

    <?= $form->errorSummary($model) ?>

    <?= $form->field($model, 'nompuerto')->textInput([
        'maxlength' => true,
        'readonly' => !$model->isNewRecord,
    ]) ?>

    <?= $form->field($model, 'categoria')->dropDownList([
        'E' => 'Especial',
        '1' => '1.ª',
        '2' => '2.ª',
        '3' => '3.ª',
    ], ['prompt' => 'Selecciona categoría']) ?>

    <?= $form->field($model, 'altura')->input('number', ['min' => 1]) ?>

    <?= $form->field($model, 'pendiente')->input('number', [
        'min' => 0,
        'step' => 'any',
    ]) ?>

    <?= $form->field($model, 'numetapa')->dropDownList(
        $listas['etapas'],
        ['prompt' => 'Selecciona etapa'],
    ) ?>

    <?= $form->field($model, 'dorsal')->dropDownList(
        $listas['ciclistas'],
        ['prompt' => 'Sin ganador asignado'],
    ) ?>

    <div class="form-group">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Crear' : 'Guardar',
            ['class' => 'btn btn-success'],
        ) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end() ?>
</div>