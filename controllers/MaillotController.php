<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;

/**
 * F04 - Maillots y premios.
 *
 * Mecanismo: DAO. Dos consultas agrupadas que miran los mismos datos desde
 * dos lados, el equipo y el maillot. Las dos tienen que sumar el mismo
 * premio total: es la comprobacion cruzada de la pantalla.
 *
 * CRITERIO DE RECUENTO, acordado con la persona 2 para que el ranking y
 * esta pantalla den las mismas cifras: un maillot llevado es UNA FILA de
 * la tabla lleva. La clave de lleva es (numetapa, codigo), asi que un
 * ciclista puede llevar varios maillots en la misma etapa y contar filas
 * no es lo mismo que contar etapas distintas. Se cuentan filas porque a
 * cada fila le corresponde exactamente un premio, y asi el recuento y la
 * suma de premios van siempre a la par.
 */
class MaillotController extends Controller
{
    public function actionIndex()
    {
        $porEquipo  = $this->premiosPorEquipo();
        $porMaillot = $this->repartoPorMaillot();

        return $this->render('index', [
            'porEquipo'  => $porEquipo,
            'porMaillot' => $porMaillot,
            'totalEquipos'  => array_sum(array_column($porEquipo, 'premio_total')),
            'totalMaillots' => array_sum(array_column($porMaillot, 'premio_repartido')),
        ]);
    }

    /**
     * Premio acumulado y maillots llevados por cada equipo.
     *
     * Se agrega en una subconsulta y se une a equipo con LEFT JOIN para que
     * salgan tambien los equipos que no han llevado ningun maillot: el
     * enunciado pide contemplar los resultados vacios y PDM, que no tiene
     * ciclistas, es el caso que demuestra que el LEFT JOIN esta bien hecho.
     */
    private function premiosPorEquipo(): array
    {
        $fuera = $this->dorsalesExcluidos();

        $sql = <<<SQL
            SELECT e.nomequipo,
                   COALESCE(ag.maillots, 0)         AS maillots,
                   COALESCE(ag.etapas_distintas, 0) AS etapas_distintas,
                   COALESCE(ag.premio_total, 0)     AS premio_total
            FROM equipo e
            LEFT JOIN (
                SELECT c.nomequipo,
                       COUNT(*)                    AS maillots,
                       COUNT(DISTINCT ll.numetapa) AS etapas_distintas,
                       SUM(m.premio)               AS premio_total
                FROM lleva ll
                JOIN ciclista c ON c.dorsal = ll.dorsal
                JOIN maillot  m ON m.`código` = ll.`código`
                WHERE c.dorsal NOT IN ({$fuera})
                GROUP BY c.nomequipo
            ) ag ON ag.nomequipo = e.nomequipo
            ORDER BY premio_total DESC, e.nomequipo
        SQL;

        return Yii::$app->db->createCommand($sql)->queryAll();
    }

    /**
     * Cuantas veces se ha llevado cada maillot y cuanto premio ha repartido.
     *
     * El filtro de dorsales excluidos va en el ON y no en el WHERE: en el
     * WHERE convertiria el LEFT JOIN en un INNER JOIN y un maillot que nadie
     * hubiera llevado desapareceria de la tabla en lugar de salir con 0.
     */
    private function repartoPorMaillot(): array
    {
        $fuera = $this->dorsalesExcluidos();

        $sql = <<<SQL
            SELECT m.`código`                    AS codigo,
                   m.tipo,
                   m.color,
                   m.premio,
                   COUNT(ll.numetapa)            AS veces,
                   COUNT(DISTINCT ll.dorsal)     AS ciclistas,
                   m.premio * COUNT(ll.numetapa) AS premio_repartido
            FROM maillot m
            LEFT JOIN lleva ll ON ll.`código` = m.`código`
                              AND ll.dorsal NOT IN ({$fuera})
            GROUP BY m.`código`, m.tipo, m.color, m.premio
            ORDER BY premio_repartido DESC, m.tipo
        SQL;

        return Yii::$app->db->createCommand($sql)->queryAll();
    }

    /** Dorsales de prueba de params.php, como lista de enteros para el SQL. */
    private function dorsalesExcluidos(): string
    {
        $excluidos = array_map('intval', Yii::$app->params['dorsalesExcluidos'] ?? []);

        return $excluidos === [] ? '-1' : implode(', ', $excluidos);
    }
}
