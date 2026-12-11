<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\ComparadorForm;

/**
 * F03 - Comparador de equipos.
 *
 * Mecanismo: DAO. Toda la consulta se escribe a mano con createCommand()
 * y lo que escribe el usuario viaja siempre con parametros enlazados.
 * La consulta vive aqui, en el controlador: la vista solo pinta.
 */
class ComparadorController extends Controller
{
    public function actionIndex()
    {
        $model = new ComparadorForm();
        $datos = [];
        $peticion = Yii::$app->request;

        if ($peticion->isPost) {
            // Envio normal del formulario: se valida siempre, para que los
            // campos vacios muestren su aviso de obligatorio.
            $enviado = $model->load($peticion->post());
        } else {
            // Llegada desde un enlace de otra pantalla, por ejemplo el nombre
            // de un equipo en la tabla de maillots. Se rellena el formulario
            // y solo se compara si el enlace trae los dos equipos; si trae
            // uno, se deja preparado y es el usuario quien elige el segundo.
            $model->load($peticion->get());
            $enviado = $model->equipoA !== null && $model->equipoB !== null;
        }

        if ($enviado && $model->validate()) {
            $datos = $this->comparar($model->equipoA, $model->equipoB);
        }

        return $this->render('index', [
            'model'   => $model,
            'equipos' => ComparadorForm::listaEquipos(),
            'datos'   => $datos,
            'buscado' => $enviado && !$model->hasErrors(),
        ]);
    }

    /**
     * Metricas de los dos equipos elegidos, indexadas por nombre de equipo.
     *
     * Cada metrica se agrega en SU PROPIA subconsulta antes de unirse a
     * equipo. Si se encadenaran los LEFT JOIN sobre la misma consulta,
     * cada ciclista se repetiria una vez por cada etapa ganada y por cada
     * maillot llevado: para Banesto saldrian 66 filas en lugar de 11, con
     * 40 victorias en vez de 5 y la edad media ponderada por ese producto.
     * No daria ningun error: daria numeros creibles y equivocados.
     */
    private function comparar(string $equipoA, string $equipoB): array
    {
        $sql = $this->sqlMetricas('WHERE e.nomequipo IN (:equipoA, :equipoB) ORDER BY e.nomequipo');

        $filas = Yii::$app->db->createCommand($sql)
            ->bindValue(':equipoA', $equipoA, \PDO::PARAM_STR)
            ->bindValue(':equipoB', $equipoB, \PDO::PARAM_STR)
            ->queryAll();

        // Indexadas por nombre para que la vista pueda pintar el equipo A a
        // la izquierda y el B a la derecha, en el orden que eligio el usuario.
        $salida = [];
        foreach ($filas as $fila) {
            $salida[$fila['nomequipo']] = $fila;
        }

        return $salida;
    }

    /**
     * Consulta de metricas por equipo. El filtro final se pasa como texto
     * porque lo escribe este controlador, nunca el usuario.
     */
    private function sqlMetricas(string $filtro): string
    {
        // Dorsales de prueba, desde params.php. Se castean a entero y se
        // interpolan porque son constantes de configuracion, no entrada del
        // usuario; aun asi el intval() deja la consulta a prueba de sorpresas.
        $excluidos = array_map('intval', Yii::$app->params['dorsalesExcluidos'] ?? []);
        $fuera = $excluidos === [] ? '-1' : implode(', ', $excluidos);

        return <<<SQL
            SELECT
                e.nomequipo,
                e.director,
                COALESCE(ag_c.n_ciclistas, 0)  AS n_ciclistas,
                ag_c.edad_media                AS edad_media,
                COALESCE(ag_v.victorias, 0)    AS victorias,
                COALESCE(ag_p.puertos, 0)      AS puertos,
                COALESCE(ag_m.maillots, 0)     AS maillots,
                COALESCE(ag_m.premio_total, 0) AS premio_total
            FROM equipo e
            LEFT JOIN (
                SELECT nomequipo, COUNT(*) AS n_ciclistas, AVG(edad) AS edad_media
                FROM ciclista
                WHERE dorsal NOT IN ({$fuera})
                GROUP BY nomequipo
            ) ag_c ON ag_c.nomequipo = e.nomequipo
            LEFT JOIN (
                SELECT c.nomequipo, COUNT(*) AS victorias
                FROM etapa et
                JOIN ciclista c ON c.dorsal = et.dorsal
                WHERE c.dorsal NOT IN ({$fuera})
                GROUP BY c.nomequipo
            ) ag_v ON ag_v.nomequipo = e.nomequipo
            LEFT JOIN (
                SELECT c.nomequipo, COUNT(*) AS puertos
                FROM puerto pu
                JOIN ciclista c ON c.dorsal = pu.dorsal
                WHERE c.dorsal NOT IN ({$fuera})
                GROUP BY c.nomequipo
            ) ag_p ON ag_p.nomequipo = e.nomequipo
            LEFT JOIN (
                SELECT c.nomequipo,
                       COUNT(*)      AS maillots,
                       SUM(m.premio) AS premio_total
                FROM lleva ll
                JOIN ciclista c ON c.dorsal = ll.dorsal
                JOIN maillot  m ON m.`código` = ll.`código`
                WHERE c.dorsal NOT IN ({$fuera})
                GROUP BY c.nomequipo
            ) ag_m ON ag_m.nomequipo = e.nomequipo
            {$filtro}
        SQL;
    }
}
