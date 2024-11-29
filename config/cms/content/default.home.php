<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");
$setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");
$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("abouth")->label("About us Header")->type("string");

$setting->local()->field("featureh")->label("Featured Projects Header")->type("string");

$setting->col2()->field("visionImg")->label("2030 Image")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg"]);
$setting->local()->field("visionH")->label("Vision Header")->type("string");
$setting->local()->field("visionSub")->label("Vision Sub-Header")->type("string");
$setting->local()->field("visionTxt")->label("Vision Text")->type("text")->attribute("rows",8);
$setting->col2()->field("visionImg2")->label("2030 Image Main")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg"]);

$setting->local()->field("contactH")->label("Contact Section header")->type("string");
$setting->local()->field("contactP")->label("Contact Sectin Text")->type("string");

return $setting();
