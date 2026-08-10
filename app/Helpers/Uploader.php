<?php

namespace App\Helpers;
use Illuminate\Support\Str;
use Spatie\Image\Image;

class Uploader
{
    public static function upload($file,$path)
    {
        $extension = $file->getClientOriginalExtension();

        $oldFileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        $fileName = $oldFileName .'-'. Str::random(10).'.'.$extension;

        Image::load($file->path())
                ->optimize()
                ->save($path.'/'. $fileName);

        //$file->move($path,$fileName);

        return $fileName;
    }
}