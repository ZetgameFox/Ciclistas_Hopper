<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Gestión';
$this->params['breadcrumbs'][] = $this->title;

$secciones = [
    ['Ciclistas', 'Altas, cambios y bajas de ciclistas.', 'ciclista/index'],
    ['Equipos', 'Equipos y sus directores.', 'equipo/index'],
    ['Etapas', 'Recorrido, kilómetros y ganador de cada etapa.', 'etapa/index'],
    ['Puertos', 'Puertos, su categoría y quién los ganó.', 'puerto/index'],
    ['Maillots por etapa', 'Quién lleva cada maillot al acabar cada etapa.', 'lleva/index'],
];
?>
<h1><?= Html::encode($this->title) ?></h1>
<p class="text-secondary">Los borrados son en cascada en la base de datos: cada sección avisa de lo que se perdería antes de borrar.</p>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
    <?php foreach ($secciones as [$titulo, $texto, $destino]): ?>
        <div class="col">
            <a class="card h-100 text-decoration-none text-reset" href="<?= Url::to(['/admin/' . $destino]) ?>">
                <div class="card-body">
                    <h2 class="h6 card-title"><?= Html::encode($titulo) ?></h2>
                    <p class="card-text small text-secondary mb-0"><?= Html::encode($texto) ?></p>
                </div>
            </a>
        </div>
    <?php endforeach ?>
</div>
