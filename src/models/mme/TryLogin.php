<?php

namespace app\models\mme;

use Yii;

/**
 * This is the model class for table "{{%admin}}".
 *
 * @property int $try_id
 * @property string|null $try_count
 * @property string|null $try_app
 * @property string|null $try_password
 * @property int $try_count
 * @property string|null $try_date
 * @property string|null $try_time
 * @property int $status
 * @property string|null $try_agent
 */
class TryLogin extends \yii\db\ActiveRecord
{

  const ERROR = 0;
  const SUCCESS = 1;

  public static function getDb()
  {
    return db('mme');
  }

  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'system_trylogin';
  }

  public static function primaryKey()
  {
    return ['try_id'];
  }

  public static function process($app, $username, $status, $password = '')
  {
    $model = static::find()->where([
      'try_app' => $app,
      'try_username' => $username,
      'try_date' => date('Y-m-d'),
    ])->one();
    if (!$model) {
      $model = new static();
      $model->try_count = 0;
    }
    if (!empty($password)) {
      $model->try_password = substr($password, 0, 1) . substr($password, 1, 1) . '****' . substr($password, strlen($password) - 2, 1) . substr($password, strlen($password) - 1, 1);
    }
    $model->try_ip = clientIp();
    $model->try_app = $app;
    $model->try_username = $username;
    $model->try_count++;
    date_default_timezone_set('Asia/Beirut');
    $model->try_date = date('Y-m-d');
    $model->try_time = date('Y-m-d H:i:s');
    $model->try_status = $status;
    $model->save();
    return $model->try_count;
  }

  public static function clean($app, $username)
  {
    $model = static::find()->where([
      'try_app' => $app,
      'try_username' => $username,
      'try_date' => date('Y-m-d'),
    ])->one();
    if ($model) {
      static::updateAll(['try_count' => 0], ['try_id' => $model->try_id]);
    }
  }
}
