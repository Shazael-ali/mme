<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("picsec")->label("Image ")->type("image");

return $setting();

