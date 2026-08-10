<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model 
{
    use SoftDeletes;
    protected $table = 'documents';
    protected $fillable = ['file','type_id','child_id'];

    public function child()
    {
        return $this->belongsTo(Children::class,'child_id');
    }
    
    public function type()
    {
        return $this->belongsTo(DocumentType::class,'type_id');
    }
    
}
