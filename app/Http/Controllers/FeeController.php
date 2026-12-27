<?php
namespace App\Http\Controllers;

use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $query = FeeInvoice::with(['student', 'student.class']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('student', fn($q) => $q->where('name', 'ilike', "%{$s}%")->orWhere('admission_no', 'ilike', "%{$s}%"));
        }

        $invoices = $query->orderByDesc('created_at')->paginate(30);
        $totalDue = FeeInvoice::where('status', '!=', 'paid')->selectRaw('SUM(total_amount - paid_amount) as due')->value('due') ?? 0;

        return view('fees.index', compact('invoices', 'totalDue'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->orderBy('name')->get();
        return view('fees.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        $totalAmount = collect($request->items)->sum('amount');
        $sessionId = \App\Models\AcademicSession::where('is_current', true)->value('id') ?? 1;

        $invoice = FeeInvoice::create([
            'student_id' => $request->student_id,
            'academic_session_id' => $sessionId,
            'invoice_no' => 'INV-' . date('Ymd') . '-' . str_pad(FeeInvoice::count() + 1, 4, '0', STR_PAD_LEFT),
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'due_date' => $request->due_date ?? now()->addDays(30),
            'status' => 'unpaid',
        ]);

        foreach ($request->items as $item) {
            DB::table('fee_invoice_items')->insert([
                'fee_invoice_id' => $invoice->id,
                'fee_type' => $item['name'],
                'amount' => $item['amount'],
                'month' => $request->month ?? date('F'),
            ]);
        }

        return redirect()->route('fees.index')->with('success', 'Fee invoice created!');
    }

    public function collectPayment(Request $request, FeeInvoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_mode' => 'required|string',
        ]);

        $remaining = $invoice->total_amount - $invoice->paid_amount;
        $amount = min($request->amount, $remaining);

        FeePayment::create([
            'fee_invoice_id' => $invoice->id,
            'student_id' => $invoice->student_id,
            'amount' => $amount,
            'payment_date' => now(),
            'payment_mode' => $request->payment_mode,
            'receipt_no' => 'REC-' . date('Ymd') . '-' . str_pad(FeePayment::count() + 1, 4, '0', STR_PAD_LEFT),
            'received_by' => auth()->id(),
        ]);

        $invoice->paid_amount += $amount;
        $invoice->status = $invoice->paid_amount >= $invoice->total_amount ? 'paid' : 'partial';
        $invoice->save();

        return back()->with('success', "₹{$amount} payment recorded!");
    }
}
