<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            [
                'name' => 'admin',
            ],
            [
                'name' => 'editor',
            ],
            [
                'name' => 'modirator',
            ],
            [
                'name' => 'guest',
            ],
        ];
        foreach ($roles as $item) {
            $obj = Role::where('name', $item['name'])->first();
            if (!$obj) {
                Role::create($item);
            }
        }

        $admin = Role::where('name','admin')->first();
        $admin->givePermissionTo('tutors','courses','messages','users');

        $editor = Role::where('name','editor')->first();
        $editor->givePermissionTo('tutors','courses');

        $modirator = Role::where('name','modirator')->first();
        $modirator->givePermissionTo('messages');

        $guest = Role::where('name','guest')->first();
        $guest->givePermissionTo('guest');
    }

}
