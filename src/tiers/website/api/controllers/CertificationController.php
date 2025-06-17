<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;
use app\enums\UserStatus;
use app\enums\UserType;
use app\models\User;
use yii\helpers\ArrayHelper;

class CertificationController extends Controller
{

  public function actionAdmins()
  {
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