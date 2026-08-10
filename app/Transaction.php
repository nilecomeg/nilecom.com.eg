<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;
    protected $table = 'transactions';
    protected $fillable = ['date','egp_amount','usd_amount','euro_amount','egp_paid','usd_paid',
                           'euro_paid','egp_balance','usd_balance','euro_balance','student_id',
                            'student_payment_id','invoice_id'];

    public function student()
    {
        return $this->belongsTo(User::class,'student_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class,'invoice_id');
    }

    public function studentPayment()
    {
        return $this->belongsTo(Payment::class,'student_payment_id');
    }
}
