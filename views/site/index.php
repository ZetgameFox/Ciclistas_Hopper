<?php

/** @var yii\web\View $this */
/** @var array $indicadores */
/** @var array|null $miEquipo */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inicio';
$f = Yii::$app->formatter;

// Accesos a las funcionalidades: [título, descripción, ruta]
$accesos = [
    ['Equipos', 'Elige tu equipo y mira su plantilla, victorias, puertos, días de maillot y ciclistas sin rendimiento.', 'equipo/panel'],
    ['Ranking de equipos', 'Todos los equipos ordenados por victorias, puertos, maillots o edad.', 'equipo/ranking'],
    ['Comparador', 'Tu equipo contra un rival, cara a cara.', 'comparador/index'],
    ['Maillots', 'Quién llevó cada maillot y cuánto vale en premios.', 'maillot/index'],
    ['Ciclistas', 'Buscador con filtros y la ficha de cada corredor.', 'ciclista/index'],
    ['Simulador de fichajes', 'Cómo cambiarían dos equipos con un fichaje.', 'ciclista/fichaje'],
    ['Etapas', 'La carrera etapa a etapa: ganador, puertos y maillots.', 'etapa/index'],
    ['Puertos', 'Puertos por categoría, altura y pendiente.', 'puerto/index'],
];
$cifras = [
    ['Equipos', $indicadores['equipos'], 'con ciclistas'],
    ['Ciclistas', $indicadores['ciclistas'], 'inscritos'],
    ['Etapas', $indicadores['etapas'], 'de la vuelta'],
    ['Kilómetros', $indicadores['kms'], 'en total'],
    ['Puertos', $indicadores['puertos'], 'puntuables'],
];
?>
<div class="row g-4 align-items-stretch mb-4">
    <div class="col-lg-8">
        <div class="p-4 bg-dark text-white rounded-3 h-100">
            <p class="text-uppercase small fw-semibold text-warning mb-1">Panel del director</p>
            <h1 class="mb-2"><?= Html::encode(Yii::$app->params['appNombre']) ?></h1>
            <p class="mb-0 text-white-50">Consulta tu plantilla, compárate con los rivales y busca fichajes con los datos de las 21 etapas de la vuelta.</p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <p class="text-uppercase small text-secondary mb-1">Tu equipo</p>
                <?php if ($miEquipo !== null): ?>
                    <h2 class="h4"><?= Html::encode($miEquipo['nombre']) ?></h2>
                    <p class="mb-1 text-secondary">Director: <?= Html::encode($miEquipo['director'] ?? '—') ?></p>
                    <p class="mb-2"><?= $miEquipo['ciclistas'] ?> ciclistas · <?= $miEquipo['etapas'] ?> etapas ganadas</p>
                    <?= Html::a('Ver en Equipos', ['/equipo/panel'], ['class' => 'btn btn-dark btn-sm']) ?>
                <?php else: ?>
                    <h2 class="h4">Sin elegir</h2>
                    <p class="mb-2 text-secondary">Elige tu equipo en la página Equipos para ver sus datos.</p>
                    <?= Html::a('Ir a Equipos', ['/equipo/panel'], ['class' => 'btn btn-dark btn-sm']) ?>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<section aria-label="Datos de la vuelta" class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
    <?php foreach ($cifras as [$etiqueta, $valor, $nota]): ?>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-secondary"><?= $etiqueta ?></div>
                    <div class="indicador-valor my-1"><?= $f->asInteger($valor) ?></div>
                    <div class="small text-secondary"><?= $nota ?></div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</section>

<h2 class="h4 mb-3">¿Qué quieres consultar?</h2>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
    <?php foreach ($accesos as [$titulo, $texto, $destino]): ?>
        <div class="col">
            <a class="card h-100 text-decoration-none text-reset" href="<?= Url::to(['/' . $destino]) ?>">
                <div class="card-body">
                    <h3 class="h6 card-title"><?= Html::encode($titulo) ?></h3>
                    <p class="card-text small text-secondary mb-0"><?= Html::encode($texto) ?></p>
                </div>
            </a>
        </div>
    <?php endforeach ?>
</div>
