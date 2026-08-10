<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            [
                'name' => 'tutors',
            ],
            [
                'name' => 'courses',
            ],
            [
                'name' => 'messages',
            ],
            [
                'name' => 'users',
            ],
            [
                'name' => 'guest',
            ],
        ];
        foreach ($permissions as $item) {
            $obj = Permission::where('name', $item['name'])->first();
            if (!$obj) {
                Permission::create($item);
            }
        }
    }

}
