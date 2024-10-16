<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->local()->field("location")->label("Event Location")->type("string");
$setting->local()->field("date")->label("Event Date")->type("string");

$setting->col1()->field("img")->label("Event Image")->type("image");

$setting->local()->field("desch")->label("Description Header")->type("string");
$setting->local()->field("desctext")->label("Description Text")->type("text");

$setting->local()->field("yellowtext")->label("Yellow Part Text")->type("text");

return $setting();

