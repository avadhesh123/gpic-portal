<?php

namespace App\Http\Controllers;

use App\Models\WhatsappSetting;
use App\Models\WhatsappLog;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    /**
     * WhatsApp Settings page (Admin only)
     */
    public function settings()
    {
        $schoolId = session('school_id');
        $settings = WhatsappSetting::forSchool($schoolId);

        // Recent logs
        $logs = WhatsappLog::where('school_id', $schoolId)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        // Stats
        $stats = [
            'total' => WhatsappLog::where('school_id', $schoolId)->count(),
            'api' => WhatsappLog::where('school_id', $schoolId)->where('method', 'api')->count(),
            'wame' => WhatsappLog::where('school_id', $schoolId)->where('method', 'wame')->count(),
            'this_month' => WhatsappLog::where('school_id', $schoolId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return view('whatsapp.settings', compact('settings', 'logs', 'stats'));
    }

    /**
     * Save WhatsApp settings
     */
    public function saveSettings(Request $request)
    {
        $request->validate([
            'phone_number_id' => 'nullable|string|max:50',
            'access_token' => 'nullable|string|max:500',
            'business_phone' => 'nullable|string|max:15',
        ]);

        $schoolId = session('school_id');
        $settings = WhatsappSetting::forSchool($schoolId);

        $settings->update([
            'enabled' => $request->boolean('enabled'),
            'phone_number_id' => $request->phone_number_id,
            'access_token' => $request->access_token,
            'business_phone' => $request->business_phone,
        ]);

        return back()->with('success', 'WhatsApp settings saved successfully.');
    }

    /**
     * Test WhatsApp API connection
     */
    public function testApi(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $schoolId = session('school_id');
        $wa = new WhatsappService($schoolId);

        if (! $wa->hasApi()) {
            return back()->with('error', 'Please configure and enable WhatsApp API first.');
        }

        $success = $wa->sendText(
            $request->phone,
            "Test message from your school portal. WhatsApp API is working!",
            'test',
            'Test'
        );

        return back()->with($success ? 'success' : 'error',
            $success ? 'Test message sent successfully!' : 'Failed to send. Please check your Phone Number ID and Access Token.');
    }

    /**
     * Send WhatsApp to a single parent (fee reminder)
     */
    public function sendFeeReminder(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'student_name' => 'required|string',
            'class' => 'required|string',
            'amount' => 'required|string',
            'due_date' => 'required|string',
        ]);

        $schoolId = session('school_id');
        $school = \App\Models\School::find($schoolId);
        $wa = new WhatsappService($schoolId);

        $message = WhatsappService::feeReminderMessage(
            $school->name, $request->student_name, $request->class,
            $request->amount, $request->due_date
        );

        if ($wa->hasApi()) {
            $success = $wa->sendText($request->phone, $message, 'fee_reminder', $request->student_name);
            return back()->with($success ? 'success' : 'error',
                $success ? 'Fee reminder sent via WhatsApp.' : 'Failed to send. Try using the WhatsApp link.');
        }

        // Fallback: log and return wa.me link
        WhatsappLog::create([
            'school_id' => $schoolId, 'type' => 'fee_reminder',
            'recipient_phone' => $request->phone, 'recipient_name' => $request->student_name,
            'method' => 'wame', 'status' => 'sent', 'message_body' => $message,
        ]);

        return response()->json(['wame_link' => WhatsappService::wameLink($request->phone, $message)]);
    }

    /**
     * Send notice via WhatsApp (single or bulk)
     */
    public function sendNotice(Request $request)
    {
        $request->validate([
            'notice_id' => 'required|exists:notices,id',
            'phones' => 'required|array',
            'phones.*.phone' => 'required|string',
            'phones.*.name' => 'required|string',
        ]);

        $schoolId = session('school_id');
        $school = \App\Models\School::find($schoolId);
        $notice = \App\Models\Notice::findOrFail($request->notice_id);
        $wa = new WhatsappService($schoolId);

        $message = WhatsappService::noticeMessage($school->name, $notice->title, $notice->content);

        $sent = 0;
        $links = [];

        foreach ($request->phones as $recipient) {
            if ($wa->hasApi()) {
                if ($wa->sendText($recipient['phone'], $message, 'notice', $recipient['name'])) {
                    $sent++;
                }
            } else {
                WhatsappLog::create([
                    'school_id' => $schoolId, 'type' => 'notice',
                    'recipient_phone' => $recipient['phone'], 'recipient_name' => $recipient['name'],
                    'method' => 'wame', 'status' => 'sent', 'message_body' => $message,
                ]);
                $links[] = [
                    'name' => $recipient['name'],
                    'link' => WhatsappService::wameLink($recipient['phone'], $message),
                ];
            }
        }

        if ($wa->hasApi()) {
            return back()->with('success', "{$sent} WhatsApp messages sent.");
        }

        return response()->json(['wame_links' => $links]);
    }
}
