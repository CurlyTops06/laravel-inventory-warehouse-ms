<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        Role::create(['name' => 'Inventory Staff', 'guard_name' => 'web']);
        Role::create(['name' => 'Warehouse Staff', 'guard_name' => 'web']);
        Role::create(['name' => 'Purchasing Officer', 'guard_name' => 'web']);
        Role::create(['name' => 'Sales Staff', 'guard_name' => 'web']);
        Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        Role::create(['name' => 'Auditor', 'guard_name' => 'web']);
        Role::create(['name' => 'Warehouse Supervisor', 'guard_name' => 'web']);
    }
}
