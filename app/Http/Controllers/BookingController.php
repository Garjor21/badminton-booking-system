<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('field', 'order')->where('user_id', auth()->id());

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        if ($request->filled('status')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $bookings = $query->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $fields = Field::all();
        return view('bookings.create', compact('fields'));
    }

    public function createFromAvailability(Request $request)
    {
        $fields = Field::all();
        return view('bookings.create', [
            'fields' => $fields,
            'prefill' => [
                'field_id' => $request->input('field_id'),
                'date' => $request->input('date'),
                'start_time' => $request->input('start_time'),
                'end_time' => $request->input('end_time'),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_ids' => 'required|array',
            'field_ids.*' => 'exists:fields,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        foreach ($request->field_ids as $fieldId) {
            $conflict = Booking::where('field_id', $fieldId)
                ->where('date', $request->date)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                        ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_time', '<=', $request->start_time)
                              ->where('end_time', '>=', $request->end_time);
                        });
                })
                ->exists();

            if ($conflict) {
                return back()->withErrors(['error' => 'Lapangan ID '.$fieldId.' sudah dibooking di waktu tersebut.'])->withInput();
            }

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'field_id' => $fieldId,
                'date' => $request->date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'status' => 'pending'
            ]);

            Order::create([
                'booking_id' => $booking->id,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dilakukan!');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->order) {
            $booking->order->delete();
        }

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    public function exportPdf()
    {
        $bookings = Booking::with(['field', 'order'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $pdf = PDF::loadView('bookings.pdf', compact('bookings'))->setPaper('a4', 'portrait');
        return $pdf->download('riwayat_booking.pdf');
    }

    public function availability(Request $request)
{
    $date = $request->input('date') ?? now()->toDateString();
    $startTime = $request->input('start_time') ?? '08:00';
    $endTime = $request->input('end_time') ?? '22:00';

    $fields = Field::with(['bookings' => function ($query) use ($date) {
        $query->where('date', $date);
    }])->get();

    return view('bookings.availability', compact('fields', 'date', 'startTime', 'endTime'));
}



    // Optional
    public function show(Booking $booking) {}
    public function edit(Booking $booking) {}
    public function update(Request $request, Booking $booking) {}
}
