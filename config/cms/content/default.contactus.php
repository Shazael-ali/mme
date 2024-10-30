<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);

$setting->col1()->field("img")->label("Banner Image")->type("image");
$setting->local()->field("bannertext1")->label("Banner Text 1")->type("string");
$setting->local()->field("location")->label("Offices'locations ")->type("string");
$setting->col3()->field("localink")->label("Location Link")->type("string");

$setting->local()->field("headersec1")->label("Header of Section 1")->type("string");
$setting->local()->field("subhhsec1")->label("Sub Header Section 1")->type("string");

$setting->local()->field("addh")->label("Address Header")->type("string");
$setting->local()->field("contch")->label("Contact Us Header")->type("string");
$setting->local()->field("followh")->label("Follow Us Header")->type("string");

$setting->local()->field("visith")->label("Visit Section Header")->type("string");
$setting->local()->field("subvisitsec1")->label("Sub Header Visit Section")->type("string");

$setting->local()->field("call")->label("Call Us Header")->type("string");
$setting->local()->field("mail")->label("Mail Us Header")->type("string");

$setting->local()->field("nb")->label("Satisfied Customers Number")->type("string");
$setting->local()->field("cust")->label("Satisfied Customers Text")->type("string");
$setting->local()->field("faqcontacth3")->label("FAQ Section Header")->type("string");
$setting->local()->field("faqcontact")->label("FAQ Sub-Header")->type("string");

$setting->col2()->field("visitimg")->label("Visit Section Image")->type("image");
$setting->col2()->field("img1")->label("Satisfied Customers Image 1")->type("image");
$setting->col2()->field("img2")->label("Satisfied Customers Image 2")->type("image");
$setting->col2()->field("img3")->label("Satisfied Customers Image 3")->type("image");


$setting->col3()->field("phone")->label("Phone Number")->type("string");
$setting->col3()->field("email")->label("Email")->type("string");


$setting->col3()->field("insta")->label("Instagram Link")->type("string");
$setting->col3()->field("facebook")->label("Facebook Link")->type("string");
$setting->col3()->field("youtube")->label("Youtube Link")->type("string");
$setting->col3()->field("tiktok")->label("Tiktok Link")->type("string");


return $setting();
