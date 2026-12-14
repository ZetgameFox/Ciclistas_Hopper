<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;
use yii\web\View;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'theme-color', 'content' => '#0A0A0A']);
// Favicon: el icono de la rueda (SVG) y un .ico para navegadores antiguos
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/svg+xml', 'href' => Url::to('@web/favicon.svg')]);
$this->registerLinkTag(['rel' => 'alternate icon', 'href' => Url::to('@web/favicon.ico')]);
// Marca <html> con la clase "js" antes de pintar: así las animaciones de entrada solo
// esconden cosas si hay JavaScript (sin JS todo se ve normal)
$this->registerJs("document.documentElement.classList.add('js');", View::POS_HEAD);

$appNombre = Yii::$app->params['appNombre'];

// Las páginas que ocupan todo el ancho (portada, login) lo piden con
// $this->params['sinContenedor'] = true; el resto va dentro de .container
$sinContenedor = !empty($this->params['sinContenedor']);

// Menú de consulta (para todos). Nav marca solo el enlace de la página actual.
$menu = [
    ['label' => 'Inicio', 'url' => ['/site/index']],
    ['label' => 'Equipos', 'url' => ['/equipo/panel']],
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

// Quién ha entrado (null si nadie)
$usuario = Yii::$app->user->identity;

// Menú de gestión: solo si ha entrado un ADMINISTRADOR (los directores no lo ven)
if ($usuario !== null && $usuario->esAdmin()) {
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
<html lang="es" data-bs-theme="dark" class="h-100">
<head>
    <title><?= Html::encode($this->title ? $this->title . ' · ' . $appNombre : $appNombre) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100<?= Yii::$app->controller->route === 'site/index' ? ' es-portada' : '' ?><?= Yii::$app->controller->module->id === 'admin' ? ' zona-gestion' : '' ?>">
<?php $this->beginBody() ?>

<a class="visually-hidden-focusable" href="#contenido">Saltar al contenido</a>

<header class="cabecera-fija">
    <?php
    NavBar::begin([
        // Logo: la «o» de spokr es una rueda cuyos radios son barras de un gráfico
        'brandLabel' => $this->render('_logo', ['color' => '#E2FF3D', 'alt' => $appNombre . ' · inicio']),
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar navbar-expand-lg cabecera'],
        'collapseOptions' => ['aria-label' => 'Menú principal'],
    ]);

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav mx-lg-auto'],
        'items' => $menu,
    ]);

    // Acceder, o quién ha entrado y botón de salir
    echo '<div class="acciones d-flex align-items-center gap-3">';
    if ($usuario === null) {
        echo Html::a('Acceder', ['/site/login'], ['class' => 'btn btn-outline-secondary btn-sm']);
    } else {
        echo '<span class="quien"><small>' . ($usuario->esAdmin() ? 'Admin' : 'Director · ' . Html::encode($usuario->equipo)) . '</small>'
            . Html::encode($usuario->nombre) . '</span>';
        echo Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton('Salir', ['class' => 'btn btn-outline-secondary btn-sm'])
            . Html::endForm();
    }
    echo '</div>';

    NavBar::end();
    ?>
</header>

<main id="contenido" class="flex-shrink-0" tabindex="-1">
    <?php
    // Avisos (flash) y migas: siempre dentro del ancho normal
    $avisos = Yii::$app->session->getAllFlashes();
    $migas = $this->params['breadcrumbs'] ?? [];
    ?>
    <?php if ($avisos || ($migas && !$sinContenedor)): ?>
        <div class="container pt-4">
            <?php if ($migas && !$sinContenedor): ?>
                <?= Breadcrumbs::widget([
                    'links' => $migas,
                    'homeLink' => ['label' => 'Inicio', 'url' => Yii::$app->homeUrl],
                ]) ?>
            <?php endif ?>
            <?php foreach ($avisos as $tipo => $mensajes): ?>
                <?php foreach ((array) $mensajes as $mensaje): ?>
                    <div class="alert alert-<?= $tipo === 'error' ? 'danger' : Html::encode($tipo) ?> alert-dismissible fade show" role="alert">
                        <span><?= Html::encode($mensaje) ?></span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar el aviso"></button>
                    </div>
                <?php endforeach ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <?php if ($sinContenedor): ?>
        <?= $content ?>
    <?php else: ?>
        <div class="container contenido<?= ($avisos || $migas) ? ' pt-2' : '' ?>">
            <?= $content ?>
        </div>
    <?php endif ?>
</main>

<footer class="pie mt-auto py-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <span class="d-flex align-items-center gap-3">
            <?= $this->render('_logo', ['color' => '#F5F5F5', 'punto' => '#E2FF3D', 'clase' => 'logo-pie', 'alt' => $appNombre]) ?>
            <span>Equipo Hopper · 2º DAM Ceinmark</span>
        </span>
        <span>Datos: base de datos «ciclistas»</span>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
