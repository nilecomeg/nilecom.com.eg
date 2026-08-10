<?php

namespace App\Imports;

use App\Factory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithoutIntelligentFormatting;
use Auth;

class LeadsImport implements ToModel
{
    //use WithoutIntelligentFormatting;
    /**
     * @param array $row
     *
     * @return User|null
     * ['image','logo','status','top','user_id','category_id','name','activities','contact','year','address','country','city','phone'
                            ,'employees','rating','url','sub1_id','sub2_id','sub3_id','sub4_id'];
     */
    public function model(array $row)
    {
        $blog = Factory::create([
                "image" => "1600x1280-HD-Wallpaper-061-t4oHCmb1u0.jpg",
                "logo" => "1177652-colorful-food-macro-green-yellow-coral-fabric-thread-color-material-textile-organ-close-up-macro-photography-invertebrate-t8qVD85riK.jpg",
                "id" => $row[0],
                "name" => $row[1],
                "contact" => $row[3],
                "year" => $row[5],
                "address" => $row[6] . $row[8],
                "city" => $row[10],
                "country_id" => $row[12],
                "postal" =>$row[13],
                "phone"=>$row[14], 
                "fax"=>$row[15], 
                "email"=>$row[16], 
                "website"=>$row[17], 
                "products"=>$row[18], 
                "activities"=>$row[20], 
                "employees"=>$row[22], 
                "imports"=>$row[23], 
                "exports"=>$row[24], 
                "purchase"=>$row[25], 
                "sales"=>$row[26], 
                "production"=>$row[27], 
                "capital"=>$row[28], 
                "user_id" => 1,
                "status" => 1,
        ]);
        return $blog;
    }
}