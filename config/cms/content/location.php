<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("locaphone")->label("Branche Phone Number")->type("string");
$setting->col1()->field("locaemail")->label("Branche Email")->type("string");
$setting->col1()->field("city")->label("The City")->type("select")->prop('options', fn() => [

    ["value" => "#", "label" => "Choose the city"],
    ["value" => "beirut", "label" => "Beirut"],
    ["value" => "mount", "label" => "Mount Lebanon"],
    ["value" => "north", "label" => "North Governorate"],
    ["value" => "south", "label" => "South Governorate"],
    ["value" => "bekaa", "label" => "Bekaa"],
    ["value" => "nabatieh", "label" => "Nabatieh"],
    ["value" => "akkar", "label" => "Akkar"],
    ["value" => "baalbek", "label" => "Baalbek-Hermel"]

]);
$setting->col1()->field("brancheimg")->label("Branche Image")->type("image");

$setting->col2()->field("latitude")->label("Latitude lines")->type("string");
$setting->col2()->field("longitude")->label("Longitude lines")->type("string");

return $setting();

