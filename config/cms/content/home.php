<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("banner")->label("Banner Images")->type("gallery");

$setting->col2()->field("mobilebanner")->label("Banner Images For Mobile")->type("gallery")->prop("aspect-ratio", 9200 / 15080)->prop("crop", true);

// $setting->col1()->field("banner1")->label("Banner Image 1")->type("image");
// $setting->col1()->field("banner2")->label("Banner Image 2")->type("image");
// $setting->col1()->field("banner3")->label("Banner Image 3")->type("image");

// $setting->col2()->field("bannerphone1")->label("Phone Banner 1")->type("image")->prop("aspect-ratio", 9200 / 15080)->prop("crop", true);
// $setting->col2()->field("bannerphone2")->label("Phone Banner 2")->type("image")->prop("aspect-ratio", 9200 / 15080)->prop("crop", true);
// $setting->col2()->field("bannerphone3")->label("Phone Banner 3")->type("image")->prop("aspect-ratio", 9200 / 15080)->prop("crop", true);

$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");
$setting->local()->field("bannertxt2")->label("Banner Text 2")->type("string");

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

$setting->local()->field("legacyh1")->label("Our Legacy Header")->type("string");

$setting->local()->field("securh1")->label("Our Commitment Header")->type("string");

$setting->local()->field("faqh")->label("FAQ Header")->type("string");
$setting->local()->field("faqp")->label("FAQ sub-header")->type("string");

$setting->local()->field("footerpages")->label("Footer Pages Header")->type("string");

$setting->local()->field("footeroffice")->label("Footer Office Header")->type("string");

$setting->local()->field("footersocial")->label("Footer Social Header")->type("string");

$setting->local()->field("footerfaq")->label("Footer FAQ Header")->type("string");

return $setting();
