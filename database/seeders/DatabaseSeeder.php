<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::getSchemaBuilder()->hasTable('users')) {
            $adminExists = DB::table('users')
                ->where('email', 'superadmin@gmail.com')
                ->exists();

            if (!$adminExists) {
                DB::table('users')->insert([
                    'name' => 'Super Admin',
                    'email' => 'superadmin@gmail.com',
                    'password' => Hash::make('superadmin123'),
                    'role' => 'superadmin',
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Insert company
            $companyId = DB::table('companies')->insertGetId([
                'name' => 'Demo Company',
                'slug' => 'demo-company',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert Admin
            DB::table('users')->insert([
                'name' => 'Admin User',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'company_id' => $companyId,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert Member
            DB::table('users')->insert([
                'name' => 'Member User',
                'email' => 'member@gmail.com',
                'password' => Hash::make('member123'),
                'role' => 'member',
                'company_id' => $companyId,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info('✅ Database seeded successfully!');
            $this->command->info('');
            $this->command->info('🔑 Default Login Credentials:');
            $this->command->info('   SuperAdmin: superadmin@gmail.com / superadmin123');
            $this->command->info('   Admin: admin@gmail.com / admin123');
            $this->command->info('   Member: member@gmail.com / member123');
        }
    }
}
