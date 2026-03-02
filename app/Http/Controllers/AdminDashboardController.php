<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\OnlineBooking;
use Carbon\Carbon;
use App\CPU\Helpers;
use Auth;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $currentDate = Carbon::today();
    
        // Detect if filter applied
        $hasFilter = $request->filled('from_date') || $request->filled('to_date');
    
        // Default = current month, else = provided range
        if ($hasFilter) { 
            $from = $request->filled('from_date')
                ? Carbon::parse($request->from_date)->startOfDay()
                : Carbon::now()->startOfMonth()->startOfDay();
    
            $to = $request->filled('to_date')
                ? Carbon::parse($request->to_date)->endOfDay()
                : Carbon::now()->endOfMonth()->endOfDay();
        } else {
            $from = Carbon::now()->startOfMonth()->startOfDay();
            $to   = Carbon::now()->endOfMonth()->endOfDay();
        }
    
        // MAIN FILTER QUERY (Booking Date: date)
        $filterQuery = Booking::query()
            ->whereBetween('date_program', [$from->toDateString(), $to->toDateString()]);
            
        $filterQueryDateWise = Booking::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()]);
    
        // Upcoming Events (keep same as you had: today -> next 20 days, event date wise)
        $endDate = Carbon::today()->addDays(10);
        $bookings = Booking::whereDate('date_program', '>=', $currentDate)
            ->whereDate('date_program', '<=', $endDate)
            ->where('status', 'booked')
            ->get();
    
        // FILTERED CARDS/STATS (by booking date)
        $total_booking        = (clone $filterQueryDateWise)->count();
        $totalGrandTotal      = (clone $filterQuery)->whereIn('status', ['booked'])->sum('grand_total');
        $totalReceivedAmount  = (clone $filterQuery)->whereIn('status', ['booked'])->sum('advance_paid');
        $totalCharges         = $totalGrandTotal;
    
        $cancelBookings       = (clone $filterQueryDateWise)->where('status', 'canceled')->count();
        $pendingBookings      = (clone $filterQueryDateWise)->where('status', 'shift')->count();
    
        // Due (by booking date)
        $dueAmount = (clone $filterQuery)
            ->whereIn('status', ['booked'])
            ->sum('balance');
            
        $cancelBookingtotal = (clone $filterQuery)
            ->whereIn('status', ['canceled'])
            ->sum('grand_total');
        $cancelBookingreceived = (clone $filterQuery)
            ->whereIn('status', ['canceled'])
            ->sum('advance_paid');
        $cancelBookingdueAmount = (clone $filterQuery)
            ->whereIn('status', ['canceled'])
            ->sum('balance');
    
        // Completed events with pending payment (by booking date filter + event is past)
        $completebookings = (clone $filterQueryDateWise)
            ->where('status', 'booked')
            ->where('balance', '>', 0)
            ->whereDate('date_program', '<', $currentDate)
            ->get();
    
        // These 3 also filtered by booking date (and default month)
        $currentMonthBookings = (clone $filterQueryDateWise)->where('status', 'booked')->get();
        $currentMonthCancelBookings = (clone $filterQueryDateWise)->where('status', 'canceled')->get();
        $shiftbookings = (clone $filterQueryDateWise)->where('status', 'shift')->get();
    
        // Online bookings (same)
        $online_booking = OnlineBooking::where('status', 'confirmed')->count();
    
        $discountAmount = 0;
    
        return view('admin.dashboard', compact(
            'bookings',
            'total_booking',
            'online_booking',
            'cancelBookings',
            'pendingBookings',
            'totalCharges',
            'totalReceivedAmount',
            'completebookings',
            'dueAmount',
            'cancelBookingdueAmount',
            'cancelBookingtotal',
            'cancelBookingreceived',
            'discountAmount',
            'currentMonthBookings',
            'currentMonthCancelBookings',
            'shiftbookings',
            'from',
            'to'
        ));
    }
}
