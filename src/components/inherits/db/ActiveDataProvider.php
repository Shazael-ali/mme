<?php

namespace app\components\inherits\db;

use yii\data\ActiveDataProvider as ActiveDataProviderData;
use yii\db\Expression;

class ActiveDataProvider extends ActiveDataProviderData
{
    public string $jsonName = "attrs";
    public array $json = [];
    /**
     * {@inheritdoc}
     */
    public function setSort($value)
    {
        parent::setSort($value);
        if (($sort = $this->getSort()) !== false) {
            foreach ($this->json as $attribute) {
                $sort->attributes[$attribute] = [
                    'asc' => new Expression('JSON_VALUE('.$this->jsonName.', "$.'.$attribute.'") ASC'),
                    'desc' => new Expression('JSON_VALUE('.$this->jsonName.', "$.'.$attribute.'") DESC'),
                ];
            }
        }
    }
}







