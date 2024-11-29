<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->local()->field("head")->label("Header")->type("string");
$setting->col1()->field("img")->label("Background Image")->type("image");

$setting->col1()->field("sec1img")->label("Sector 1 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec1name")->label("Sector 1 Name")->type("string");

$setting->col1()->field("sec2img")->label("Sector 2 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec2name")->label("Sector 2 Name")->type("string");

$setting->col2()->field("sec3img")->label("Sector 3 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec3name")->label("Sector 3 Name")->type("string");

$setting->col2()->field("sec4img")->label("Sector 4 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec4name")->label("Sector 4 Name")->type("string");

$setting->col2()->field("sec5img")->label("Sector 5 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec5name")->label("Sector 5 Name")->type("string");

$setting->col3()->field("sec6img")->label("Sector 6 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec6name")->label("Sector 6 Name")->type("string");

$setting->col3()->field("sec7img")->label("Sector 7 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec7name")->label("Sector 7 Name")->type("string");

$setting->col3()->field("sec8img")->label("Sector 8 Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->local()->field("sec8name")->label("Sector 8 Name")->type("string");

return $setting();

