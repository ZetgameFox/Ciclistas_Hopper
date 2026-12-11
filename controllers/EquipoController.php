<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;

/**
 * Consultas DAO sobre equipos: panel del director y ranking de equipos.
 *
 * Criterios de exclusión (documentar en la memoria):
 *  - Dorsal 1000 ("prueba"): ciclista de pruebas, no es un dato real.
 *  - Equipo PDM: no tiene ciclistas, así que no aporta información.
 */
class EquipoController extends Controller
{
    /** Dorsal del ciclista de prueba que se excluye de todas las consultas. */
    private const DORSAL_PRUEBA = 1000;

    /** Clave de sesión donde se guarda el equipo elegido. */
    private const SESION_EQUIPO = 'equipo';

    /**
     * Lista blanca para ORDER BY: clave que llega por la URL => columna real.
     * ORDER BY no admite parámetros enlazados, por eso solo se usa lo que
     * aparece aquí y nunca el texto que envía el usuario.
     */
    private const ORDENES = [
        'equipo' => 'eq.nomequipo',
        'ciclistas' => 'ciclistas',
        'edad_media' => 'edad_media',
        'victorias' => 'victorias',
        'puertos' => 'puertos',
        'maillots' => 'maillots',
    ];

    /**
     * Guarda en sesión el equipo elegido y abre su panel.
     * Se comprueba con una consulta parametrizada que el equipo existe.
     */
    public function actionSeleccionar(string $nombre)
    {
        $existe = Yii::$app->db->createCommand(
            'SELECT COUNT(*) FROM equipo WHERE nomequipo = :equipo',
            [':equipo' => $nombre]
        )->queryScalar();

        if ((int) $existe === 0) {
            Yii::$app->session->setFlash('warning', 'El equipo seleccionado no existe.');
            return $this->redirect(['site/index']);
        }

        Yii::$app->session->set(self::SESION_EQUIPO, $nombre);
        return $this->redirect(['equipo/panel']);
    }

    /**
     * Página Equipos: el director elige su equipo con el selector (está en la
     * vista) y ve el resumen y el rendimiento de la plantilla guardada en sesión.
     */
    public function actionPanel()
    {
        $equipo = Yii::$app->session->get(self::SESION_EQUIPO);

        // Sin equipo elegido: no se redirige, se muestra la página solo con el
        // selector, porque ahora el selector está aquí y no en la barra.
        if (empty($equipo)) {
            return $this->render('panel', ['equipo' => null]);
        }
        
        $db = Yii::$app->db;
        $parametros = [':equipo' => $equipo, ':prueba' => self::DORSAL_PRUEBA];

        // Plantilla: una sola fila con COUNT, AVG, MIN y MAX.
        $resumen = $db->createCommand(
            'SELECT COUNT(*) AS ciclistas,
                    ROUND(AVG(edad), 1) AS edad_media,
                    MIN(edad) AS edad_min,
                    MAX(edad) AS edad_max
               FROM ciclista
              WHERE nomequipo = :equipo
                AND dorsal <> :prueba',
            $parametros
        )->queryOne();

        // Equipo inexistente o sin ciclistas (por ejemplo PDM).
        if ((int) $resumen['ciclistas'] === 0) {
            Yii::$app->session->remove(self::SESION_EQUIPO);
            Yii::$app->session->setFlash('warning', 'El equipo elegido no tiene ciclistas.');
            return $this->redirect(['equipo/panel']);
        }

        // Victorias de etapa por ciclista (solo quien tiene alguna).
        $victorias = $db->createCommand(
            'SELECT c.dorsal, c.nombre, COUNT(*) AS victorias
               FROM ciclista c
               JOIN etapa e ON e.dorsal = c.dorsal
              WHERE c.nomequipo = :equipo
                AND c.dorsal <> :prueba
              GROUP BY c.dorsal, c.nombre
              ORDER BY victorias DESC, c.nombre',
            $parametros
        )->queryAll();

        // Puertos ganados por ciclista.
        $puertos = $db->createCommand(
            'SELECT c.dorsal, c.nombre, COUNT(*) AS puertos
               FROM ciclista c
               JOIN puerto p ON p.dorsal = c.dorsal
              WHERE c.nomequipo = :equipo
                AND c.dorsal <> :prueba
              GROUP BY c.dorsal, c.nombre
              ORDER BY puertos DESC, c.nombre',
            $parametros
        )->queryAll();

        // Maillots: días distintos con maillot y total de maillots llevados.
        $maillots = $db->createCommand(
            'SELECT c.dorsal, c.nombre,
                    COUNT(DISTINCT l.numetapa) AS dias,
                    COUNT(*) AS maillots
               FROM ciclista c
               JOIN lleva l ON l.dorsal = c.dorsal
              WHERE c.nomequipo = :equipo
                AND c.dorsal <> :prueba
              GROUP BY c.dorsal, c.nombre
              ORDER BY dias DESC, c.nombre',
            $parametros
        )->queryAll();

        // Sin rendimiento: ni victorias, ni puertos, ni maillots (NOT EXISTS).
        $sinRendimiento = $db->createCommand(
            'SELECT c.dorsal, c.nombre, c.edad
               FROM ciclista c
              WHERE c.nomequipo = :equipo
                AND c.dorsal <> :prueba
                AND NOT EXISTS (SELECT 1 FROM etapa e WHERE e.dorsal = c.dorsal)
                AND NOT EXISTS (SELECT 1 FROM puerto p WHERE p.dorsal = c.dorsal)
                AND NOT EXISTS (SELECT 1 FROM lleva l WHERE l.dorsal = c.dorsal)
              ORDER BY c.nombre',
            $parametros
        )->queryAll();

        return $this->render('panel', [
            'equipo' => $equipo,
            'resumen' => $resumen,
            'victorias' => $victorias,
            'puertos' => $puertos,
            'maillots' => $maillots,
            'sinRendimiento' => $sinRendimiento,
        ]);
    }

    /**
     * Ranking de equipos con victorias, puertos, maillots y edad media.
     * Cada recuento se calcula en una subconsulta agrupada por ciclista antes
     * de unirla, para que los JOIN no multipliquen filas.
     */
    public function actionRanking(string $orden = 'victorias', string $dir = 'desc')
    {
        // Validación contra la lista blanca (nunca se inserta lo recibido).
        if (!array_key_exists($orden, self::ORDENES)) {
            $orden = 'victorias';
        }
        $dir = strtolower($dir) === 'asc' ? 'asc' : 'desc';

        $columna = self::ORDENES[$orden];
        $sentido = strtoupper($dir);

        // El JOIN interno con ciclista deja fuera a PDM (sin ciclistas) y la
        // condición del ON excluye al ciclista de prueba.
        $sql = "SELECT eq.nomequipo AS equipo,
                       COUNT(c.dorsal) AS ciclistas,
                       ROUND(AVG(c.edad), 1) AS edad_media,
                       COALESCE(SUM(v.victorias), 0) AS victorias,
                       COALESCE(SUM(p.puertos), 0) AS puertos,
                       COALESCE(SUM(m.maillots), 0) AS maillots
                  FROM equipo eq
                  JOIN ciclista c
                    ON c.nomequipo = eq.nomequipo
                   AND c.dorsal <> :prueba
                  LEFT JOIN (SELECT dorsal, COUNT(*) AS victorias
                               FROM etapa GROUP BY dorsal) v ON v.dorsal = c.dorsal
                  LEFT JOIN (SELECT dorsal, COUNT(*) AS puertos
                               FROM puerto GROUP BY dorsal) p ON p.dorsal = c.dorsal
                  LEFT JOIN (SELECT dorsal, COUNT(*) AS maillots
                               FROM lleva GROUP BY dorsal) m ON m.dorsal = c.dorsal
                 GROUP BY eq.nomequipo
                 ORDER BY $columna $sentido, eq.nomequipo";

        $equipos = Yii::$app->db->createCommand($sql, [':prueba' => self::DORSAL_PRUEBA])->queryAll();

        return $this->render('ranking', [
            'equipos' => $equipos,
            'orden' => $orden,
            'dir' => $dir,
        ]);
    }
}
