<?php

namespace app\modules\admin\controllers;

use app\models\Ciclista;
use app\models\Etapa;
use app\models\Lleva;
use app\models\Maillot;
use app\modules\admin\models\LlevaSearch;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * CRUD de "lleva": qué ciclista lleva cada maillot en cada etapa.
 *
 * La clave es compuesta (numetapa + código), por eso update y delete reciben
 * dos parámetros. En la URL el código va como "codigo", sin tilde.
 * Borrar una fila de lleva no arrastra nada en cascada (ninguna tabla depende de ella).
 */
class LlevaController extends Controller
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
        $searchModel = new LlevaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'listas' => $this->listas(),
        ]);
    }

    public function actionCreate($numetapa = null)
    {
        $model = new Lleva();
        $model->numetapa = $numetapa;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Maillot asignado en la etapa ' . $model->numetapa . '.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model, 'listas' => $this->listas()]);
    }

    public function actionUpdate($numetapa, $codigo)
    {
        $model = $this->findModel($numetapa, $codigo);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Asignación actualizada.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model, 'listas' => $this->listas()]);
    }

    public function actionDelete($numetapa, $codigo)
    {
        $this->findModel($numetapa, $codigo)->delete();
        Yii::$app->session->setFlash('success', 'Asignación borrada.');
        return $this->redirect(['index']);
    }

    /** Opciones de los desplegables. Se preparan aquí para que la vista no consulte la BD. */
    private function listas()
    {
        $ciclistas = [];
        foreach (Ciclista::find()->where(['not in', 'dorsal', Yii::$app->params['dorsalesExcluidos']])->orderBy('dorsal')->all() as $c) {
            $ciclistas[$c->dorsal] = $c->dorsal . ' · ' . $c->nombre . ' (' . $c->nomequipo . ')';
        }
        $etapas = [];
        foreach (Etapa::find()->orderBy('numetapa')->all() as $e) {
            $etapas[$e->numetapa] = 'Etapa ' . $e->numetapa . ': ' . $e->salida . ' – ' . $e->llegada;
        }
        $maillots = [];
        foreach (Maillot::find()->orderBy('código')->all() as $m) {
            $maillots[$m->código] = $m->tipo . ' (' . $m->color . ')';
        }
        return ['ciclistas' => $ciclistas, 'etapas' => $etapas, 'maillots' => $maillots];
    }

    protected function findModel($numetapa, $codigo)
    {
        $model = Lleva::findOne(['numetapa' => $numetapa, 'código' => $codigo]);
        if ($model === null) {
            throw new NotFoundHttpException('Esa asignación no existe.');
        }
        return $model;
    }
}
