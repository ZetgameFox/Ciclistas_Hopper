<?php

namespace app\widgets;

use yii\base\Widget;

/**
 * Lista de barras horizontales (nombre · barra · valor) para enseñar de un
 * vistazo quién suma más. Sustituye a las tablas de dos columnas.
 *
 * Uso en una vista:
 *   <?= Barras::widget([
 *       'filas' => $victorias,          // array de filas que ya trae el controlador
 *       'etiqueta' => 'nombre',         // columna con el texto
 *       'valor' => 'victorias',         // columna con el número
 *       'url' => fn($f) => ['/ciclista/view', 'id' => $f['dorsal']],   // opcional
 *       'detalle' => fn($f) => $f['maillots'] . ' maillots',           // opcional
 *   ]) ?>
 *
 * Aquí solo se calcula la proporción de cada barra; no hay consultas.
 */
class Barras extends Widget
{
    /** @var array filas (arrays u objetos) */
    public $filas = [];
    /** @var string|callable columna o función que devuelve el texto */
    public $etiqueta = 'nombre';
    /** @var string|callable columna o función que devuelve el número */
    public $valor = 'valor';
    /** @var callable|null función que devuelve la URL de cada fila */
    public $url;
    /** @var callable|null texto pequeño bajo el nombre */
    public $detalle;
    /** @var callable|null formato del número (por defecto, entero con puntos) */
    public $formato;
    /** @var string sufijo del número, por ejemplo ' km' */
    public $unidad = '';
    /** @var string texto cuando no hay filas */
    public $vacio = 'No hay datos que mostrar.';
    /** @var string color de la barra: 'acento' (lima) o 'lila' */
    public $color = 'acento';

    private function leer($fila, $campo)
    {
        if (is_callable($campo)) {
            return $campo($fila);
        }
        return is_array($fila) ? ($fila[$campo] ?? null) : $fila->$campo;
    }

    public function run()
    {
        $items = [];
        foreach ($this->filas as $fila) {
            $items[] = [
                'etiqueta' => (string) $this->leer($fila, $this->etiqueta),
                'valor' => (float) $this->leer($fila, $this->valor),
                'url' => $this->url ? call_user_func($this->url, $fila) : null,
                'detalle' => $this->detalle ? call_user_func($this->detalle, $fila) : null,
            ];
        }
        $max = $items ? max(array_column($items, 'valor')) : 0;
        foreach ($items as &$item) {
            $item['porcentaje'] = $max > 0 ? round($item['valor'] / $max * 100, 1) : 0;
            $item['texto'] = $this->formato
                ? call_user_func($this->formato, $item['valor'])
                : \Yii::$app->formatter->asInteger($item['valor']);
        }
        unset($item);

        return $this->render('barras', [
            'items' => $items,
            'unidad' => $this->unidad,
            'vacio' => $this->vacio,
            'color' => $this->color,
        ]);
    }
}
