<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'sales_invoices';

    protected $guarded = ['id'];

    protected $casts = ['tanggal_faktur' => 'date', 'tanggal_jatuh_tempo' => 'date'];

    public function details()
    {
        return $this->hasMany(Detail::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
