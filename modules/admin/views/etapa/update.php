<?php

/** @var yii\web\View $this */
/** @var app\models\Etapa $model */
/** @var array $ciclistas */

use yii\helpers\Html;

$this->title = 'Editar etapa ' . $model->numetapa;
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Etapas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0"><?= Html::encode($model->salida) ?> → <?= Html::encode($model->llegada) ?></p>
    </div>
</div>

<?= $this->render('_form', [
    'model' => $model,
    'ciclistas' => $ciclistas,
]) ?>
