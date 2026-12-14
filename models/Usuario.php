<?php

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;

/**
 * Usuario que inicia sesión. Hay dos tipos y entran por el mismo formulario:
 *
 *  - ADMINISTRADOR: uno por integrante del grupo. Están en config/params.php
 *    ('administradores'), porque el enunciado no deja crear una tabla de usuarios.
 *    Son los únicos que entran en la zona de Gestión.
 *
 *  - DIRECTOR: el director deportivo de cada equipo, tal como está en la tabla
 *    "equipo" (campo director). Se busca con Active Record. Al entrar ya tiene
 *    su equipo elegido, pero NO puede entrar en Gestión.
 *    Como la tabla no tiene campo de contraseña (y no se pueden añadir campos),
 *    los directores comparten una contraseña guardada en params.php ('directores').
 *
 * Implementa IdentityInterface para que Yii pueda usarlo en el login
 * (Yii::$app->user->login(), ->isGuest, ->identity...).
 */
class Usuario extends BaseObject implements IdentityInterface
{
    const ROL_ADMIN = 'admin';
    const ROL_DIRECTOR = 'director';

    /** Lo que Yii guarda en la sesión: "admin-1" o "director-Banesto". */
    public $id;
    /** Nombre que se enseña (usuario del admin o nombre del director). */
    public $nombre;
    /** ROL_ADMIN o ROL_DIRECTOR. */
    public $rol;
    /** Equipo que dirige (solo directores). */
    public $equipo;
    /** Hash de la contraseña (no se muestra nunca). */
    private $hash;

    // ----- Crear el usuario de cada tipo -----

    /** Administrador a partir de su entrada en params.php. */
    private static function admin($usuario, array $datos)
    {
        $u = new static([
            'id' => self::ROL_ADMIN . '-' . $datos['id'],
            'nombre' => $usuario,
            'rol' => self::ROL_ADMIN,
        ]);
        $u->hash = $datos['hash'];
        return $u;
    }

    /** Director a partir de su fila de la tabla equipo. */
    private static function director(Equipo $equipo)
    {
        $u = new static([
            'id' => self::ROL_DIRECTOR . '-' . $equipo->nomequipo,
            'nombre' => $equipo->director,
            'rol' => self::ROL_DIRECTOR,
            'equipo' => $equipo->nomequipo,
        ]);
        $u->hash = Yii::$app->params['directores']['hash'];
        return $u;
    }

    /** Consulta AR de los equipos cuyo director puede entrar (sin los excluidos). */
    private static function equiposConDirector()
    {
        return Equipo::find()
            ->where(['not', ['director' => null]])
            ->andWhere(['not in', 'nomequipo', Yii::$app->params['equiposExcluidos']]);
    }

    /**
     * Busca por nombre (lo usa el formulario de login).
     * Primero mira si es un administrador; si no, si es un director de la tabla equipo.
     */
    public static function findByUsername($nombre)
    {
        $nombre = trim((string) $nombre);
        $admins = Yii::$app->params['administradores'];
        if (isset($admins[$nombre])) {
            return self::admin($nombre, $admins[$nombre]);
        }

        $equipo = self::equiposConDirector()->andWhere(['director' => $nombre])->one();
        return $equipo !== null ? self::director($equipo) : null;
    }

    /** Comprueba la contraseña contra el hash de este usuario. */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->hash);
    }

    public function esAdmin()
    {
        return $this->rol === self::ROL_ADMIN;
    }

    public function esDirector()
    {
        return $this->rol === self::ROL_DIRECTOR;
    }

    // ----- Métodos que exige IdentityInterface -----

    /**
     * Yii guarda el id en la sesión y con él recupera al usuario en cada página.
     * El id lleva delante el tipo: "admin-3" o "director-Banesto".
     */
    public static function findIdentity($id)
    {
        [$rol, $clave] = array_pad(explode('-', (string) $id, 2), 2, '');

        if ($rol === self::ROL_ADMIN) {
            foreach (Yii::$app->params['administradores'] as $usuario => $datos) {
                if ((string) $datos['id'] === $clave) {
                    return self::admin($usuario, $datos);
                }
            }
        }

        if ($rol === self::ROL_DIRECTOR) {
            $equipo = self::equiposConDirector()->andWhere(['nomequipo' => $clave])->one();
            if ($equipo !== null) {
                return self::director($equipo);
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
