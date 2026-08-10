<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable,HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','image','role','mobile','bio','balance','facebook','twitter','phone','subscription','subscription_date',
        'instagram','linkedin','title','address','city','state','country_id','website','fax','company','business','products','verify'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function articles()
    {
        return $this->hasMany(Blog::class);
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }
    
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    
    public function payments()
    {
        return $this->hasMany(Payment::class,'student_id');
    }
}
