<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            OrderSeeder::class,
            ContactSeeder::class,
            ReviewSeeder::class,
            WishlistSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('  E-Commerce Database Seeding Complete!');
        $this->command->info('========================================');
        $this->command->info('');
        $this->command->info('Admin Account:');
        $this->command->info('  Email: admin@ecommerce.com');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('User Account:');
        $this->command->info('  Email: user@ecommerce.com');
        $this->command->info('  Password: password');
        $this->command->info('');
    }
}
