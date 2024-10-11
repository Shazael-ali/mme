<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("bannerimg")->label("Banner Image ")->type("image");

$setting->local()->field("statesSelect")->label("States Select Header")->type("string");
$setting->local()->field("branchesSelect")->label("Branches Select Header")->type("string");
$setting->local()->field("branchesResult")->label("Branches Result Header")->type("string");

$setting->local()->field("formHeader")->label("Form Header")->type("string");
$setting->local()->field("formP")->label("Form Text")->type("string");

$setting->col1()->field("formimg")->label("Form Image ")->type("image");

$setting->local()->field("defaultcity")->label("Default States Select")->type("string");
$setting->local()->field("defaultbranch")->label("Default Branch Select")->type("string");

return $setting();
