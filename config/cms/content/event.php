<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->local()->field("location")->label("Event Location")->type("string");
$setting->local()->field("date")->label("Event Date")->type("string");

$setting->col1()->field("img")->label("Event Image")->type("image");

return $setting();

