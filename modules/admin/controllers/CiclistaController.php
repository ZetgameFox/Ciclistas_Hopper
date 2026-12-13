<?php

namespace app\modules\admin\controllers;

use app\models\Ciclista;
use app\models\Equipo;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CiclistaController extends Controller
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
            'query' => Ciclista::find()->with('equipo'),
            'pagination' => ['pageSize' => 25],
            'sort' => [
                'defaultOrder' => ['nombre' => SORT_ASC],
                'attributes' => ['dorsal', 'nombre', 'edad', 'nomequipo'],
            ],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionCreate()
    {
        $model = new Ciclista();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Ciclista creado.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model, 'equipos' => $this->listaEquipos()]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // El dorsal es la clave primaria y no se cambia durante la edición.
            $model->dorsal = $id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Ciclista actualizado.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model, 'equipos' => $this->listaEquipos()]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $transaccion = Yii::$app->db->beginTransaction();

        try {
            // Bloquea nuevas referencias mientras se comprueban las cascadas.
            $bloqueado = Yii::$app->db->createCommand(
                'SELECT dorsal FROM ciclista WHERE dorsal = :dorsal FOR UPDATE',
                [':dorsal' => $model->dorsal]
            )->queryScalar();
            if ($bloqueado === false) {
                throw new NotFoundHttpException('Ese ciclista ya no existe.');
            }

            $etapas = (int) $model->getEtapas()->count();
            $puertos = (int) $model->getPuertos()->count();
            $maillots = (int) $model->getLlevas()->count();

            if ($etapas + $puertos + $maillots > 0) {
                $transaccion->rollBack();
                Yii::$app->session->setFlash(
                    'error',
                    'No se puede borrar: tiene ' . $etapas . ' etapas, ' . $puertos
                    . ' puertos y ' . $maillots . ' asignaciones de maillot. Borrar el ciclista eliminaría esos datos en cascada.'
                );
                return $this->redirect(['index']);
            }

            if ($model->delete() !== 1) {
                throw new \RuntimeException('No se pudo borrar el ciclista.');
            }

            $transaccion->commit();
        } catch (\Throwable $e) {
            if ($transaccion->getIsActive()) {
                $transaccion->rollBack();
            }
            throw $e;
        }

        Yii::$app->session->setFlash('success', 'Ciclista borrado.');
        return $this->redirect(['index']);
    }

    private function findModel($id): Ciclista
    {
        $model = Ciclista::findOne(['dorsal' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException('Ese ciclista no existe.');
        }
        return $model;
    }

    private function listaEquipos(): array
    {
        $equipos = Equipo::find()->orderBy(['nomequipo' => SORT_ASC])->all();
        return ArrayHelper::map($equipos, 'nomequipo', 'nomequipo');
    }
}
