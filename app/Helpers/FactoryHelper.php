<?php

namespace App\Helpers;

use App\Factory;
use App\CategoryFactory;
use App\FactoryCategory;
use Illuminate\Support\Str;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class FactoryHelper{
	
	public static function addFactory($request)
	{
        $avatar = $request->image;
        $avatar2 = $request->logo;
        $path = public_path('images/factories');
        $factory = Factory::create(RequestHelper::mergeTransAttrs($request));
        $categories = $request->categories;
            if($categories != null) {
                foreach($categories as $category){
                    $p_c1 = CategoryFactory::where('factory_id',$factory->id)->where('category_id',$category)->count();
                    $p_c2 = FactoryCategory::where('factory_id',$factory->id)->where('category_id',$category)->count();
                    if($p_c1 == 0 && $p_c2 == 0){
                        CategoryFactory::create([
                            'factory_id' => $factory->id,
                            'category_id' => $category,
                        ]);
                        FactoryCategory::create([
                            'factory_id' => $factory->id,
                            'category_id' => $category,
                        ]);
                    }
                }
            }
        if($factory){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                $logo = Uploader::upload($avatar2,$path);
                Factory::where('id',$factory->id)->update([
                    'image' => $image,
                    'logo' => $logo
                ]);
            }
            return ['data' => $factory];
        }       
    }

    public static function editFactory($request,$id)
	{		
		if($factory = Factory::find($id)) {
            $avatar = $request->image;
            $avatar2 = $request->logo;
            $path = public_path('images/factories');
            $factory->update(RequestHelper::mergeTransAttrs($request));
            CategoryFactory::where('factory_id',$id)->delete();
            FactoryCategory::where('factory_id',$id)->delete();
            $categories = $request->categories;
            if($categories != null) {
                foreach($categories as $category){
                    $p_c1 = CategoryFactory::where('factory_id',$factory->id)->where('category_id',$category)->count();
                    $p_c2 = FactoryCategory::where('factory_id',$factory->id)->where('category_id',$category)->count();
                    if($p_c1 == 0 && $p_c2 == 0){
                        CategoryFactory::create([
                            'factory_id' => $factory->id,
                            'category_id' => $category,
                        ]);
                        FactoryCategory::create([
                            'factory_id' => $factory->id,
                            'category_id' => $category,
                        ]);
                    }
                }
            }
            if($factory){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    $logo = Uploader::upload($avatar2,$path);
                    Factory::where('id',$factory->id)->update([
                        'image' => $image,
                        'logo' => $logo
                    ]);
                }
                return ['data' => $factory];
            }       
		}
    }
}