<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->local()->field("summary")->label("Job Summary")->type("text")->attribute("rows",10);

$key = $setting->repeater("key");
$setting->local()->field("keys")->label("Key Responsibilities")->type("repeater")
->prop("layout", [
    [
        $key->field("keyT")->type("string")->label("Text")->toArray()
    ],
]);

$qualifi = $setting->repeater("qualifi");
$setting->local()->field("qualifis")->label("Qualifications")->type("repeater")
->prop("layout", [
    [
        $qualifi->field("qualiT")->type("string")->label("Text")->toArray()
    ],
]);

$setting->local()->field("pQualification")->label("Preferred Qualification")->type("text")->attribute("rows",10);

return $setting();

