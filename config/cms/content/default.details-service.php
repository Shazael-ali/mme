<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("pic")->label("Banner Image")->type("image");
$setting->local()->field("text2")->label("Text Banner 2")->type("string");
$setting->local()->field("lat")->label("Latest Services Header")->type("string");

return $setting();
