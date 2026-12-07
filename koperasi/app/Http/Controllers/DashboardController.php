<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $stats = [
                'pending_members'  => User::where('role', 'anggota')->where('status', 'pending')->count(),
                'pending_loans'    => Loan::where('status', 'pending')->count(),
                'pending_payments' => Payment::where('status', 'pending')->count(),
                'total_members'    => User::where('role', 'anggota')->where('status', 'approved')->count(),
                'active_loans'     => Loan::where('status', 'approved')->count(),
                'disbursed'        => Loan::whereIn('status', ['approved', 'paid_off'])->sum('amount'),
            ];

            $latestLoans = Loan::with('user')->latest()->take(5)->get();

            return view('dashboard.admin', compact('stats', 'latestLoans'));
        }

        $activeLoan    = $user->activeLoan();
        $announcements = Announcement::where('is_published', true)->latest()->take(3)->get();

        return view('dashboard.member', compact('user', 'activeLoan', 'announcements'));
    }
}
