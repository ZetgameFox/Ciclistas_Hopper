<?php

/** @var app\models\Etapa $model */
/** @var array $ciclistas */

use yii\helpers\Html;

$this->title = 'Editar etapa ' . $model->numetapa;
$this->params['breadcrumbs'][] = ['label' => 'Gestionar etapas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-etapa-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'ciclistas' => $ciclistas,
    ]) ?>
</div>