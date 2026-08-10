<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;
    protected $table = 'invoices';
    protected $fillable = ['date','student_id'];

    public function student()
    {
        return $this->belongsTo(User::class,'student_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class,'invoice_id');
    }

    public function cash()
    {
        return $this->hasMany(Transaction::class,'invoice_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class,'invoice_id');
    }
}
