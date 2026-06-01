<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Single Super Admin Identity
    |--------------------------------------------------------------------------
    |
    | Exactly one platform super admin account is allowed (see User model hooks).
    | Provision manually / via seeder; registration never creates super_admin.
    |
    */
    'super_admin_email' => strtolower(trim((string) env('SUPER_ADMIN_EMAIL', 'founder@imamarket.com'))),

    'stall_categories' => [
        'Fashion & Apparel',
        'Ethnic Wear',
        'Footwear',
        'Electronics',
        'Beauty & Personal Care',
        'Accessories',
        'Sports & Fitness',
        'Home & Lifestyle',
    ],

    'default_commission_rate' => 10,

    'seller_order_statuses' => [
        'pending'   => 'Awaiting Seller',
        'accepted'  => 'Accepted',
        'rejected'  => 'Rejected',
        'packed'    => 'Packed',
        'shipped'   => 'Shipped',
        'delivered' => 'Delivered',
    ],
];
