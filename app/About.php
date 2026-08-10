<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;

class About extends Model 
{
    use Translatable;
    protected $table = 'about';
    protected $fillable = ['image','registration','report','taxes','mobile','email','facebook','instagram'
    ,'twitter','linkedin','youtube','address','about','policy','terms','ability','advertise','customization',
    'reach','target','newsletter','footer','header','description','corporate','gst'];
    
    public $translatedAttributes = ['title','content','tax','shipping','address','overview','objectives','structure','benefits','admission','graduation','accreditation'];
    public $translationForeignKey = 'about_id';

    public function translations()
    {
        return $this->hasMany(AboutTranslation::class,'about_id');
    }
    
}
