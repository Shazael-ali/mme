<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$bullets = $setting->repeater("bullets");
$setting->local()->field("bullets")->label("Bullets")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $bullets->field("title")->type("string")->label("Title")->toArray(),
    ],
    [
        $bullets->field("text")->type("text")->label("Text")->prop("rows", 4)->toArray(),
    ],
    [
        $bullets->field("icon")->type("image")->label("Icon")->prop("accept", ["image/png", "image/jpg", "image/jpeg", "image/svg+xml"])->toArray(),
    ]
]);

$setting->local()->field("subtitle1")->type("string")->label("Benefits Subtitle 1");
$dash = $setting->repeater("dash");
$setting->local()->field("dash")->label("Dashes")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $dash->field("text")->type("text")->label("Text")->prop("rows", 2)->toArray(),
    ],
]);

$setting->local()->field("subtitle2")->type("string")->label("Benefits Subtitle 2");
$setting->local()->field("text")->type("text")->label("Text")->prop("rows", 2);

return $setting();