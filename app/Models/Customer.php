<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $guarded = ['id'];

    public function piutang(): int
    {
        return (int) Invoice::where('customer_id', $this->id)->sum('sisa_piutang');
    }
}
