<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("icon")->label("Item Icon")->type("image")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"]);
$setting->col1()->field("phone")->label("Item Image")->type("image")
->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"])
->prop("aspect-ratio", 738 / 1506)->prop("crop", true);

return $setting();
