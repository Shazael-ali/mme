<?php

namespace app\controllers;

use yii\web\Controller;
use yii\web\Response;
use yii\httpclient\Client;

class GoogleMapsController extends Controller
{
    public function actionProxy()
    {
        $apiKey = \Yii::$app->params['googleMapsApiKey'];
        $url = "https://maps.googleapis.com/maps/api/js?key={$apiKey}&v=beta";

        $client = new Client();
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl($url)
            ->send();

        \Yii::$app->response->format = Response::FORMAT_RAW;
        \Yii::$app->response->headers->set('Content-Type', 'application/javascript');

        return $response->content;
    }
}