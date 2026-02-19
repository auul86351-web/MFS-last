<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Create Seller
User::updateOrCreate(
    ['email' => 'seller@mfs.com'],
    [
        'name' => 'Seller Test',
        'password' => Hash::make('password123'),
        'account_type' => 'merchant'
    ]
);

// Create Supplier
User::updateOrCreate(
    ['email' => 'supplier@mfs.com'],
    [
        'name' => 'Supplier Test',
        'password' => Hash::make('password123'),
        'account_type' => 'vendor'
    ]
);

echo "Users created successfully!\n";
