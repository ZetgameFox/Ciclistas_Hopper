<?php

/** @var yii\web\View $this */
/** @var app\models\Equipo $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
?>
<div class="card" style="max-width: 640px"><div class="card-body">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nomequipo')->textInput(['maxlength' => true])
             ->hint('Identifica al equipo en toda la aplicación. No puede repetirse.') ?>
    <?= $form->field($model, 'director')->textInput(['maxlength' => true])
             ->hint('Opcional.') ?>

    <div class="d-flex gap-2 mt-3">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-dark px-4']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-link']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div></div>
