<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo de la tabla "lleva" (generado con Gii y revisado):
 * qué ciclista lleva cada maillot al terminar cada etapa.
 *
 * Clave primaria COMPUESTA: (numetapa, código). En una etapa,
 * cada maillot solo lo lleva un ciclista.
 * Ver en Maillot.php la nota sobre la tilde de "código".
 *
 * @property int $dorsal
 * @property int $numetapa
 * @property string $código
 *
 * @property Ciclista $ciclista
 * @property Etapa $etapa
 * @property Maillot $maillot
 */
class Lleva extends ActiveRecord
{
    public static function tableName()
    {
        return 'lleva';
    }

    public static function primaryKey()
    {
        return ['numetapa', 'código'];
    }

    public function rules()
    {
        return [
            [['dorsal', 'numetapa', 'código'], 'required'],
            [['dorsal', 'numetapa'], 'integer'],
            [['código'], 'string', 'max' => 3],
            [['dorsal'], 'exist', 'skipOnError' => true, 'targetClass' => Ciclista::class, 'targetAttribute' => ['dorsal' => 'dorsal']],
            [['numetapa'], 'exist', 'skipOnError' => true, 'targetClass' => Etapa::class, 'targetAttribute' => ['numetapa' => 'numetapa']],
            // Sustituye a 'exist' y 'unique' sobre "código" (fallan por la tilde)
            [['código'], 'validarMaillot', 'skipOnError' => true],
        ];
    }

    /** Comprueba que el maillot existe y que en esa etapa no lo lleva ya otro ciclista. */
    public function validarMaillot($attribute)
    {
        if (!Maillot::find()->where(['código' => $this->código])->exists()) {
            $this->addError($attribute, 'Ese maillot no existe.');
            return;
        }

        $repetido = self::find()->where(['numetapa' => $this->numetapa, 'código' => $this->código]);
        if (!$this->isNewRecord) {
            // Al editar, no contar la propia fila
            $repetido->andWhere(['not', [
                'numetapa' => $this->getOldAttribute('numetapa'),
                'código' => $this->getOldAttribute('código'),
            ]]);
        }
        if ($repetido->exists()) {
            $this->addError($attribute, 'En esa etapa ese maillot ya lo lleva otro ciclista.');
        }
    }

    public function attributeLabels()
    {
        return [
            'dorsal' => 'Ciclista',
            'numetapa' => 'Etapa',
            'código' => 'Maillot',
        ];
    }

    public function getCiclista()
    {
        return $this->hasOne(Ciclista::class, ['dorsal' => 'dorsal']);
    }

    public function getEtapa()
    {
        return $this->hasOne(Etapa::class, ['numetapa' => 'numetapa']);
    }

    public function getMaillot()
    {
        return $this->hasOne(Maillot::class, ['código' => 'código']);
    }
}
