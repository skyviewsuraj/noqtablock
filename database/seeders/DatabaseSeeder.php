<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Default Branch
        $branch = Branch::create([
            'name' => 'Riyadh Main Factory',
            'name_ar' => 'مصنع الرياض الرئيسي',
            'vat_number' => '300012345600003',
            'cr_number' => '1010123456'
        ]);

        // Create Admin User
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@blockfactory.com',
            'password' => Hash::make('password'),
            'branch_id' => $branch->id,
            // Assuming you add a 'role' column later or use Spatie Permissions.
        ]);
        
        // Create Sales User
        User::create([
            'name' => 'Sales Representative',
            'email' => 'sales@blockfactory.com',
            'password' => Hash::make('password'),
            'branch_id' => $branch->id,
        ]);
    }
}
