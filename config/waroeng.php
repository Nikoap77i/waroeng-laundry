<?php

return [
    'whatsapp_number' => env('WHATSAPP_NUMBER', '6281234567890'),
    'address' => env('WAROENG_ADDRESS', 'Jl. Sepat Lidah Kulon No.214, Lidah Kulon, Kec. Lakarsantri, Kota Surabaya, Jawa Timur 60213'),
    'maps_url' => env('WAROENG_MAPS_URL', 'https://maps.app.goo.gl/nD5oP8f7Pca4GASm9'),
    'maps_embed_url' => env('WAROENG_MAPS_EMBED_URL', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.33927601611637!2d112.65428744801486!3d-7.305671574691002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fd3980fce323%3A0xb446ee8b5a88007d!2sWaroeng%20Laundry!5e0!3m2!1sid!2sid!4v1798456655870!5m2!1sid!2sid'),

    'social' => [
        'instagram' => env('SOCIAL_INSTAGRAM_URL', 'https://instagram.com'),
        'facebook' => env('SOCIAL_FACEBOOK_URL', 'https://facebook.com'),
        'tiktok' => env('SOCIAL_TIKTOK_URL', 'https://tiktok.com'),
    ],

    'arrival_tolerance_minutes' => 5,

    'opening_hours' => [
        'weekday' => [
            'open' => '06:30',
            'close' => '22:00',
            'label' => 'Senin–Kamis 06.30–22.00',
        ],
        'weekend' => [
            'open' => '06:30',
            'close' => '22:30',
            'label' => 'Jumat–Minggu 06.30–22.30',
        ],
    ],

    'time_slots' => [
        'pagi' => [
            'label' => 'Pagi',
            'order' => 1,
            'start' => '06:30',
            'end_weekday' => '11:00',
            'end_weekend' => '11:00',
        ],
        'siang' => [
            'label' => 'Siang',
            'order' => 2,
            'start' => '11:00',
            'end_weekday' => '15:00',
            'end_weekend' => '15:00',
        ],
        'sore' => [
            'label' => 'Sore',
            'order' => 3,
            'start' => '15:00',
            'end_weekday' => '18:00',
            'end_weekend' => '18:00',
        ],
        'malam' => [
            'label' => 'Malam',
            'order' => 4,
            'start' => '18:00',
            'end_weekday' => '22:00',
            'end_weekend' => '22:30',
        ],
    ],

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin Waroeng Laundry'),
        'email' => env('ADMIN_EMAIL', 'admin@waroenglaundry.test'),
        'password' => env('ADMIN_PASSWORD', 'password123'),
    ],
];
