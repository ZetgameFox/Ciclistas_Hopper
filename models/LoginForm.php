<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Formulario de acceso del administrador.
 */
class LoginForm extends Model
{
    public $usuario;
    public $password;

    private $_administrador = false;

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
            $admin = $this->getAdministrador();
            if (!$admin || !$admin->validatePassword($this->password)) {
                $this->addError($attribute, 'Usuario o contraseña incorrectos.');
            }
        }
    }

    /** Inicia la sesión si los datos son correctos. */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getAdministrador());
        }
        return false;
    }

    public function getAdministrador()
    {
        if ($this->_administrador === false) {
            $this->_administrador = Administrador::findByUsername($this->usuario);
        }
        return $this->_administrador;
    }
}
