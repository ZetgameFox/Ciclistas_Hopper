<?php

/** @var app\models\Puerto $model */
/** @var array $listas */

use yii\helpers\Html;

$this->title = 'Editar puerto: ' . $model->nompuerto;
$this->params['breadcrumbs'][] = ['label' => 'Gestionar puertos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-puerto-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'listas' => $listas,
    ]) ?>
</div>