<?php

/** @var yii\web\View $this */
/** @var app\models\Lleva $model */
/** @var array $listas */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
?>
<div class="card" style="max-width: 640px"><div class="card-body">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'numetapa')->dropDownList($listas['etapas'], ['prompt' => 'Elige la etapa']) ?>
    <?= $form->field($model, 'código')->dropDownList($listas['maillots'], ['prompt' => 'Elige el maillot']) ?>
    <?= $form->field($model, 'dorsal')->dropDownList($listas['ciclistas'], ['prompt' => 'Elige el ciclista']) ?>

    <div class="d-flex gap-2 mt-3">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-dark px-4']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-link']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div></div>
