<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->col1()->field("locaphone")->label("Branche Phone Number")->type("string");
$setting->col1()->field("locaemail")->label("Branche Email")->type("string");
$setting->col1()->field("city")->label("The City")->type("select")->prop('options', fn() => [

    ["value" => "akkar", "label" => "Akkar"],
    ["value" => "aley", "label" => "Aley"],
    ["value" => "baabda", "label" => "Baabda"],
    ["value" => "baalbek", "label" => "Baalbek"],
    ["value" => "batroun", "label" => "Batroun"],
    ["value" => "beirut", "label" => "Beirut"],
    ["value" => "bentjbeil", "label" => "Bint Jbeil"],
    ["value" => "bsherri", "label" => "Bsherri"],
    ["value" => "shouf", "label" => "Chouf"],
    ["value" => "danniye", "label" => "danniye"],
    ["value" => "hasbaya", "label" => "Hasbaya"],
    ["value" => "hermel", "label" => "Hermel"],
    ["value" => "jezzeine", "label" => "Jezzine"],
    ["value" => "jbeil", "label" => "Jbeil"],
    ["value" => "keserwein", "label" => "Keserwein"],
    ["value" => "koura", "label" => "Koura"],
    ["value" => "marjeyoun", "label" => "Marjayoun"],
    ["value" => "maten", "label" => "Matn"],
    ["value" => "minyeh", "label" => "Minyeh"],
    ["value" => "nabatieh", "label" => "Nabatieh"],
    ["value" => "rashaya", "label" => "Rashaya"],
    ["value" => "saida", "label" => "Saida"],
    ["value" => "tripoli", "label" => "Tripoli"],
    ["value" => "tyre", "label" => "Tyre"],
    ["value" => "west-bekaa", "label" => "West-bekaa"],
    ["value" => "zahleh", "label" => "Zahleh"],
    ["value" => "zgharta", "label" => "Zgharta"]

]);
$setting->col1()->field("brancheimg")->label("Branche Image")->type("image")->prop("aspect-ratio", 16200 / 9080)
->prop("crop", true);

$setting->col2()->field("latitude")->label("Latitude lines")->type("string");
$setting->col2()->field("longitude")->label("Longitude lines")->type("string");
$setting->col2()->field("link")->label("Loncations Link")->type("string");

$setting->local()->field("note")->label("Note")->type("text");
return $setting();

