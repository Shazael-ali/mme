<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$banner = $setting->repeater("ImageBanner");
$setting->col1()->field("ImageBanner")->label("Banner")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $banner->field("image")->label("Image")->type("image")->prop("accept", ["image/jpg", "image/jpeg", "image/png"])->prop("aspect-ratio", 4 / 3)->prop("crop", true)->toArray()
    ],
    [
        $banner->field("link")->label("Link")->type("string")->defaultValue('#')->toArray(),
    ]
]);

$mobileBanner = $setting->repeater("mobileBanner");
$setting->col2()->field("mobileBanner")->label("Mobile Banner")->type("repeater")->defaultValue([])->prop("layout", [
    [
        $mobileBanner->field("image")->label("Image")->type("image")->prop("accept", ["image/jpg", "image/jpeg", "image/png"])->prop("aspect-ratio", 4 / 3)->prop("crop", true)->toArray()
    ],
    [
        $mobileBanner->field("link")->label("Link")->type("string")->defaultValue('#')->toArray(),
    ]
]);

// $setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");
// $setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");

$setting->local()->field("abouth1")->label("About Section Header")->type("string");
$setting->local()->field("abouth2")->label("About Section Image Text")->type("string");
$setting->col3()->field("aboutimg")->label("About Section Image ")->type("image");

$setting->local()->field("whyh1")->label("Why Us Section Header")->type("string");
$setting->local()->field("whyp")->label("Why Us Section sub-header")->type("text");

$setting->local()->field("why1nb")->label("first section number")->type("string");
$setting->local()->field("why1desc")->label("first section description")->type("string");

$setting->local()->field("why2nb")->label("second section number")->type("string");
$setting->local()->field("why2desc")->label("second section description")->type("string");

$setting->local()->field("why3nb")->label("third section number")->type("string");
$setting->local()->field("why3desc")->label("third section description")->type("string");

$setting->local()->field("why4nb")->label("forth section number")->type("string");
$setting->local()->field("why4desc")->label("forth section description")->type("string");

$setting->local()->field("servh")->label("Services Header")->type("string");
$setting->local()->field("servp")->label("Services sub-header")->type("string");
$setting->local()->field("servmore")->label("More Services Button")->type("string");

$setting->local()->field("legacyh1")->label("Our Legacy Header")->type("string");

$setting->local()->field("securh1")->label("Our Commitment Header")->type("string");

$setting->local()->field("faqh")->label("FAQ Header")->type("string");
$setting->local()->field("faqp")->label("FAQ sub-header")->type("string");

$setting->local()->field("footerpages")->label("Footer Pages Header")->type("string");

$setting->local()->field("footeroffice")->label("Footer Office Header")->type("string");

$setting->local()->field("footersocial")->label("Footer Social Header")->type("string");

$setting->local()->field("footerfaq")->label("Footer FAQ Header")->type("string");
$setting->local()->field("terms")->label("Footer Terms Header")->type("string");
$setting->local()->field("privacy")->label("Footer Privacy Header")->type("string");


return $setting();
