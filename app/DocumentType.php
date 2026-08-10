<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentType extends Model 
{
    use SoftDeletes;
    protected $table = 'document_types';
    protected $fillable = ['name','icon'];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
    
}
