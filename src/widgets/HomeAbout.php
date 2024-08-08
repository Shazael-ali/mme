<?php 

namespace app\widgets;

use app\components\inherits\base\Widget;
use app\enums\ContentStatus;
use app\models\Content;

class HomeAbout extends Widget{

    function run () {
         $content= content::find()->where(['type'=>'news','status'=> ContentStatus::ACTIVE])->one();
         return $this->render("home-about.twig",['content'=>$content]);
    }

}