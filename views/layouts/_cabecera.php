<?php

/**
 * Cabecera común de las páginas: etiqueta pequeña, título grande, frase gris
 * y, a la derecha, acciones (botones, selector...). Así todas las pantallas
 * empiezan igual.
 *
 * Uso: <?= $this->render('//layouts/_cabecera', [
 *          'etiqueta' => 'Rivales', 'titulo' => 'Ranking de equipos',
 *          'entradilla' => 'Texto...', 'acciones' => '<html ya preparado>']) ?>
 *
 * @var string      $etiqueta
 * @var string      $titulo
 * @var string|null $entradilla
 * @var string|null $acciones   HTML (ya escapado por quien lo pasa)
 */

use yii\helpers\Html;
?>
<header class="cabecera-pagina">
    <div>
        <div class="etiqueta"><?= Html::encode($etiqueta) ?></div>
        <h1><?= Html::encode($titulo) ?></h1>
        <?php if (!empty($entradilla)): ?>
            <p class="entradilla"><?= Html::encode($entradilla) ?></p>
        <?php endif ?>
    </div>
    <?php if (!empty($acciones)): ?>
        <div class="cabecera-acciones"><?= $acciones ?></div>
    <?php endif ?>
</header>
