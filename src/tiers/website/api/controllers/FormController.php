<?php
namespace app\tiers\website\api\controllers;
use app\components\inherits\rest\Controller;
use app\models\FormData;
use DeviceDetector\Parser\Device\Console;

class FormController extends Controller
{
    public function actionSendForm()
    {
        
        $data = post('formData');
        $subject = 'MME  Form Message';
        sendEmail([param('senderEmail') => param('senderName')], $subject, 'contact-form', ['data' => $data]);
        return  "success";
    }

}