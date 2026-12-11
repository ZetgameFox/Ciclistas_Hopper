<?php

/** @var yii\widgets\ActiveForm $form */
/** @var app\models\Puerto $model */
/** @var array $listas */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="card puerto-form" style="max-width: 640px"><div class="card-body">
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

    <div class="d-flex gap-2 mt-3">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-dark px-4']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-link']) ?>
    </div>

    <?php ActiveForm::end() ?>
</div></div>
