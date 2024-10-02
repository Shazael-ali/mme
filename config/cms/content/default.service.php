<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");
$setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

return $setting();
