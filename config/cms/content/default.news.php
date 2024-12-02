<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("eventh")->label("Event Section Header")->type("string");
$setting->local()->field("eventp")->label("Event Section Text")->type("string");

$setting->local()->field("newh")->label("New Services Header")->type("string");
$setting->local()->field("newp")->label("New Services Text")->type("string");

return $setting();
