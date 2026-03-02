<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;
use Illuminate\Support\Str;
use App\CPU\Helpers;
use Auth;

class CalenderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('event_calendar')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index()
    {
        $currentDate = Carbon::today();
    
        $bookings = Booking::whereDate('date_program', '>=', $currentDate)
            ->where('status', 'booked')
            ->orderBy('date_program', 'asc')
            ->get();
    
        $bookings_all = Booking::where('status', 'booked')->get();
    
        // helper: service_type se sirf labels (no time)
        $makeSlots = function ($serviceType) {
            $s = strtolower(trim((string)$serviceType));
    
            if ($s === '') return [''];
    
            $hasMorning = Str::contains($s, 'morning');
            $hasEvening = Str::contains($s, 'evening');
            $hasBoth    = Str::contains($s, 'both') || ($hasMorning && $hasEvening);
    
            if ($hasBoth)    return ['Morning', 'Evening'];
            if ($hasMorning) return ['Morning'];
            if ($hasEvening) return ['Evening'];
    
            return [ucfirst($serviceType)];
        };
    
        $events = $bookings_all->flatMap(function ($booking) use ($makeSlots) {
    
            $portions = (array) json_decode($booking->portion ?? '[]', true);
            $portionText = implode(',', $portions);
    
            $slotLabels = $makeSlots($booking->service_type);
    
            return collect($slotLabels)->map(function ($slotLabel) use ($booking, $portionText, $portions) {
    
                $date = Carbon::parse($booking->date_program)->toDateString(); // only date
    
                $firstPortion = $portions[0] ?? '';
                $firstWord = trim(explode(' ', trim($firstPortion))[0] ?? '');
                $firstWord = $firstWord !== '' ? strtoupper($firstWord) : '';
                
                // extra code
                $titleSlot = $slotLabel;
                if (count($portions) > 1 && in_array($slotLabel, ['Morning', 'Evening'])) {
                    $firstWord = 'BOTH FLOOR';
                }
    
                $title = trim($firstWord . ($slotLabel ? ' - ' . $slotLabel : ''));
                // $title = trim($firstWord . ($titleSlot ? ' - ' . $titleSlot : ''));
    
                return [
                    'id'     => $booking->id,
                    'title'  => $title,
                    'start'  => $date,
                    'allDay' => true,
                    'description' => 'Portion: ' . $portionText
                        . ', Type: ' . $booking->type_program
                        . ', Slot: ' . ($slotLabel ?: '-')
                        . ', Total Persons: ' . $booking->total_persons,
    
                    'paid_status' => $booking->paid_status,
                    'bookingNo' => $booking->booking_no,
                    'charges'     => (float)($booking->grand_total ?? 0),
                    'received'    => (float)($booking->advance_paid ?? 0),
                    'due'         => (float)($booking->grand_total ?? 0) - (float)($booking->advance_paid ?? 0),
                    'slot'        => $slotLabel,
                ];
            });
    
        })->values();
    
        return view('calender.index', compact('bookings', 'events'));
    }

}
