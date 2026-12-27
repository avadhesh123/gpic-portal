<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $fillable = ['receipt_no','fee_invoice_id','student_id','amount','payment_mode','transaction_ref','received_by','payment_date','remarks'];
    protected function casts(): array { return ['payment_date' => 'date', 'amount' => 'decimal:2']; }
    public function student() { return $this->belongsTo(Student::class); }
    public function invoice() { return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id'); }
    public function receivedBy() { return $this->belongsTo(User::class, 'received_by'); }
}
