<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $upcoming = Appointment::where('customer_id', Auth::id())
            ->whereIn('status', ['pending','approved'])
            ->where('date', '>=', today())
            ->with(['provider.user','service'])
            ->orderBy('date')->take(5)->get();

        $recentHistory = Appointment::where('customer_id', Auth::id())
            ->with(['provider.user','service'])
            ->latest()->take(5)->get();

        $stats = [
            'total'    => Appointment::where('customer_id', Auth::id())->count(),
            'pending'  => Appointment::where('customer_id', Auth::id())->where('status','pending')->count(),
            'approved' => Appointment::where('customer_id', Auth::id())->where('status','approved')->count(),
            'completed'=> Appointment::where('customer_id', Auth::id())->where('status','completed')->count(),
        ];

        return view('customer.dashboard', compact('upcoming','recentHistory','stats'));
    }

    public function browse(Request $request)
    {
        $query = Provider::with('user')->where('is_approved', true);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('specialization', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$request->search}%"));
            });
        }
        if ($request->category) {
            $query->where('category', $request->category);
        }

        $providers = $query->paginate(12);
        return view('customer.browse', compact('providers'));
    }

    public function showProvider(Provider $provider)
    {
        abort_if(!$provider->is_approved, 404);
        $services = $provider->services()->where('is_active', true)->get();

        // Slots for the next 30 days grouped by date
        $slots = AvailabilitySlot::where('provider_id', $provider->id)
            ->where('is_booked', false)
            ->where('date', '>=', today())
            ->where('date', '<=', today()->addDays(30))
            ->orderBy('date')->orderBy('start_time')
            ->get()
            ->groupBy('date');

        // Reviews
        $reviews = $provider->reviews()->with('customer')->latest()->take(10)->get();

        return view('customer.show-provider', compact('provider','services','slots','reviews'));
    }

    public function history(Request $request)
    {
        $query = Appointment::where('customer_id', Auth::id())
            ->with(['provider.user','service']);

        if ($request->status) $query->where('status', $request->status);

        $appointments = $query->orderBy('date','desc')->paginate(15);
        return view('customer.history', compact('appointments'));
    }
}
