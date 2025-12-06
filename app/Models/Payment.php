<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['student_id','type','montant','recu_number','paid_at','school_year_id'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
