<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("pic")->label("Values Image")->type("image");

return $setting();

