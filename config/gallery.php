<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Password
    |--------------------------------------------------------------------------
    |
    | The single password used to enter the admin area. Members enter as
    | guests and do not need a password.
    |
    */
    'admin_password' => env('GALLERY_ADMIN_PASSWORD', 'admin#123445'),

    /*
    |--------------------------------------------------------------------------
    | School Information
    |--------------------------------------------------------------------------
    */
    'school' => [
        'name' => 'SMK TI Dwiguna',
        'tagline' => 'Galeri kegiatan, fasilitas, dan momen terbaik sekolah.',
        'address' => 'SMK TI Dwiguna',
        'maps_embed_url' => env(
            'GALLERY_MAPS_EMBED_URL',
            'https://maps.google.com/maps?q=SMK%20TI%20Dwiguna&z=16&output=embed',
        ),
        'maps_link' => env(
            'GALLERY_MAPS_LINK',
            'https://www.google.com/maps/search/?api=1&query=SMK%20TI%20Dwiguna',
        ),
    ],
];
