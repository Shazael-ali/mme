<?php

namespace app\tiers\website\api\controllers;

use Yii;
use app\components\inherits\rest\Controller;
use app\enums\CategoryStatus;
use app\enums\ContentStatus;
use app\models\Category;
use app\models\Content;
use app\models\ContentCategory;
use yii\data\ActiveDataProvider;

class LocationController extends Controller
{
    public function actionBranches()
    {
        $language = Yii::$app->request->get('lang', language()); 
        $query = Content::find()->alias('co')
            ->where([
                'co.status' => ContentStatus::ACTIVE->value,
                'co.type' => 'location'
            ])
            ->with(['local' => function($query) use ($language) {
                $query->where(['language' => $language]);  
            }])
            ->groupBy(['co.id']);
    
        return createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
            'pagination' => false,
        ]);
    }
}
