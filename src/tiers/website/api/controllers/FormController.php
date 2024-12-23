<?php
namespace app\tiers\website\api\controllers;
use app\components\inherits\rest\Controller;
use app\models\FormData;
use DeviceDetector\Parser\Device\Console;

class FormController extends Controller
{
    public function actionSendForm()
    {
        \Yii::info('Received form data: ' . print_r($_POST, true), 'formData');
        $data = post('formData');
        
        $recaptchaToken = $data['recap'] ?? null;
        
        if (!$this->verifyRecaptcha($recaptchaToken)) {
            return [
                'success' => false,
                'message' => 'reCAPTCHA verification failed'
            ];
        }

        $subject = 'MME Form Message';
        sendEmail([param('senderEmail') => param('senderName')], $subject, 'contact-form', ['data' => $data]);
        
        return [
            'success' => true,
            'data' => $data
        ];
    }
    public function actionSendFaq()
    {
        \Yii::info('Received form data: ' . print_r($_POST, true), 'formData');
        $data = post('formData');
        
        $recaptchaToken = $data['recap'] ?? null;
        
        if (!$this->verifyRecaptcha($recaptchaToken)) {
            return [
                'success' => false,
                'message' => 'reCAPTCHA verification failed'
            ];
        }

        $subject = 'MME FAQ Form Message';
        sendEmail([param('senderEmail') => param('senderName')], $subject, 'faq-form', ['data' => $data]);
        
        return [
            'success' => true,
            'data' => $data
        ];
    }
    private function verifyRecaptcha($token)
    {
        if (!$token) {
            return false;
        }

        $secretKey = param('recaptchaSecretKey'); 

        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secretKey,
            'response' => $token
        ];

        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];

        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        $result = json_decode($response, true);

        return isset($result['success']) && $result['success'] === true;
    }
}