<?php
namespace app\queries;
/**
* This is the ActiveQuery class for [[\app\models\FormData]].
*
* @see \app\models\FormData
*/
class FormDataQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\FormData[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }
    /**
     * {@inheritdoc}
     * @return \app\models\FormData|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}