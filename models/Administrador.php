<?php

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;

/**
 * Usuario administrador SIN tabla en la base de datos.
 *
 * El enunciado no deja añadir tablas, así que el único administrador se
 * define en config/params.php (usuario y hash de la contraseña).
 * Implementa IdentityInterface para que Yii pueda usarlo en el login
 * (Yii::$app->user->login(), Yii::$app->user->isGuest...).
 */
class Administrador extends BaseObject implements IdentityInterface
{
    /** Solo hay un administrador, así que su id es fijo. */
    const ID = 1;

    public $id;
    public $usuario;

    /** Crea el objeto con los datos de params.php. */
    private static function crear()
    {
        return new static([
            'id' => self::ID,
            'usuario' => Yii::$app->params['adminUsuario'],
        ]);
    }

    /** Busca por nombre de usuario (lo usa el formulario de login). */
    public static function findByUsername($usuario)
    {
        return $usuario === Yii::$app->params['adminUsuario'] ? self::crear() : null;
    }

    /** Comprueba la contraseña contra el hash guardado en params.php. */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, Yii::$app->params['adminHash']);
    }

    // ----- Métodos que exige IdentityInterface -----

    /** Yii guarda el id en sesión y con él recupera al usuario en cada página. */
    public static function findIdentity($id)
    {
        return (int) $id === self::ID ? self::crear() : null;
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
