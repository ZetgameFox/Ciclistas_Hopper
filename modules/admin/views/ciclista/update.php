<?php

/** @var yii\web\View $this */
/** @var app\models\Ciclista $model */
/** @var array $equipos */

use yii\helpers\Html;

$this->title = 'Editar ' . $model->nombre;
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Ciclistas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<h1><?= Html::encode($this->title) ?></h1>
<p class="text-secondary">Dorsal <?= Html::encode($model->dorsal) ?> · <?= Html::encode($model->nomequipo) ?></p>
<?= $this->render('_form', ['model' => $model, 'equipos' => $equipos]) ?>
