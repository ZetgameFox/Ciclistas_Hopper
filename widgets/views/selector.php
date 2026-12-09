<?php

/** @var yii\web\View $this */
/** @var array $equipos  nomequipo => nomequipo */
/** @var string|null $seleccionado */

use yii\helpers\Html;
?>
<?= Html::beginForm(['/site/seleccionar'], 'post', ['class' => 'selector-equipo d-flex gap-2 align-items-center my-2 my-lg-0']) ?>
    <label for="selector-equipo" class="visually-hidden">Tu equipo</label>
    <?= Html::dropDownList('equipo', $seleccionado, $equipos, [
        'id' => 'selector-equipo',
        'class' => 'form-select form-select-sm',
        'prompt' => 'Elige tu equipo',
        'required' => true,
    ]) ?>
    <?= Html::submitButton('Ver', ['class' => 'btn btn-warning btn-sm']) ?>
<?= Html::endForm() ?>
