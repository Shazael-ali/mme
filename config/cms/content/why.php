<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->local()->field("img")->label("Image")->type("image");

return $setting();

