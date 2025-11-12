<?php
return [
    // App base
    'app_name' => 'My MVC App',
    'base_url' => 'http://localhost/restaurant/',
    'base_path' => 'C:/xampp/htdocs/restaurant/',
    'encryption_key' => 'FFKLlb3lyaWq',
    'layout' => 'default',
    'per_page' => '10',
    'default_country' => 'IN',
    
    // DB details
    'db_host' => 'localhost',
    'db_user' => 'root',
    'db_password' => '',
    'db_name' => 'restaurant1',
    'db_port' => '3306',
    'db_charset' => 'utf8mb4',
    'db_prefix' => 'app_',
    
    // Contact details
    'support_email' => 'support.myapp@gmail.com',
    'contact_email' => 'contact.myapp@gmail.com',
    'contact_name' => 'My Restaurant App',

    // static data
    'user_status_data'=> [
        1 => [
            'class'=> 'success',
            'text'=>'Active'
        ],
        2 => [
            'class'=> 'secondary',
            'text'=> 'Inactive'
        ],
        3 => [
            'class'=> 'danger',
            'text'=> 'Deleted'
        ],
        4 => [
            'class'=> 'warning text-dark',
            'text'=> 'Unverified'
        ]
    ],
    'user_role_data'=> [
        1=> 'Admin',
        2=> 'Staff',
        3=> 'User'
    ]
];