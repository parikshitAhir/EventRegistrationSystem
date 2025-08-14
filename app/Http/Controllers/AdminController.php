<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $userCount = User::where('role', 'user')->count();
        $adminCount = User::where('role', 'admin')->count();
        $totalEvents = Event::count();
        $upcomingEvents = Event::upcoming()->count();
        $totalRegistrations = EventRegistration::count();

        $recentEvents = Event::with('registrations')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'userCount',
            'adminCount',
            'totalEvents',
            'upcomingEvents',
            'totalRegistrations',
            'recentEvents'
        ));
    }

    public function users()
    {
        $users = User::where('role', 'user')
            ->withCount('eventRegistrations')
            ->paginate(10);
        return view('admin.users', compact('users'));
    }
}
