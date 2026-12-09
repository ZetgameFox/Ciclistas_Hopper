<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\SelectorEquipo;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);

$appNombre = Yii::$app->params['appNombre'];

// Menú de consulta (para todos). Nav marca solo el enlace de la página actual.
$menu = [
    ['label' => 'Inicio', 'url' => ['/site/index']],
    ['label' => 'Mi equipo', 'url' => ['/equipo/panel']],
    ['label' => 'Rivales', 'items' => [
        ['label' => 'Ranking de equipos', 'url' => ['/equipo/ranking']],
        ['label' => 'Comparador', 'url' => ['/comparador/index']],
        ['label' => 'Maillots', 'url' => ['/maillot/index']],
    ]],
    ['label' => 'Ciclistas', 'items' => [
        ['label' => 'Buscador de ciclistas', 'url' => ['/ciclista/index']],
        ['label' => 'Simulador de fichajes', 'url' => ['/ciclista/fichaje']],
    ]],
    ['label' => 'La carrera', 'items' => [
        ['label' => 'Etapas', 'url' => ['/etapa/index']],
        ['label' => 'Puertos', 'url' => ['/puerto/index']],
    ]],
];

// Menú de gestión: solo si el administrador ha iniciado sesión
if (!Yii::$app->user->isGuest) {
    $menu[] = ['label' => 'Gestión', 'items' => [
        ['label' => 'Portada de gestión', 'url' => ['/admin/default/index']],
        '<hr class="dropdown-divider">',
        ['label' => 'Ciclistas', 'url' => ['/admin/ciclista/index']],
        ['label' => 'Equipos', 'url' => ['/admin/equipo/index']],
        ['label' => 'Etapas', 'url' => ['/admin/etapa/index']],
        ['label' => 'Puertos', 'url' => ['/admin/puerto/index']],
        ['label' => 'Maillots por etapa', 'url' => ['/admin/lleva/index']],
    ]];
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light" class="h-100">
<head>
    <title><?= Html::encode($this->title ? $this->title . ' · ' . $appNombre : $appNombre) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<a class="visually-hidden-focusable" href="#contenido">Saltar al contenido</a>

<header>
    <?php
    NavBar::begin([
        'brandLabel' => Html::encode($appNombre),  // aquí irá el logo
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar navbar-expand-lg navbar-dark bg-dark'],
        'collapseOptions' => ['aria-label' => 'Menú principal'],
    ]);

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto'],
        'items' => $menu,
    ]);

    echo SelectorEquipo::widget();

    // Acceso o salida del administrador
    if (Yii::$app->user->isGuest) {
        echo Html::a('Acceso admin', ['/site/login'], ['class' => 'btn btn-outline-light btn-sm ms-lg-3 my-2 my-lg-0']);
    } else {
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'ms-lg-3 my-2 my-lg-0'])
            . Html::submitButton('Salir (' . Html::encode(Yii::$app->user->identity->usuario) . ')', ['class' => 'btn btn-outline-light btn-sm'])
            . Html::endForm();
    }

    NavBar::end();
    ?>
</header>

<main id="contenido" class="flex-shrink-0 py-4" tabindex="-1">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
                'homeLink' => ['label' => 'Inicio', 'url' => Yii::$app->homeUrl],
            ]) ?>
        <?php endif ?>

        <?php foreach (Yii::$app->session->getAllFlashes() as $tipo => $mensajes): ?>
            <?php foreach ((array) $mensajes as $mensaje): ?>
                <div class="alert alert-<?= $tipo === 'error' ? 'danger' : Html::encode($tipo) ?> alert-dismissible fade show" role="alert">
                    <?= Html::encode($mensaje) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar el aviso"></button>
                </div>
            <?php endforeach ?>
        <?php endforeach ?>

        <?= $content ?>
    </div>
</main>

<footer class="mt-auto py-3 bg-white border-top">
    <div class="container d-flex justify-content-between flex-wrap gap-2 small text-secondary">
        <span><?= Html::encode($appNombre) ?> · Equipo Hopper · 2º DAM Ceinmark</span>
        <span>Datos: base de datos «ciclistas»</span>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
