<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FeeInvoice extends Model
{
    protected $fillable = ['invoice_no','student_id','academic_session_id','total_amount','discount','paid_amount','status','due_date','remarks'];
    protected function casts(): array { return ['due_date' => 'date', 'total_amount' => 'decimal:2', 'paid_amount' => 'decimal:2']; }
    public function student() { return $this->belongsTo(Student::class); }
    public function items() { return $this->hasMany(FeeInvoiceItem::class); }
    public function payments() { return $this->hasMany(FeePayment::class); }
}
