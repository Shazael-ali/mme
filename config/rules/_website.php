<?php 

return [
    // [
    //     "route" => "/default/content",
    //     "pattern" => "About",
    //     "defaults" => [
    //         "id" => "cms.contents.default.about",
    //     ],
    // ],
    // 'Contents/<id:.+>' => '/default/content',
    [
        "route" => "/default/content",
        "pattern" => "about-us",
        "defaults" => [
            "id" => "cms.contents.default.about",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "services",
        "defaults" => [
            "id" => "cms.contents.default.service",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "details-service",
        "defaults" => [
            "id" => "cms.contents.default.details-service",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "team",
        "defaults" => [
            "id" => "cms.contents.default.team",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "news",
        "defaults" => [
            "id" => "cms.contents.default.news",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "faq",
        "defaults" => [
            "type" => "faq",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "contact_us",
        "defaults" => [
            "id" => "cms.contents.default.contactus",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "details-event",
        "defaults" => [
            "id" => "cms.contents.default.event-details",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "details-locations/<state>",
        "defaults" => [
            "id" => "cms.contents.default.location-details",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "terms_and_condition",
        "defaults" => [
            "id" => "cms.contents.default.terms",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "privacy-policy",
        "defaults" => [
            "id" => "cms.contents.default.privacy",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "our_app",
        "defaults" => [
            "id" => "cms.contents.default.ourapp",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "terms_&_conditions_app",
        "defaults" => [
            "id" => "cms.contents.default.terms-app",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "privacy_policy_app",
        "defaults" => [
            "id" => "cms.contents.default.policy-app",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "join_us",
        "defaults" => [
            "id" => "cms.contents.default.join",
        ],
    ],
    [
        "route" => "/default/content",
        "pattern" => "job_description",
        "defaults" => [
            "id" => "cms.contents.default.job",
        ],
    ],
];
