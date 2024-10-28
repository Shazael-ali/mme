<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("bannertxt2")->label("Banner Text 1")->type("string");

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("header")->label("Our Services Header")->type("string");

$setting->local()->field("featured")->label("Featured Services Text")->type("text");

return $setting();
