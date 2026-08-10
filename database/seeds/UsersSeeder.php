<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(!User::where('email','admin@slab.net')->first())
        {
            $admin = User::create( [
                'name' => 'admin' ,
                'email' => 'admin@slab.net' ,
                'password' => Hash::make( 'password' ) ,
                'role' => 'admin' ,
            ] );
            //$admin->assignRole('admin');
        }

        if(!User::where('email','user@slab.net')->first())
        {
            $user = User::create( [
                'name' => 'user' ,
                'email' => 'user@slab.net' ,
                'password' => Hash::make( 'password' ) ,
                'role' => 'guest' ,
            ] );
            //$user->assignRole('guest');
        }
    }
}
