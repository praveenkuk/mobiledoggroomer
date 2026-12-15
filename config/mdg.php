<?php

return [
    // Public contact address, shown on the site and used for all admin notifications.
    'contact_email' => env('CONTACT_EMAIL', 'contact@mobiledoggroomer.co.uk'),

    // Where new claims, enquiries and contact-form messages are emailed.
    'notify_email' => env('NOTIFY_EMAIL', env('CONTACT_EMAIL', 'contact@mobiledoggroomer.co.uk')),

    // Google Search Console HTML-tag verification token (the content value only). Set GOOGLE_SITE_VERIFICATION in .env.
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),

    // Only needed while running `php artisan mdg:refresh-google`; remove from .env afterwards.
    'google_places_key' => env('GOOGLE_PLACES_API_KEY'),

    'site_name' => 'Mobile Dog Groomer UK',

    // Services an owner can tick on their listing.
    'services' => [
        'Full groom', 'Bath and brush', 'Puppy introduction groom', 'De-shedding treatment',
        'Hand stripping', 'Nail clipping', 'Teeth cleaning', 'Ear cleaning',
        'Flea and tick treatment', 'Senior dog grooming', 'Anxious dog friendly', 'Cat grooming',
    ],
];
