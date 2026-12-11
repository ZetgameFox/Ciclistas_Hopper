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
<div class="gestion-inicio">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="entradilla mb-4">Los borrados son en cascada en la base de datos: cada sección avisa de lo que se perdería antes de borrar.</p>

    <nav class="accesos" aria-label="Secciones de gestión" data-aparece-hijos>
        <?php foreach ($secciones as $i => [$titulo, $texto, $destino]): ?>
            <a href="<?= Url::to(['/admin/' . $destino]) ?>">
                <span class="num"><?= sprintf('%02d', $i + 1) ?></span>
                <div>
                    <h2 class="h3"><?= Html::encode($titulo) ?></h2>
                    <p><?= Html::encode($texto) ?></p>
                </div>
                <span class="flecha" aria-hidden="true">→</span>
            </a>
        <?php endforeach ?>
    </nav>
</div>
