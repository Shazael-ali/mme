<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");
$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");

$setting->local()->field("formHeader")->label("Form Section Header")->type("string");
$setting->local()->field("formText")->label("Form Section Text")->type("text");

$setting->local()->field("jobsHeader")->label("Jobs Section Header")->type("string");

$setting->local()->field("apply")->label("Apply Now Button")->type("string");

return $setting();
