<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Provider;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers       = User::where('role', 'customer')->count();
        $totalProviders   = Provider::count();
        $pendingProviders = Provider::where('is_approved', false)->count();
        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $todayAppointments = Appointment::whereDate('date', today())->count();

        // Appointments per month (last 6 months)
        $monthlyData = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $month->format('M Y');
            $monthlyData[] = Appointment::whereYear('date', $month->year)
                ->whereMonth('date', $month->month)->count();
        }

        // Top providers
        $topProviders = Provider::withCount('appointments')
            ->orderByDesc('appointments_count')->take(5)->get();

        $recentAppointments = Appointment::with(['customer', 'provider.user', 'service'])
            ->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalProviders', 'pendingProviders',
            'totalAppointments', 'pendingAppointments', 'todayAppointments',
            'monthlyData', 'monthlyLabels', 'topProviders', 'recentAppointments'
        ));
    }

    public function users(Request $request)
    {
        $query = User::where('role', '!=', 'admin');
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }
        if ($request->role) {
            $query->where('role', $request->role);
        }
        $users = $query->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function providers(Request $request)
    {
        $providers = Provider::with('user')
            ->when($request->status === 'pending', fn($q) => $q->where('is_approved', false))
            ->when($request->status === 'approved', fn($q) => $q->where('is_approved', true))
            ->latest()->paginate(15);
        return view('admin.providers', compact('providers'));
    }

    public function approveProvider(Provider $provider)
    {
        $provider->update(['is_approved' => true]);
        return back()->with('success', 'Provider approved successfully.');
    }

    public function rejectProvider(Provider $provider)
    {
        $provider->update(['is_approved' => false]);
        return back()->with('success', 'Provider access revoked.');
    }

    public function appointments(Request $request)
    {
        $query = Appointment::with(['customer', 'provider.user', 'service']);
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date) {
            $query->whereDate('date', $request->date);
        }
        $appointments = $query->latest()->paginate(20);
        return view('admin.appointments', compact('appointments'));
    }
}
