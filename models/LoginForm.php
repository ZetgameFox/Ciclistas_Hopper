<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Formulario de acceso. Sirve para los dos tipos de usuario
 * (administradores y directores de equipo): ver models/Usuario.php.
 */
class LoginForm extends Model
{
    public $usuario;
    public $password;

    private $_usuario = false;

    public function rules()
    {
        return [
            [['usuario', 'password'], 'required'],
            [['usuario'], 'string', 'max' => 50],
            ['password', 'validarPassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'usuario' => 'Usuario',
            'password' => 'Contraseña',
        ];
    }

    /** Usuario o contraseña incorrectos: el mismo mensaje para no dar pistas. */
    public function validarPassword($attribute)
    {
        if (!$this->hasErrors()) {
            $usuario = $this->getUsuario();
            if (!$usuario || !$usuario->validatePassword($this->password)) {
                $this->addError($attribute, 'Usuario o contraseña incorrectos.');
            }
        }
    }

    /** Inicia la sesión si los datos son correctos. */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUsuario());
        }
        return false;
    }

    /** Administrador o director con ese nombre, o null si no existe. */
    public function getUsuario()
    {
        if ($this->_usuario === false) {
            $this->_usuario = Usuario::findByUsername($this->usuario);
        }
        return $this->_usuario;
    }
}
