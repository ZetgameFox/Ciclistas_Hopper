<?php

/** @var yii\web\View $this */
/** @var app\models\Lleva $model */
/** @var array $listas */

use yii\helpers\Html;

$this->title = 'Asignar maillot';
$this->params['breadcrumbs'][] = ['label' => 'Gestión', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Maillots por etapa', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1><?= Html::encode($this->title) ?></h1></div>
</div>
<?= $this->render('_form', ['model' => $model, 'listas' => $listas]) ?>
