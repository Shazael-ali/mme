<?php

namespace app\tiers\admin\api\controllers;

use Yii;
use app\components\inherits\rest\Controller;
use app\enums\CategoryStatus;
use app\enums\ContentStatus;
use app\models\Category;
use app\models\Content;
use app\models\ContentCategory;
use yii\data\ActiveDataProvider;

class JobController extends Controller
{
    public function actionJobname()
    {
        $query = Content::find()->alias('co');
        $query->joinWith(['locals ca'], true, 'INNER JOIN');
        $query->where([
            'co.status' => ContentStatus::ACTIVE->value,
            'co.type' => 'job'  
        ]);
        $query->groupBy(['co.id']);
        
        return createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
            'pagination' => false,
        ]);
    }
}
