<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->local()->field("year")->label("The Year")->type("string");
$setting->local()->field("Description")->label("The Description")->type("text");

return $setting();

