<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo de la tabla "maillot" (generado con Gii y revisado).
 *
 * IMPORTANTE: la columna clave se llama "código", con tilde.
 * - En PHP se usa igual: $maillot->código
 * - Las reglas 'unique' y 'exist' que genera Gii FALLAN con la tilde
 *   (Yii monta mal el SQL), por eso aquí hay un validador propio.
 * - Tampoco funciona joinWith('maillot') desde otro modelo: para hacer
 *   JOIN con maillot hay que escribirlo a mano:
 *   ->innerJoin('maillot m', 'm.código = l.código')
 *   with('maillot') (carga aparte) sí funciona.
 *
 * @property string $código
 * @property string $tipo
 * @property string $color
 * @property int $premio
 *
 * @property Lleva[] $llevas
 */
class Maillot extends ActiveRecord
{
    public static function tableName()
    {
        return 'maillot';
    }

    public function rules()
    {
        return [
            [['código', 'tipo', 'color', 'premio'], 'required'],
            [['premio'], 'integer', 'min' => 0],
            [['código'], 'string', 'max' => 3],
            [['tipo'], 'string', 'max' => 30],
            [['color'], 'string', 'max' => 20],
            [['código'], 'validarCodigoLibre'],
        ];
    }

    /** Sustituye a la regla 'unique' (que falla por la tilde): el código no puede repetirse. */
    public function validarCodigoLibre($attribute)
    {
        $query = self::find()->where(['código' => $this->código]);
        if (!$this->isNewRecord) {
            $query->andWhere(['<>', 'código', $this->getOldAttribute('código')]);
        }
        if ($query->exists()) {
            $this->addError($attribute, 'Ya existe un maillot con ese código.');
        }
    }

    public function attributeLabels()
    {
        return [
            'código' => 'Código',
            'tipo' => 'Tipo',
            'color' => 'Color',
            'premio' => 'Premio',
        ];
    }

    /** Veces que se ha entregado este maillot (una fila por etapa). */
    public function getLlevas()
    {
        return $this->hasMany(Lleva::class, ['código' => 'código']);
    }
}
