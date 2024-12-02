<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("banner")->label("Banner Image ")->type("image");

$setting->local()->field("bannertext1")->label("Banner Text 1")->type("string");

$setting->local()->field("bannertext2")->label("Banner Text 2")->type("string");

$setting->col1()->field("founder")->label("Founder Image ")->type("image");

$setting->local()->field("header")->label("Header")->type("string");

$setting->local()->field("foundername")->label("Founder Name")->type("string");

$setting->local()->field("desc")->label("Founder Position")->type("string");

$setting->col2()->field("sign")->label("Founder Signature")->type("image");

return $setting();
