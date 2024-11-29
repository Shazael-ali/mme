<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("img")->label("Image")->type("image");

return $setting();
