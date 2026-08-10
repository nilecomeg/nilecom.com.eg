<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;
    protected $table = 'payment';
    protected $fillable = ['date','name','egp_amount','usd_amount','euro_amount','egp_paid',
                           'usd_paid','euro_paid','egp_balance','usd_balance','euro_balance',
                           'paid','student_id','invoice_id'];

    public function student()
    {
        return $this->belongsTo(User::class,'student_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class,'student_payment_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class,'invoice_id');
    }
}
