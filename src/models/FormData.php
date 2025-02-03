<?php
namespace app\models;
use app\components\AttrBehavior;
use Yii;
/**
* This is the model class for table "{{%form_data}}".
*
* @property int $id
* @property string|null $target
* @property int|null $read
* @property string|null $date
* @property string|null $attrs
* @property int $created_at
* @property int $updated_at
*/
class FormData extends \app\components\inherits\db\ActiveRecord
{

    

    public function behaviors()
    {
        return [...parent::behaviors(), ...[
            [
                'class' => AttrBehavior::class,
                'propertyName' => 'attrs',
            ]
        ]];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%form_data}}';
    }
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['read', 'content_id'], 'integer'],
            [['date', 'attrs'], 'safe'],
            [['target'], 'string', 'max' => 255],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'target' => 'Target',
            'content_id'=>'Content ID',
            'read' => 'Read',
            'date' => 'Date',
            'attrs' => 'Attrs',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
    /**
     * {@inheritdoc}
     * @return \app\queries\FormDataQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\FormDataQuery(get_called_class());
    }
}