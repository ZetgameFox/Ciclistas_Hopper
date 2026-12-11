<?php

/** @var yii\web\View $this */
/** @var app\models\Puerto $model */
/** @var array $listas */

use yii\helpers\Html;

$this->title = 'Editar ' . $model->nompuerto;
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Puertos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">Categoría <?= Html::encode($model->categoria) ?> · etapa <?= Html::encode($model->numetapa) ?></p>
    </div>
</div>

<?= $this->render('_form', [
    'model' => $model,
    'listas' => $listas,
]) ?>
