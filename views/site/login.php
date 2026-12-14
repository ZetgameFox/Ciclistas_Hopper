<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Acceder';
$this->params['sinContenedor'] = true;   // pantalla partida a todo el ancho
?>
<div class="acceso">
    <section class="acceso-marca" aria-label="spokr">
        <?= Html::a('← Volver al panel', ['/site/index']) ?>
        <svg class="monte" viewBox="0 0 620 260" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 260 L70 170 L120 200 L210 60 L280 150 L350 90 L420 180 L500 40 L560 120 L620 80 L620 260 Z" fill="#0A0A0A"/>
        </svg>
        <div class="position-relative">
            <?= $this->render('//layouts/_logo', ['color' => '#0A0A0A', 'clase' => 'logo-acceso', 'alt' => Yii::$app->params['appNombre']]) ?>
            <p>Directores: vuestro equipo nada más entrar. Administradores: la zona de gestión.</p>
        </div>
    </section>

    <section class="acceso-formulario" data-aparece>
        <?php $form = ActiveForm::begin(['id' => 'formulario-login']); ?>
            <div class="etiqueta">Acceso</div>
            <h1 class="mt-2 mb-4">Inicia sesión</h1>

            <?= $form->field($model, 'usuario')->textInput(['autofocus' => true, 'autocomplete' => 'username']) ?>
            <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'current-password']) ?>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Entrar', ['class' => 'btn btn-dark btn-lg']) ?>
            </div>
            <ul class="tipos-acceso">
                <li><b>Director de equipo:</b> tu nombre tal como sale en el equipo (por ejemplo, «Miguel Echevarria»). Entras con tu equipo ya elegido.</li>
                <li><b>Administrador:</b> tu usuario del grupo. Es el único que puede añadir, editar y borrar datos.</li>
            </ul>
            <p class="text-secondary small mb-0">Para consultar no hace falta entrar.</p>
        <?php ActiveForm::end(); ?>
    </section>
</div>
