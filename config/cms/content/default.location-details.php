<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");

return $setting();
