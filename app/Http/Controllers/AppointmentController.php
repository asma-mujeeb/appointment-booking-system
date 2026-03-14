<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Mail\BookingCreatedMail;
use App\Mail\BookingApprovedMail;
use App\Mail\BookingRejectedMail;
use App\Services\SmsService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    protected SmsService $sms;
    protected PaymentService $payment;

    public function __construct(SmsService $sms, PaymentService $payment)
    {
        $this->sms = $sms;
        $this->payment = $payment;
    }

    /**
     * Customer books a slot – double-booking prevention via DB transaction + lock.
     */
    public function store(Request $request)
    {
        $request->validate([
            'slot_id'    => 'required|exists:availability_slots,id',
            'service_id' => 'required|exists:services,id',
            'notes'      => 'nullable|string|max:500',
        ]);

        $appointment = DB::transaction(function () use ($request) {
            // Lock the slot row to prevent race conditions
            $slot = AvailabilitySlot::lockForUpdate()->findOrFail($request->slot_id);

            if ($slot->is_booked) {
                throw new \Exception('This slot has just been booked. Please choose another.');
            }

            $slot->update(['is_booked' => true]);

            return Appointment::create([
                'customer_id' => Auth::id(),
                'provider_id' => $slot->provider_id,
                'service_id'  => $request->service_id,
                'slot_id'     => $slot->id,
                'date'        => $slot->date,
                'start_time'  => $slot->start_time,
                'end_time'    => $slot->end_time,
                'notes'       => $request->notes,
                'status'      => 'pending',
            ]);
        });

        // Send emails (queued)
        Mail::to(Auth::user()->email)
            ->queue(new BookingCreatedMail($appointment, 'customer'));
        Mail::to($appointment->provider->user->email)
            ->queue(new BookingCreatedMail($appointment, 'provider'));

        // SMS mock
        $this->sms->send(Auth::user()->phone,
            "Booking confirmed! Your appointment on {$appointment->date->format('M d, Y')} at {$appointment->start_time} is pending approval.");

        return redirect()->route('customer.history')
            ->with('success', 'Appointment booked! Awaiting provider approval.');
    }

    /**
     * Provider approves appointment.
     */
    public function approve(Appointment $appointment)
    {
        abort_if($appointment->provider->user_id !== Auth::id(), 403);

        $appointment->update([
            'status'      => 'approved',
            'approved_at' => now(),
        ]);

        // Create and process payment
        $payment = Payment::create([
            'appointment_id' => $appointment->id,
            'amount'         => $appointment->service->price,
            'currency'       => 'USD',
            'status'         => 'pending',
            'payment_method' => 'mock',
        ]);

        $this->payment->processPayment($payment, []);

        Mail::to($appointment->customer->email)
            ->queue(new BookingApprovedMail($appointment));

        $this->sms->send($appointment->customer->phone,
            "Great news! Your appointment on {$appointment->date->format('M d, Y')} at {$appointment->start_time} has been approved.");

        return back()->with('success', 'Appointment approved.');
    }

    /**
     * Provider rejects appointment.
     */
    public function reject(Request $request, Appointment $appointment)
    {
        abort_if($appointment->provider->user_id !== Auth::id(), 403);

        $request->validate(['rejection_reason' => 'nullable|string|max:500']);

        // Free the slot
        $appointment->slot()->update(['is_booked' => false]);

        $appointment->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        Mail::to($appointment->customer->email)
            ->queue(new BookingRejectedMail($appointment));

        return back()->with('success', 'Appointment rejected.');
    }

    /**
     * Customer cancels appointment.
     */
    public function cancel(Appointment $appointment)
    {
        $user = Auth::user();

        // Allow customer or provider to cancel
        $isCustomer = $appointment->customer_id === $user->id;
        $isProvider = $appointment->provider->user_id === $user->id;

        abort_if(!$isCustomer && !$isProvider, 403);
        abort_if(in_array($appointment->status, ['cancelled','rejected','completed']), 422, 'Cannot cancel this appointment.');

        // Free the slot
        $appointment->slot()->update(['is_booked' => false]);
        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Appointment cancelled.');
    }

    /**
     * Customer reschedules to a new slot.
     */
    public function reschedule(Request $request, Appointment $appointment)
    {
        abort_if($appointment->customer_id !== Auth::id(), 403);

        $request->validate([
            'slot_id' => 'required|exists:availability_slots,id|different:appointment.slot_id',
        ]);

        DB::transaction(function () use ($request, $appointment) {
            // Free old slot
            $appointment->slot()->update(['is_booked' => false]);

            // Lock new slot
            $newSlot = AvailabilitySlot::lockForUpdate()->findOrFail($request->slot_id);
            if ($newSlot->is_booked) {
                throw new \Exception('This slot has just been booked. Please choose another.');
            }
            $newSlot->update(['is_booked' => true]);

            $appointment->update([
                'slot_id'    => $newSlot->id,
                'date'       => $newSlot->date,
                'start_time' => $newSlot->start_time,
                'end_time'   => $newSlot->end_time,
                'status'     => 'rescheduled',
                'approved_at'=> null,
            ]);
        });

        return back()->with('success', 'Appointment rescheduled! Awaiting provider re-approval.');
    }

    /**
     * Generate .ics calendar file (Google Calendar simulation).
     */
    public function downloadIcs(Appointment $appointment)
    {
        $user = Auth::user();
        abort_if($appointment->customer_id !== $user->id, 403);

        $start = \Carbon\Carbon::parse("{$appointment->date->format('Y-m-d')} {$appointment->start_time}");
        $end   = \Carbon\Carbon::parse("{$appointment->date->format('Y-m-d')} {$appointment->end_time}");

        $ics = "BEGIN:VCALENDAR\r\n"
             . "VERSION:2.0\r\n"
             . "PRODID:-//BookEase//EN\r\n"
             . "BEGIN:VEVENT\r\n"
             . "UID:" . uniqid() . "@bookease\r\n"
             . "DTSTART:" . $start->format('Ymd\THis') . "\r\n"
             . "DTEND:"   . $end->format('Ymd\THis') . "\r\n"
             . "SUMMARY:Appointment with " . $appointment->provider->user->name . "\r\n"
             . "DESCRIPTION:" . ($appointment->service->name ?? 'Appointment') . "\r\n"
             . "END:VEVENT\r\n"
             . "END:VCALENDAR\r\n";

        return response($ics, 200, [
            'Content-Type'        => 'text/calendar',
            'Content-Disposition' => 'attachment; filename="appointment.ics"',
        ]);
    }
}
