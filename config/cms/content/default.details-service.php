<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("pic")->label("Values Image")->type("image");
$setting->local()->field("text2")->label("Text Banner 2")->type("string");

return $setting();
