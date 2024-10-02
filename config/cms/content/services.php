<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("imgmain")->label("Service Main Image")->type("image");

$setting->col1()->field("homeserv")->label("Display on the Home page")
->type("toggle")->prop("trueValue", "appear");

$setting->col1()->field("featured")->label("Featured Service")
->type("toggle")->prop("trueValue", "featured");

return $setting();
