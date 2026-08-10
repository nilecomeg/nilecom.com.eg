<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class CoursesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $courses = [
            [
                'image' => 'post-img1.jpg',
                'price' => '100',
                'en' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
                'ar' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
            ],
			[
                'image' => 'post-img2.jpg',
                'price' => '100',
                'en' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
                'ar' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
            ],
			[
                'image' => 'post-img3.jpg',
                'price' => '100',
                'en' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
                'ar' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
            ],
			[
                'image' => 'post-img4.jpg',
                'price' => '100',
                'en' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
                'ar' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
            ],
			[
                'image' => 'post-img5.jpg',
                'price' => '100',
                'en' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
                'ar' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
            ],
			[
                'image' => 'post-img6.jpg',
                'price' => '100',
                'en' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
                'ar' => ['name' => 'Course','slug' => 'Course',
                         'header' => 'Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit vamec.',
                         'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec volutpat nec purus eget porta. Aliquam ebendum erat. Donec dui eros, tincidunt at felis non, tristique aliquet ex. Aenean luctus, orci condimentum cursus, quam lorem vulputate ligula, ac pretium risus metus non est. Cras rutrum dolor in tortor ultrices, ullamcorper finibus magna sollicitudin. Vivamus sed massa sit amet diam porta dignissim at in lorem. In facilisis quis erat at tempus. Aliquam semper diam mollis mollis. Mauris dictum, ante ac interdum.'],
            ]
        ];
        foreach ($courses as $item) {
            Course::create($item);
        }
    }
}
