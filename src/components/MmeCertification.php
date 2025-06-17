<?php

namespace app\components;

use yii\base\Component;
use yii\helpers\Json;

class MmeCertification extends Component
{
  public $endPoint;
  public $live = false;
  public $active = true;

  private function request($action, $params)
  {
    if ($this->active) {
      if ($this->live) {
        $url = $this->endPoint . $action;
        $query = http_build_query($params);

        //open connection
        $ch = curl_init();

        //set the url, number of POST vars, POST data
        curl_setopt($ch, \CURLOPT_URL, $url/* . '&' . $query*/);
        curl_setopt($ch, \CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, \CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $query);

        //execute post
        $result = curl_exec($ch);

        //close connection
        curl_close($ch);

        //return $result;
        return Json::decode($result);
      }
      return [
        'message' => 'success',
        'error' => 0,
        'data' => 'Valid certification',
      ];
    }
    return null;
  }

  public function validate($app, $id, $data)
  {
    return $this->request('mme/verify', ["id" => $id, "app" => $app, "cer" => $data]);
  }

  public function setLogedIn($app, $id)
  {
    return $this->request('mme/setlogedin', ["id" => $id, "app" => $app]);
  }

  public function setLogedOut($app, $id)
  {
    return $this->request('mme/setlogedout', ["id" => $id, "app" => $app]);
  }

  public function isLogedIn($app, $id)
  {
    return $this->request('mme/islogedin', ["id" => $id, "app" => $app]);
  }
}
