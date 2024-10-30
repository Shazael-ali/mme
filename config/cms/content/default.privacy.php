<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("head")->label("Header")->type("string");

return $setting();

