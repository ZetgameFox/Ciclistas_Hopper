<?php

namespace app\controllers;

use app\models\Ciclista;
use app\models\Equipo;
use app\models\Etapa;
use app\models\Lleva;
use app\models\LoginForm;
use app\models\Puerto;
use app\models\SeleccionEquipoForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;

/**
 * Portada, selector de equipo, acceso del administrador y página de error.
 */
class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    ['actions' => ['logout'], 'allow' => true, 'roles' => ['@']], // solo identificados
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'seleccionar' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => ['class' => ErrorAction::class],
        ];
    }

    /**
     * Portada: indicadores generales y, si el director ya eligió equipo, un resumen de ese equipo.
     * Consultas con Active Record (count y sum). El ciclista de prueba y PDM no cuentan.
     */
    public function actionIndex()
    {
        $params = Yii::$app->params;

        $indicadores = [
            'equipos' => Equipo::find()->where(['not in', 'nomequipo', $params['equiposExcluidos']])->count(),
            'ciclistas' => Ciclista::find()->where(['not in', 'dorsal', $params['dorsalesExcluidos']])->count(),
            'etapas' => Etapa::find()->count(),
            'kms' => (int) Etapa::find()->sum('kms'),
            'puertos' => Puerto::find()->count(),
        ];

        $miEquipo = null;
        $nombreEquipo = Yii::$app->session->get('equipo');
        if ($nombreEquipo !== null) {
            $equipo = Equipo::findOne($nombreEquipo);
            if ($equipo !== null) {
                $miEquipo = [
                    'nombre' => $equipo->nomequipo,
                    'director' => $equipo->director,
                    'ciclistas' => $equipo->getCiclistas()->where(['not in', 'dorsal', $params['dorsalesExcluidos']])->count(),
                    // Etapas ganadas por ciclistas del equipo: JOIN etapa-ciclista con la relación "ciclista"
                    'etapas' => Etapa::find()->joinWith('ciclista c', false)->where(['c.nomequipo' => $equipo->nomequipo])->count(),
                    // Puertos ganados y días con maillot (filas de lleva), con el mismo JOIN por la relación "ciclista"
                    'puertos' => Puerto::find()->joinWith('ciclista c', false)->where(['c.nomequipo' => $equipo->nomequipo])->count(),
                    'maillots' => Lleva::find()->joinWith('ciclista c', false)->where(['c.nomequipo' => $equipo->nomequipo])->count(),
                ];
            }
        }

        // Perfil de la vuelta: kilómetros de cada etapa, en orden (Active Record, como arrays)
        $perfil = Etapa::find()
            ->select(['numetapa', 'kms', 'salida', 'llegada'])
            ->orderBy('numetapa')
            ->asArray()
            ->all();

        return $this->render('index', [
            'indicadores' => $indicadores,
            'miEquipo' => $miEquipo,
            'perfil' => $perfil,
        ]);
    }

    /**
     * Recibe el equipo del selector del layout, lo valida y lo guarda en sesión.
     */
    public function actionSeleccionar()
    {
        $form = new SeleccionEquipoForm();
        $form->equipo = Yii::$app->request->post('equipo');

        if ($form->validate()) {
            Yii::$app->session->set('equipo', $form->equipo);
            Yii::$app->session->setFlash('success', 'Ahora ves los datos de ' . $form->equipo . '.');
        } else {
            Yii::$app->session->setFlash('error', $form->getFirstError('equipo'));
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
    }

    /** Acceso del administrador. */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $usuario = Yii::$app->user->identity;

            // Director: se le pone su equipo en la sesión y va directo a su panel
            if ($usuario->esDirector()) {
                Yii::$app->session->set('equipo', $usuario->equipo);
                Yii::$app->session->setFlash('success', 'Hola, ' . $usuario->nombre . '. Este es tu equipo.');
                return $this->redirect(['equipo/panel']);
            }

            Yii::$app->session->setFlash('success', 'Has entrado como administrador.');
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    /** Cerrar la sesión del administrador. */
    public function actionLogout()
    {
        Yii::$app->user->logout(false); // false: conserva el equipo elegido en la sesión
        Yii::$app->session->setFlash('info', 'Has cerrado la sesión.');
        return $this->goHome();
    }
}
