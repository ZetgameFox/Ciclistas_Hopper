<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Acceso de administrador';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h3"><?= Html::encode($this->title) ?></h1>
                <p class="text-secondary">Solo el administrador puede añadir, editar y borrar datos. Para consultar no hace falta entrar.</p>

                <?php $form = ActiveForm::begin(['id' => 'formulario-login']); ?>
                    <?= $form->field($model, 'usuario')->textInput(['autofocus' => true, 'autocomplete' => 'username']) ?>
                    <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'current-password']) ?>
                    <div class="d-flex gap-2 align-items-center mt-3">
                        <?= Html::submitButton('Entrar', ['class' => 'btn btn-dark px-4']) ?>
                        <?= Html::a('Volver al inicio', ['/site/index'], ['class' => 'btn btn-link']) ?>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
