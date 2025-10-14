<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\AvailableSlot;
use App\Models\Booking;

use App\Services\SemaphoreService;

class BookingController extends Controller
{
    // Show form to add slot
    public function createSlot()
    {
        return view('admin.index_slots');
    }

    // Save new slot
    public function storeSlot(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'max_bookings' => 'required|integer|min:1',
        ]);

        AvailableSlot::create($request->all());

        return redirect()->route('index_slots')->with('success', 'Slot added.');
    }

    // List slots
    public function indexSlots()
    {
        $slots = AvailableSlot::orderBy('date')->orderBy('start_time')->get();
        return view('admin.index_slots', compact('slots'));
    }

    // Show all bookings to admin
    // public function indexBookings()
    // {
    //     $bookings = Booking::with('availableSlot')->orderBy('created_at', 'desc')->get();
    //     $availableSlots = AvailableSlot::orderBy('date')->get();

    //     return view('admin.patient_info', compact('bookings', 'availableSlots'));
    // }

    public function indexBookings(Request $request)
    {
        $search = $request->input('search');

        $bookings = Booking::with('availableSlot')
            ->when($search, function($query, $search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhereHas('availableSlot', function($q) use ($search) {
                        $q->where('date', 'like', "%{$search}%");
                    });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $availableSlots = AvailableSlot::orderBy('date')->get();

        return view('admin.patient_info', compact('bookings', 'availableSlots'));
    }


    // Show edit form for one booking
    public function editBooking($id) 
    {
        $booking = Booking::findOrFail($id);
        return view('admin.edit_booking', compact('booking'));
    }

    // Update booking info
    public function updateBooking(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,canceled',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'nullable|string|max:20',
            'birthday' => 'nullable|date',
            'age' => 'nullable|integer|min:0',
            'contact_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'height' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'findings' => 'nullable|string',
            'chief_complaint' => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($id);
        $previousStatus = $booking->status;

        $booking->update($validated);

        Log::info("Booking #{$id} updated. Previous status: {$previousStatus}, New status: {$booking->status}");

        // ✅ Send SMS if status changed to approved
        if ($previousStatus !== 'approved' && $booking->status === 'approved') {
            $sms = new SemaphoreService();
            $message = "Hi {$booking->first_name}, your booking on {$booking->availableSlot->date} at {$booking->availableSlot->start_time} has been approved! 🎉";
            $sms->sendSMS($booking->contact_number, $message);
        }

        return redirect()->route('patient_info')->with('success', 'Booking updated successfully.');
    }


    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'nullable|string|max:20',
            'birthday' => 'nullable|date',
            'age' => 'nullable|integer|min:0',
            'contact_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'available_slot_id' => 'required|exists:available_slots,id',
            'status' => 'required|in:pending,approved,canceled',
            'height' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'findings' => 'nullable|string',
            'chief_complaint' => 'nullable|string',
        ]);
        $validated['first_name'] = ucwords(strtolower($validated['first_name']));
        $validated['last_name'] = ucwords(strtolower($validated['last_name']));
        
        // Normalize contact number format
        if (!empty($validated['contact_number']) && preg_match('/^0\d{10}$/', $validated['contact_number'])) {
            $validated['contact_number'] = '+63' . substr($validated['contact_number'], 1);
        }

        Booking::create($validated);

        return redirect()->route('patient_info')->with('success', 'Booking added successfully.');
    }

    // Show the booking form
    public function create_booking()
    {
        $availableSlots = AvailableSlot::whereDate('date', '>=', now())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('home.booking_form', compact('availableSlots'));
    }


    // Store booking
    public function store_booking(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'nullable|string|max:20',
            'birthday' => 'nullable|date',
            'age' => 'nullable|integer|min:0',
            'contact_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'findings' => 'nullable|string',
            'chief_complaint' => 'nullable|string',
            'available_slot_id' => 'required|exists:available_slots,id',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $validated['status'] = 'pending';

        if (Auth::check()) {
            // If admin submitted and passed a user_id manually
            if (Auth::user()->is_admin && $request->filled('user_id')) {
                $validated['user_id'] = $request->user_id;
            } else {
                // Regular user submitting for themselves
                $validated['user_id'] = Auth::id();
            }
        } else {
            $validated['user_id'] = null; // Guest booking (if allowed)
        }

        $validated['first_name'] = ucwords(strtolower($validated['first_name']));
        $validated['last_name'] = ucwords(strtolower($validated['last_name']));

        if (!empty($validated['contact_number']) && preg_match('/^0\d{10}$/', $validated['contact_number'])) {
            $validated['contact_number'] = '+63' . substr($validated['contact_number'], 1);
        }


        $booking = Booking::create($validated);

        // Redirect to booking details page with booking ID
        return redirect()->route('booking_show', $booking->id)->with('success', 'Your booking request has been submitted.');
    }

    public function showBooking($id)
    {
        $booking = Booking::with('availableSlot')->findOrFail($id);
        return view('home.booking_show', compact('booking'));
    }

    // Show form for checking booking
    public function checkBookingForm()
    {
        return view('home.check_booking');
    }

    // Process form input and display booking info
    public function checkBooking(Request $request)
    {
        $request->validate([
            'booking_id' => 'nullable|integer|exists:bookings,id',
            'contact_number' => 'nullable|string|max:50',
        ]);

        // If both empty, error
        if (!$request->booking_id && !$request->contact_number) {
            return back()->withErrors(['Please enter Booking ID or Contact Number']);
        }

        $query = Booking::with('availableSlot');

        if ($request->booking_id) {
            $query->where('id', $request->booking_id);
        }

        if ($request->contact_number) {
            $query->orWhere('contact_number', $request->contact_number);
        }

        $booking = $query->first();

        if (!$booking) {
            return back()->withErrors(['No booking found with given information.']);
        }

        return view('home.booking_show', compact('booking'));
    }


    public function userBookings()
    {
        $user = Auth::user();
        $bookings = $user->bookings()->with('availableSlot')->latest()->get();

        return view('home.user_bookings', compact('bookings'));
    }

    public function booking_delete($id)
    {
        $data = Booking::find($id);

        $data->delete();

        return redirect()->back();

    }

    public function slot_edit($id) 
    {
        $slots = AvailableSlot::findOrFail($id);
        return view('admin.index_slots', compact('slots'));
    }

    public function slot_delete($id)
    {
        $data = AvailableSlot::find($id);

        $data->delete();

        return redirect()->back();

    }

    public function slot_update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'max_bookings' => 'required|integer|min:1',
        ]);

        $slot = AvailableSlot::findOrFail($id);
        $slot->update($request->all());

        return redirect()->route('index_slots')->with('success', 'Slot updated successfully.');
    }





}
