<?php

namespace app\tiers\website\api\controllers;

use Yii;
use app\components\inherits\rest\Controller;
use app\enums\ContentStatus;
use app\models\Content;
use yii\data\ActiveDataProvider;

class ItemsController extends Controller
{
    public function actionItem()
    {
        $language = Yii::$app->request->get('lang', language()); 
        $query = Content::find()->alias('co')
            ->where([
                'co.status' => ContentStatus::ACTIVE->value,
                'co.type' => 'mobile-app'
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