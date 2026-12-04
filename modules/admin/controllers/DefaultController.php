<?php

namespace app\modules\admin\controllers;

use yii\web\Controller;

/** Portada de la zona de gestión (/admin): accesos a cada CRUD. */
class DefaultController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}
