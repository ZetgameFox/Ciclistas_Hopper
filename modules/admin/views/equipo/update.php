<?php

/** @var yii\web\View $this */
/** @var app\models\Equipo $model */

use yii\helpers\Html;

$this->title = 'Editar ' . $model->nomequipo;
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Equipos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', ['model' => $model]) ?>
