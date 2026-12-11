<?php

return [
    // Public contact address, shown on the site and used for all admin notifications.
    'contact_email' => env('CONTACT_EMAIL', 'contact@mobiledoggroomer.co.uk'),

    // Where new claims, enquiries and contact-form messages are emailed.
    'notify_email' => env('NOTIFY_EMAIL', env('CONTACT_EMAIL', 'contact@mobiledoggroomer.co.uk')),

    'site_name' => 'Mobile Dog Groomer UK',

    // Services an owner can tick on their listing.
    'services' => [
        'Full groom', 'Bath and brush', 'Puppy introduction groom', 'De-shedding treatment',
        'Hand stripping', 'Nail clipping', 'Teeth cleaning', 'Ear cleaning',
        'Flea and tick treatment', 'Senior dog grooming', 'Anxious dog friendly', 'Cat grooming',
    ],
];
