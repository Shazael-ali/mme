<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("pic-sec")->label("Image ")->type("image");
$setting->local()->field("desc-sec")->label("Descripition")->type("text");

return $setting();

