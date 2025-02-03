<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("bannerimg")->label("Banner Image")->type("image");
$setting->local()->field("bannertxt1")->label("Banner Text 1")->type("string");

$setting->local()->field("apply")->label("Apply Now Button")->type("string");
$setting->local()->field("back")->label("Back Navigation Text")->type("string");

$setting->local()->field("jobTitle")->label("Job Title")->type("string");
$setting->local()->field("description")->label("Description")->type("string");
$setting->local()->field("summary")->label("Job Summary")->type("string");
$setting->local()->field("key")->label("Key Responsibilities")->type("string");
$setting->local()->field("qualifi")->label("Qualifications")->type("string");
$setting->local()->field("prefer")->label("Preferred Qualifications")->type("string");

$setting->local()->field("formHeader")->label("Form Section Header")->type("string");
$setting->local()->field("formText")->label("Form Section Text")->type("string");
$setting->local()->field("submit")->label("Submit Button")->type("string");

return $setting();