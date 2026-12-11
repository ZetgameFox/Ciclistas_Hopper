<?php

/** @var yii\web\View $this */
/** @var app\models\Equipo $model */

use yii\helpers\Html;

$this->title = 'Nuevo equipo';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Equipos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-secondary mb-0">El nombre del equipo es su clave y no se puede repetir.</p>
    </div>
</div>

<?= $this->render('_form', ['model' => $model]) ?>
