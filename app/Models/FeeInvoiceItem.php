<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FeeInvoiceItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['fee_invoice_id', 'fee_type', 'amount', 'month'];
}
