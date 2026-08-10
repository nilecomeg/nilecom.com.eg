<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(CoursesSeeder::class);
        $this->call(TutorsSeeder::class);
        //$this->call(PermissionsSeeder::class);
        //$this->call(RolesSeeder::class);
        //$this->call(UsersSeeder::class);
    }
}
