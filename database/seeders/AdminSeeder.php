<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@editfashion.com'],
            ['name' => 'Alex Morgan', 'password' => 'password', 'phone' => '+254 700 123 456', 'is_admin' => true]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Jamie Taylor', 'password' => 'password', 'phone' => '+254 712 345 678', 'is_admin' => false]
        );

        Address::firstOrCreate([
            'user_id' => $customer->id,
            'line1' => '24 Woodvale Road',
        ], [
            'label' => 'Home',
            'full_name' => 'Jamie Taylor',
            'phone' => '+254 712 345 678',
            'city' => 'Nairobi',
            'state' => 'Westlands',
            'postcode' => '00100',
            'country' => 'Kenya',
            'is_default' => true,
        ]);

        foreach ([
            ['Maya Lin', 'maya.lin@example.com'],
            ['Oliver Brooks', 'oliver.b@example.com'],
            ['Sophie Okafor', 'sophie.o@example.com'],
            ['Daniel Reed', 'daniel.reed@example.com'],
            ['Ella Hughes', 'ella.hughes@example.com'],
            ['Noah Patel', 'noah.patel@example.com'],
        ] as [$name, $email]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => 'password',
                'phone' => '+254 7' . rand(10, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                'is_admin' => false,
            ]);
        }
    }
}
