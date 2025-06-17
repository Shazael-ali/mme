<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;
use app\enums\UserStatus;
use app\enums\UserType;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;

class CertificationController extends Controller
{

  private function validateToken()
  {
    $token = Yii::$app->request->getHeaders()->get('x-token');
    $expectedToken = env('MME_CERTIFICATION_TOKEN');


    if ($token !== $expectedToken) {
      throw new ForbiddenHttpException('Invalid or missing access token.');
    }
  }


  public function actionAdmins()
  {
    $this->validateToken();
    
    $query = User::find()->alias('u');
    $query->joinWith('admin a', true, 'INNER JOIN');
    $query->where(['u.type' => [UserType::DEVELOPER->value, UserType::MASTER->value, UserType::ADMIN->value], 'status' => UserStatus::ACTIVE->value]);
    $query->orderBy('a.name,u.id');
    $result = $query->all();

    return array_values(ArrayHelper::map($result, 'id', function($row){
      return $row->toArray(['id', 'status', 'admin.name'],['admin']);
    }));
  }

}