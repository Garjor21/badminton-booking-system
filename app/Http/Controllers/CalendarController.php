<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar.index');
    }

    public function events()
    {
        $bookings = Booking::with('field')->get();

        $events = $bookings->map(function ($booking) {
            return [
                'title' => $booking->field->name . ' (' . $booking->start_time . ' - ' . $booking->end_time . ')',
                'start' => $booking->date . 'T' . $booking->start_time,
                'end'   => $booking->date . 'T' . $booking->end_time,
                'color' => '#28a745', // hijau
            ];
        });

        return response()->json($events);
    }
}
