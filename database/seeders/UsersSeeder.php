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
        if(!User::where('email','admin@remply.online')->first())
        {
            $admin = User::create( [
                'name' => 'admin' ,
                'email' => 'admin@remply.online' ,
                'password' => Hash::make( 'password' ) ,
                'role' => 'admin' ,
            ] );
            $admin->assignRole('admin');
        }

        if(!User::where('email','user@remply.online')->first())
        {
            $user = User::create( [
                'name' => 'user' ,
                'email' => 'user@remply.online' ,
                'password' => Hash::make( 'password' ) ,
                'role' => 'guest' ,
            ] );
            $user->assignRole('guest');
        }
    }
}
