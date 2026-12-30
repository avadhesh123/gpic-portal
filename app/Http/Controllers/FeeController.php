<?php
namespace App\Http\Controllers;

use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\AcademicSession;
use App\Models\TransportStop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $query = FeeInvoice::with(['student', 'student.class'])
            ->whereHas('student', fn($q) => $q->where('school_id', $schoolId));

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('student', fn($q) => $q->where('name', 'ilike', "%{$s}%")->orWhere('admission_no', 'ilike', "%{$s}%"));
        }

        $invoices = $query->orderByDesc('created_at')->paginate(30);
        $totalDue = FeeInvoice::whereHas('student', fn($q) => $q->where('school_id', $schoolId))
            ->where('status', '!=', 'paid')
            ->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as due')
            ->value('due');

        return view('fees.index', compact('invoices', 'totalDue'));
    }

    public function create()
    {
        $schoolId = session('school_id');
        $students = Student::with(['class', 'transportStop'])->where('school_id', $schoolId)->where('status', 'active')->orderBy('name')->get();
        return view('fees.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date',
        ]);

        $schoolId = session('school_id');
        $sessionId = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->value('id') ?? 1;
        $student = Student::findOrFail($request->student_id);

        $items = [['name' => 'Monthly Fee', 'amount' => $request->amount]];
        $totalAmount = $request->amount;

        // Auto-add transport fee if student has transport assigned
        if ($student->transport_stop_id) {
            $stop = TransportStop::find($student->transport_stop_id);
            if ($stop) {
                $items[] = ['name' => 'Transport - ' . $stop->stop_name, 'amount' => $stop->monthly_fee];
                $totalAmount += $stop->monthly_fee;
            }
        }

        $invoice = FeeInvoice::create([
            'student_id' => $student->id,
            'academic_session_id' => $sessionId,
            'invoice_no' => 'INV-' . date('Ymd') . '-' . str_pad((FeeInvoice::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'due_date' => $request->due_date,
            'status' => 'unpaid',
        ]);

        foreach ($items as $item) {
            DB::table('fee_invoice_items')->insert([
                'fee_invoice_id' => $invoice->id,
                'fee_type' => $item['name'],
                'amount' => $item['amount'],
                'month' => $request->month ?? date('F'),
            ]);
        }

        return redirect()->route('fees.index')->with('success', "Invoice created for {$student->name} — ₹" . number_format($totalAmount) . (count($items) > 1 ? ' (incl. transport)' : '') . '!');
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
            'receipt_no' => 'REC-' . date('Ymd') . '-' . str_pad((FeePayment::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
            'received_by' => auth()->id(),
        ]);

        $invoice->paid_amount += $amount;
        $invoice->status = $invoice->paid_amount >= $invoice->total_amount ? 'paid' : 'partial';
        $invoice->save();

        return back()->with('success', "₹{$amount} payment recorded!");
    }

    // ── BULK INVOICE: Generate for whole class ──
    public function bulkCreate()
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();
        return view('fees.bulk', compact('classes'));
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date',
        ]);

        $schoolId = session('school_id');
        $sessionId = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->value('id') ?? 1;

        $query = Student::where('school_id', $schoolId)
            ->where('class_id', $request->class_id)
            ->where('status', 'active');

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        $students = $query->get();

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No active students found in this class/section.');
        }

        $baseTotal = $request->amount;
        $count = 0;

        foreach ($students as $student) {
            $totalAmount = $baseTotal;
            $items = [['name' => 'Monthly Fee', 'amount' => $request->amount]];

            // Auto-add transport fee if student has transport assigned
            if ($student->transport_stop_id) {
                $stop = TransportStop::find($student->transport_stop_id);
                if ($stop) {
                    $items[] = ['name' => 'Transport - ' . $stop->stop_name, 'amount' => $stop->monthly_fee];
                    $totalAmount += $stop->monthly_fee;
                }
            }

            $invoice = FeeInvoice::create([
                'student_id' => $student->id,
                'academic_session_id' => $sessionId,
                'invoice_no' => 'INV-' . date('Ymd') . '-' . str_pad((FeeInvoice::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'due_date' => $request->due_date ?? now()->addDays(30),
                'status' => 'unpaid',
            ]);

            foreach ($items as $item) {
                DB::table('fee_invoice_items')->insert([
                    'fee_invoice_id' => $invoice->id,
                    'fee_type' => $item['name'],
                    'amount' => $item['amount'],
                    'month' => $request->month ?? date('F'),
                ]);
            }
            $count++;
        }

        return redirect()->route('fees.index')->with('success', "Invoices generated for {$count} students!");
    }

    // ── DUES REPORT ──
    public function duesReport(Request $request)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();

        $query = Student::with(['class', 'section', 'feeInvoices'])
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->whereHas('feeInvoices', fn($q) => $q->where('status', '!=', 'paid'));

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->orderBy('name')->paginate(50);

        return view('fees.dues', compact('students', 'classes'));
    }
}
