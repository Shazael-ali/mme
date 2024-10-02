<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("location")->label("Offices'locations ")->type("string");
$setting->col1()->field("phone")->label("Phone Number")->type("string");
$setting->col1()->field("email")->label("Email")->type("string");
$setting->col1()->field("localink")->label("Location Link")->type("string");


$setting->col1()->field("insta")->label("Instagram Link")->type("string");
$setting->col1()->field("facebook")->label("Facebook Link")->type("string");
$setting->col1()->field("youtube")->label("Youtube Link")->type("string");
$setting->col1()->field("tiktok")->label("Tiktok Link")->type("string");


return $setting();
