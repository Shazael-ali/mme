<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->local()->field("desch")->label("Description Header")->type("string");

$setting->local()->field("desctext")->label("Description Text")->type("text");

$setting->local()->field("yellowtext")->label("Yellow Part Text")->type("text");

$setting->col1()->field("imgmain")->label("Service Main Image")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);

$setting->col1()->field("img2")->label("Service Image")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"])
->prop("aspect-ratio", 17 / 10)->prop("crop", true);

$setting->col1()->field("homeserv")->label("Display on the Home page")
->type("toggle")->prop("trueValue", "appear");

$setting->col1()->field("featured")->label("Featured Service")
->type("toggle")->prop("trueValue", "featured");

$setting->col1()->field("new")->label("Mark as New")
->type("checkbox")->prop( "options",[
    ["value" => "new", "label" => "New Service"]
]);

return $setting();
