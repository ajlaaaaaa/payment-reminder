<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payment;
use App\Models\Setting;
use App\Mail\PaymentReminderMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendPaymentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:payment-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for upcoming payments based on reminder setting';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get reminder days from settings table
        $reminderSetting = Setting::where('name', 'reminder')->first();
        $daysBefore = $reminderSetting ? (int) $reminderSetting->value : 1;

        // Calculate the target due date to remind
        $targetDate = Carbon::now()->addDays($daysBefore)->format('Y-m-d');

        // Get payments due on the target date with reminder turned on and not yet sent
        $payments = Payment::where('reminder_on', 1)
            ->whereDate('due_date', $targetDate)
            ->where('reminder_sent', false)
            ->get();

        foreach ($payments as $payment) {
            // Send email
            Mail::to('ajlaanadirahrazak@gmail.com')->send(new PaymentReminderMail($payment));

            // Mark as reminder sent
            $payment->reminder_sent = true;
            $payment->save();

            $this->info("Reminder sent for payment ID: {$payment->id}");
        }

        $this->info('Payment reminders processing completed.');
    }
}
