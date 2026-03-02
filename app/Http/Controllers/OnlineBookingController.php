<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OnlineBooking;
use App\Models\Portion;
use Illuminate\Validation\Rule;
use App\CPU\Helpers;
use Auth;

class OnlineBookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['getNotifications']);
    
        $this->middleware(function ($request, $next) {
            if (!Helpers::module_permission_check('online_reservations')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
            return $next($request);
        })->except(['getNotifications']);
    }
    
    public function index()
    {
        $bookings = OnlineBooking::all();
        return view('bookings.online_index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $activePortions = Portion::where('is_active', 1)
        ->pluck('name')
        ->toArray();
        
        if (empty($activePortions)) {
            return response()->json([
                'success' => false,
                'message' => 'No active portions available.'
            ], 422);
        }
        
        $validated = $request->validate([
            'form_name' => 'required|string|max:255',
            'form_phone' => 'required|string|max:11',
            'form_guests' => 'required|integer|min:0|max:2000',
            'event_datetime' => 'required|date',
            'event_type' => 'required|string',
            'form_email' => 'nullable|email',
            'form_message' => 'required|string',
            'portion' => 'required|array|min:1',
            'portion.*'      => ['required', Rule::in($activePortions)],
        ]);
        $booking = OnlineBooking::create($validated);
    
        return response()->json([
            'success' => true,
            'message' => 'Booking submitted successfully!',
            'data' => $booking,
        ]);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $booking = OnlineBooking::find($id);
    
        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
        }
    
        // Optional: Validate the new status if there are predefined values
        $validStatuses = ['pending', 'confirmed', 'completed', 'cancelled']; // Example
        if (!in_array($request->status, $validStatuses)) {
            return response()->json(['success' => false, 'message' => 'Invalid status'], 400);
        }
    
        // Update the status
        $booking->status = $request->status;
        $booking->save();
    
        return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    }
    
    public function destroy($id)
    {
        $booking = OnlineBooking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.online-booking')->with('success', 'Online Booking deleted successfully.');
    }

    public function getNotifications()
    {
        $pendingBookings = OnlineBooking::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get(['id', 'form_name','form_phone','event_datetime', 'portion', 'created_at']);
    
        return response()->json($pendingBookings);
    }


}
