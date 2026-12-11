<?php

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;

/**
 * Usuario administrador SIN tabla en la base de datos.
 *
 * El enunciado no deja añadir tablas, así que los administradores (uno por
 * integrante del equipo) se definen en config/params.php, en 'administradores':
 *   'usuario' => ['id' => número único, 'hash' => password_hash de la contraseña]
 *
 * Implementa IdentityInterface para que Yii pueda usarlo en el login
 * (Yii::$app->user->login(), Yii::$app->user->isGuest, ->identity...).
 */
class Administrador extends BaseObject implements IdentityInterface
{
    public $id;
    public $usuario;
    /** Hash de la contraseña (no se muestra nunca). */
    private $hash;

    /** Lista de administradores de params.php. */
    private static function lista()
    {
        return Yii::$app->params['administradores'];
    }

    /** Crea el objeto a partir de una entrada de la lista. */
    private static function crear($usuario, array $datos)
    {
        $admin = new static(['id' => $datos['id'], 'usuario' => $usuario]);
        $admin->hash = $datos['hash'];
        return $admin;
    }

    /** Busca por nombre de usuario (lo usa el formulario de login). */
    public static function findByUsername($usuario)
    {
        $lista = self::lista();
        return isset($lista[$usuario]) ? self::crear($usuario, $lista[$usuario]) : null;
    }

    /** Comprueba la contraseña contra el hash de ese administrador. */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->hash);
    }

    // ----- Métodos que exige IdentityInterface -----

    /** Yii guarda el id en sesión y con él recupera al administrador en cada página. */
    public static function findIdentity($id)
    {
        foreach (self::lista() as $usuario => $datos) {
            if ((int) $datos['id'] === (int) $id) {
                return self::crear($usuario, $datos);
            }
        }
        return null;
    }

    /** Solo para APIs con token: el proyecto no usa API, así que no hay. */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    /** "Recordarme" desactivado (enableAutoLogin = false): no hace falta clave. */
    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }
}
