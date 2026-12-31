<?php

namespace App\Console\Commands;

use App\Models\WhatsappSetting;
use App\Models\Student;
use App\Services\WhatsappService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendFeeReminders extends Command
{
    protected $signature = 'whatsapp:fee-reminders {--days=3 : Send reminders N days before due date}';
    protected $description = 'Send WhatsApp fee reminders to parents (only for schools with API configured)';

    public function handle()
    {
        $days = (int) $this->option('days');
        $targetDate = now()->addDays($days)->toDateString();

        // Get schools with API enabled
        $schools = WhatsappSetting::where('enabled', true)
            ->whereNotNull('phone_number_id')
            ->whereNotNull('access_token')
            ->get();

        if ($schools->isEmpty()) {
            $this->info('No schools have WhatsApp API configured.');
            return 0;
        }

        foreach ($schools as $settings) {
            $school = $settings->school;
            if (! $school) continue;

            $this->info("Processing: {$school->name}");

            // Find pending fee invoices due on target date
            $pendingFees = DB::table('fee_invoices')
                ->join('students', 'fee_invoices.student_id', '=', 'students.id')
                ->leftJoin('class_models', 'students.class_id', '=', 'class_models.id')
                ->where('fee_invoices.school_id', $school->id)
                ->where('fee_invoices.status', 'unpaid')
                ->whereDate('fee_invoices.due_date', $targetDate)
                ->select(
                    'students.name as student_name',
                    'students.guardian_phone',
                    'students.phone as student_phone',
                    'class_models.name as class_name',
                    'fee_invoices.total_amount',
                    'fee_invoices.due_date'
                )
                ->get();

            if ($pendingFees->isEmpty()) {
                $this->info("  No pending fees due on {$targetDate}");
                continue;
            }

            $wa = new WhatsappService($school->id);
            $sent = 0;

            foreach ($pendingFees as $fee) {
                $phone = $fee->guardian_phone ?: $fee->student_phone;
                if (! $phone) continue;

                $message = WhatsappService::feeReminderMessage(
                    $school->name,
                    $fee->student_name,
                    $fee->class_name ?? 'N/A',
                    number_format($fee->total_amount, 2),
                    date('d M Y', strtotime($fee->due_date))
                );

                if ($wa->sendText($phone, $message, 'fee_reminder', $fee->student_name)) {
                    $sent++;
                }

                // Rate limit: 1 message per second
                usleep(1000000);
            }

            $this->info("  Sent {$sent}/{$pendingFees->count()} reminders");
        }

        return 0;
    }
}
