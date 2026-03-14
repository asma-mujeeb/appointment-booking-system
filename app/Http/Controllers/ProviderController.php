<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Service;
use App\Models\AvailabilitySlot;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProviderController extends Controller
{
    public function dashboard()
    {
        $provider = Auth::user()->provider;
        if (!$provider) {
            return redirect()->route('provider.profile.edit')
                ->with('info', 'Please complete your profile first.');
        }

        $upcoming = Appointment::where('provider_id', $provider->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('date', '>=', today())
            ->with(['customer', 'service'])
            ->orderBy('date')->orderBy('start_time')
            ->take(10)->get();

        $totalEarnings = Appointment::where('provider_id', $provider->id)
            ->where('status', 'approved')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->sum('services.price');

        $monthlyData = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $m->format('M Y');
            $monthlyData[] = Appointment::where('provider_id', $provider->id)
                ->whereYear('date', $m->year)->whereMonth('date', $m->month)->count();
        }

        $stats = [
            'total'    => Appointment::where('provider_id', $provider->id)->count(),
            'pending'  => Appointment::where('provider_id', $provider->id)->where('status','pending')->count(),
            'approved' => Appointment::where('provider_id', $provider->id)->where('status','approved')->count(),
            'today'    => Appointment::where('provider_id', $provider->id)->whereDate('date', today())->count(),
        ];

        return view('provider.dashboard', compact('provider','upcoming','totalEarnings','monthlyData','monthlyLabels','stats'));
    }

    public function editProfile()
    {
        $provider = Auth::user()->provider ?? new Provider(['user_id' => Auth::id()]);
        return view('provider.profile', compact('provider'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'specialization'       => 'required|string|max:255',
            'bio'                  => 'nullable|string',
            'fee'                  => 'required|numeric|min:0',
            'address'              => 'nullable|string|max:255',
            'category'             => 'required|in:doctor,salon,consultant,general',
            'experience_years'     => 'required|integer|min:0',
            'consultation_duration'=> 'required|integer|min:5',
            'photo'                => 'nullable|image|max:2048',
            'phone'                => 'nullable|string|max:20',
            'name'                 => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->update(['name' => $request->name, 'phone' => $request->phone]);

        if ($request->hasFile('photo')) {
            if ($user->photo) Storage::disk('public')->delete($user->photo);
            $path = $request->file('photo')->store('photos', 'public');
            $user->update(['photo' => $path]);
        }

        Provider::updateOrCreate(
            ['user_id' => $user->id],
            $request->only(['specialization','bio','fee','address','category','experience_years','consultation_duration'])
        );

        return back()->with('success', 'Profile updated successfully!');
    }

    public function availability()
    {
        $provider = Auth::user()->provider;
        $slots = $provider ? AvailabilitySlot::where('provider_id', $provider->id)
            ->where('date', '>=', today())->orderBy('date')->orderBy('start_time')->get() : collect();
        return view('provider.availability', compact('provider','slots'));
    }

    public function storeSlot(Request $request)
    {
        $request->validate([
            'date'       => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        $provider = Auth::user()->provider;

        // Check for overlapping slots
        $overlap = AvailabilitySlot::where('provider_id', $provider->id)
            ->where('date', $request->date)
            ->where(function($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('start_time', '<=', $request->start_time)
                         ->where('end_time', '>=', $request->end_time);
                  });
            })->exists();

        if ($overlap) {
            return back()->withErrors(['overlap' => 'This time slot overlaps with an existing slot.']);
        }

        AvailabilitySlot::create([
            'provider_id' => $provider->id,
            'date'        => $request->date,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
        ]);

        return back()->with('success', 'Slot added successfully!');
    }

    public function deleteSlot(AvailabilitySlot $slot)
    {
        abort_if($slot->is_booked, 403, 'Cannot delete a booked slot.');
        $slot->delete();
        return back()->with('success', 'Slot removed.');
    }

    public function appointments(Request $request)
    {
        $provider = Auth::user()->provider;
        $query = Appointment::where('provider_id', $provider->id)->with(['customer','service']);
        if ($request->status) $query->where('status', $request->status);
        $appointments = $query->orderBy('date','desc')->paginate(15);
        return view('provider.appointments', compact('appointments','provider'));
    }

    public function services()
    {
        $provider = Auth::user()->provider;
        $services = $provider ? $provider->services()->get() : collect();
        return view('provider.services', compact('services','provider'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'duration_minutes' => 'required|integer|min:5',
            'price'            => 'required|numeric|min:0',
        ]);

        $provider = Auth::user()->provider;
        $provider->services()->create($request->only(['name','description','duration_minutes','price']));
        return back()->with('success', 'Service added!');
    }

    public function deleteService(Service $service)
    {
        abort_if($service->provider->user_id !== Auth::id(), 403);
        $service->delete();
        return back()->with('success', 'Service deleted.');
    }
}
