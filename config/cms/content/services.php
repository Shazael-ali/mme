<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("imgmain")->label("Service Main Image")->type("image");

$setting->col1()->field("homeserv")->label("Appear in the Home")
->type("toggle")->prop("trueValue", "appear");


return $setting();
