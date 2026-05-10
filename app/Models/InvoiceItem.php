<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;
    protected $fillable = ['invoice_id', 'code', 'description', 'quantity', 'unit_cost', 'total_cost', 'consumer_tc'];

    // Define the inverse relationship
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
