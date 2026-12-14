<?php

namespace app\modules\admin\controllers;

use app\models\Equipo;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * CRUD de equipos (modulo de gestion, solo administrador).
 *
 * El nombre del equipo es la clave primaria y lo teclea el usuario, asi que
 * la regla unique del modelo Equipo es la que impide duplicarlo. Al cambiarlo
 * en una edicion, la clave ajena de ciclista esta declarada ON UPDATE CASCADE,
 * de modo que los ciclistas del equipo siguen al nombre nuevo solos.
 *
 * El borrado es lo delicado: ciclista depende de equipo con ON DELETE CASCADE,
 * y etapa, puerto y lleva dependen a su vez de ciclista, tambien en cascada.
 * La confirmacion muestra el efecto y se impide borrar un equipo si alguno de
 * sus ciclistas tiene resultados asociados.
 */
class EquipoController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Equipo::find(),
            'sort' => [
                'defaultOrder' => ['nomequipo' => SORT_ASC],
                'attributes' => ['nomequipo', 'director'],
            ],
            'pagination' => ['pageSize' => 25],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'ciclistasPorEquipo' => $this->ciclistasPorEquipo(),
        ]);
    }

    public function actionCreate()
    {
        $model = new Equipo();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Equipo "' . $model->nomequipo . '" creado.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $nombreAnterior = $model->nomequipo;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $aviso = $model->nomequipo === $nombreAnterior
                ? 'Equipo "' . $model->nomequipo . '" actualizado.'
                : 'El equipo "' . $nombreAnterior . '" pasa a llamarse "' . $model->nomequipo
                  . '". Sus ciclistas se han actualizado solos.';

            Yii::$app->session->setFlash('success', $aviso);
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Pantalla previa al borrado: dice exactamente que se va a perder.
     * Llega por GET; el borrado de verdad va por POST a actionDelete.
     */
    public function actionConfirmarBorrado($id)
    {
        $model = $this->findModel($id);
        $cascada = $this->efectoDelBorrado($id);

        return $this->render('confirmar-borrado', [
            'model' => $model,
            'cascada' => $cascada,
            'bloqueado' => $this->tieneResultados($cascada),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $nombre = $model->nomequipo;
        $transaccion = Yii::$app->db->beginTransaction();

        try {
            // Las referencias nuevas al equipo o a sus ciclistas deben esperar
            // hasta que termine la comprobacion y el borrado.
            $bloqueado = Yii::$app->db->createCommand(
                'SELECT nomequipo FROM equipo WHERE nomequipo = :equipo FOR UPDATE',
                [':equipo' => $nombre]
            )->queryScalar();
            if ($bloqueado === false) {
                throw new NotFoundHttpException('Ese equipo ya no existe.');
            }
            Yii::$app->db->createCommand(
                'SELECT dorsal FROM ciclista WHERE nomequipo = :equipo FOR UPDATE',
                [':equipo' => $nombre]
            )->queryColumn();

            $cascada = $this->efectoDelBorrado($nombre);
            if ($this->tieneResultados($cascada)) {
                $transaccion->rollBack();
                Yii::$app->session->setFlash(
                    'error',
                    'No se puede borrar el equipo "' . $nombre . '": sus ciclistas tienen '
                    . $cascada['etapas'] . ' etapas, ' . $cascada['puertos'] . ' puertos y '
                    . $cascada['maillots'] . ' asignaciones de maillot. Traslada a los ciclistas '
                    . 'a otro equipo para conservar esos resultados.'
                );
                return $this->redirect(['confirmar-borrado', 'id' => $nombre]);
            }

            if ($model->delete() !== 1) {
                throw new \RuntimeException('No se pudo borrar el equipo.');
            }

            $transaccion->commit();
        } catch (\Throwable $e) {
            if ($transaccion->getIsActive()) {
                $transaccion->rollBack();
            }
            throw $e;
        }

        Yii::$app->session->setFlash('success', $cascada['ciclistas'] > 0
            ? 'Equipo "' . $nombre . '" borrado, junto con sus '
              . $cascada['ciclistas'] . ' ciclistas sin resultados asociados.'
            : 'Equipo "' . $nombre . '" borrado. No tenía ciclistas.');

        return $this->redirect(['index']);
    }

    private function tieneResultados(array $cascada): bool
    {
        return $cascada['etapas'] + $cascada['puertos'] + $cascada['maillots'] > 0;
    }

    /**
     * Que se llevaria por delante el borrado de este equipo.
     *
     * Consulta DAO con una sola subconsulta por nivel de la cascada. No se
     * excluye aqui el dorsal de prueba: en la gestion interesa lo que se va
     * a borrar de verdad, no lo que cuenta para las estadisticas.
     */
    private function efectoDelBorrado(string $nomequipo): array
    {
        $sql = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM ciclista WHERE nomequipo = e.nomequipo) AS ciclistas,
                (SELECT COUNT(*) FROM etapa et
                    JOIN ciclista c ON c.dorsal = et.dorsal
                    WHERE c.nomequipo = e.nomequipo) AS etapas,
                (SELECT COUNT(*) FROM puerto pu
                    JOIN ciclista c ON c.dorsal = pu.dorsal
                    WHERE c.nomequipo = e.nomequipo) AS puertos,
                (SELECT COUNT(*) FROM lleva ll
                    JOIN ciclista c ON c.dorsal = ll.dorsal
                    WHERE c.nomequipo = e.nomequipo) AS maillots
            FROM equipo e
            WHERE e.nomequipo = :equipo
        SQL;

        $fila = Yii::$app->db->createCommand($sql)
            ->bindValue(':equipo', $nomequipo, \PDO::PARAM_STR)
            ->queryOne();

        return array_map('intval', $fila ?: ['ciclistas' => 0, 'etapas' => 0, 'puertos' => 0, 'maillots' => 0]);
    }

    /**
     * Numero de ciclistas de cada equipo, en una sola consulta.
     * Se prepara aqui para que el listado no lance una consulta por fila.
     */
    private function ciclistasPorEquipo(): array
    {
        $filas = Yii::$app->db
            ->createCommand('SELECT nomequipo, COUNT(*) AS n FROM ciclista GROUP BY nomequipo')
            ->queryAll();

        return array_column($filas, 'n', 'nomequipo');
    }

    protected function findModel($id): Equipo
    {
        $model = Equipo::findOne(['nomequipo' => $id]);

        if ($model === null) {
            throw new NotFoundHttpException('Ese equipo no existe.');
        }

        return $model;
    }
}
