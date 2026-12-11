<?php

namespace app\models;

use yii\base\Model;

class FiltroPuertoForm extends Model
{
    public $categoria;
    public $alturaMin;
    public $alturaMax;

    public function rules()
    {
        return [
            ['categoria', 'in', 
            'range' => ['E', '1', '2', '3'], 
            'skipOnEmpty' => true,
            ],
            [['alturaMin', 'alturaMax'], 'integer', 'min' => 1],
            ['alturaMax', 'validarRangoAltura'],
        ];
    }

     public function validarRangoAltura($attribute)
    {
        if (
            $this->alturaMin !== null && $this->alturaMin !== '' &&
            $this->alturaMax !== null && $this->alturaMax !== '' &&
            (int) $this->alturaMin > (int) $this->alturaMax
        ) {
            $this->addError($attribute, 'La altura máxima debe ser igual o mayor que la mínima.');
        }
    }

    public function attributeLabels()
    {
        return [
            'categoria' => 'Categoría',
            'alturaMin' => 'Altura mínima (m)',
            'alturaMax' => 'Altura máxima (m)',
        ];
    }
}