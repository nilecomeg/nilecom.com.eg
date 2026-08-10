<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Children extends Model
{
    use SoftDeletes;
    protected $table = 'children';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'class','grade','phone','parent_id','image','class_id'
    ];
    
    public function parents()
    {
        return $this->belongsTo(User::class,'parent_id');
    }
    
    public function classes()
    {
        return $this->belongsTo(Classes::class,'class_id');
    }
    
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
