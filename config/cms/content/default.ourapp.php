<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("appIcon")->label("App Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->col1()->field("appStore")->label("App Store Download")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->col1()->field("appGooglePlay")->label("Google Play Download")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("appNow")->label("Donload now part 1")->type("string");
$setting->local()->field("appNow2")->label("Donload now part 2")->type("string");

$setting->col2()->field("iosLink")->label("IOS download link")->type("string");
$setting->col2()->field("playLink")->label("Android download link")->type("string");

$setting->col3()->field("mainImg")->label("Main Image")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);

$setting->local()->field("termsApp")->label("Terms And Conditions")->type("text")->attribute("rows",20);

return $setting();
