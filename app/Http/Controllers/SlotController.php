<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    /**
     * API: Return available slots for a provider on a given date.
     * GET /api/slots?provider_id=X&date=YYYY-MM-DD
     */
    public function getAvailable(Request $request)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'date'        => 'required|date|after_or_equal:today',
        ]);

        $slots = AvailabilitySlot::where('provider_id', $request->provider_id)
            ->where('date', $request->date)
            ->where('is_booked', false)
            ->orderBy('start_time')
            ->get(['id', 'date', 'start_time', 'end_time', 'is_booked']);

        return response()->json(['slots' => $slots]);
    }

    /**
     * API: Return all slots (available + booked) for a provider in a month  
     * (used by FullCalendar-style views)
     * GET /api/slots/month?provider_id=X&month=YYYY-MM
     */
    public function getMonthSlots(Request $request)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'month'       => 'required|date_format:Y-m',
        ]);

        [$year, $month] = explode('-', $request->month);

        $slots = AvailabilitySlot::where('provider_id', $request->provider_id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')->orderBy('start_time')
            ->get();

        $events = $slots->map(fn($s) => [
            'id'    => $s->id,
            'title' => $s->is_booked ? 'Booked' : 'Available',
            'start' => $s->date->format('Y-m-d') . 'T' . $s->start_time,
            'end'   => $s->date->format('Y-m-d') . 'T' . $s->end_time,
            'color' => $s->is_booked ? '#ef4444' : '#10b981',
            'is_booked' => $s->is_booked,
        ]);

        return response()->json(['events' => $events]);
    }
}
