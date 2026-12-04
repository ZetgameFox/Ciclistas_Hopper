<?php

namespace app\modules\admin;

use yii\filters\AccessControl;

/**
 * Módulo de gestión (CRUD). Rutas: /admin/<controlador>/<acción>
 *
 * El AccessControl de aquí protege TODOS los controladores del módulo:
 * solo entra el administrador identificado ('@'). A un invitado lo manda al login.
 *
 * Para añadir un CRUD: crear el controlador en modules/admin/controllers/
 * (namespace app\modules\admin\controllers) y sus vistas en modules/admin/views/<controlador>/.
 * Con Gii (CRUD Generator):
 *   Controller Class: app\modules\admin\controllers\EquipoController
 *   View Path:        @app/modules/admin/views/equipo
 */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\admin\controllers';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }
}
