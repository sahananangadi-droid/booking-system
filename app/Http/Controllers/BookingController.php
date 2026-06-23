<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;

class BookingController extends Controller
{
    // Show all rooms
    public function index()
    {
        $rooms = Room::all();
        return view('rooms', compact('rooms'));
    }

    // Show booking form
    public function book($id)
    {
        $room = Room::find($id);
        return view('book', compact('room'));
    }

    // Store booking
    public function store(Request $request)
    {
        Booking::create([
            'user_name' => $request->name,
            'room_id' => $request->room_id,
            'booking_date' => $request->date
        ]);

        return redirect('/')->with('success', 'Room booked successfully!');
    }
}
