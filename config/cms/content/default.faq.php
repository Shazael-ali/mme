<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");

$setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");

$setting->local()->field("faqh")->label("First Section Header")->type("string");

$setting->col1()->field("img1")->label("First Section Image")->type("image");

$setting->local()->field("mosth")->label("Most Common Header")->type("string");

$setting->local()->field("mostp")->label("Most Common Sub Header")->type("string");

return $setting();
