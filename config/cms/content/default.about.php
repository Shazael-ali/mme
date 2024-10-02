<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");
$setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");
$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("abtush1")->label("About Us Header")->type("string");
$setting->local()->field("abtussubh1")->label("About Us sub-header")->type("string");
$setting->col2()->field("abtusimg1")->label("About Us Image 1")->type("image");
$setting->col2()->field("abtusimg2")->label("About Us Image 2")->type("image");

$setting->local()->field("ourvalue")->label("Our Values Header")->type("string");

$setting->local()->field("visionh1")->label("Our Vision Header")->type("string");
$setting->local()->field("visionp")->label("Our Vision Text")->type("text");
$setting->col3()->field("visionimg")->label("Our Vision Image")->type("image");

$setting->local()->field("missionh1")->label("Our Mission Header")->type("string");
$setting->local()->field("missionp")->label("Our Mission Text")->type("text");
$setting->col3()->field("missionimg")->label("Our Mission Image")->type("image");

return $setting();
