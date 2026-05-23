<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    // User: Edit & Upload Bukti Pembayaran
    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $filePath = $request->file('payment_proof')->store('payments', 'public');
            $order->payment_proof = $filePath;
            $order->status = 'paid'; 
            $order->save();
        }

        return redirect()->route('bookings.index')->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    // Admin: Lihat daftar order
    public function adminIndex()
    {
        $orders = Order::with('booking.user', 'booking.field')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Admin: Validasi Pembayaran
    public function validateOrder(Order $order)
    {
        if ($order->status === 'paid') {
            $order->status = 'confirmed';
            $order->save();
        }

        return redirect()->route('admin.orders.index')->with('success', 'Pembayaran berhasil divalidasi.');
    }

    // Admin: Laporan Keuangan
    public function report(Request $request)
    {
        $date = $request->input('date');
        $month = $request->input('month');

        $orders = Order::with('booking.field')
            ->where('status', 'confirmed')
            ->when($date, fn($q) => $q->whereDate('updated_at', $date))
            ->when($month, fn($q) =>
                $q->whereMonth('updated_at', date('m', strtotime($month)))
                  ->whereYear('updated_at', date('Y', strtotime($month)))
            )
            ->latest()
            ->get();

        $total = $orders->sum(fn($o) => optional($o->booking->field)->price ?? 0);

        return view('admin.reports.index', compact('orders', 'total', 'date', 'month'));
    }

    public function exportReportPdf(Request $request)
    {
        $date = $request->input('date');
        $month = $request->input('month');

        $orders = Order::with('booking.field')
            ->where('status', 'confirmed')
            ->when($date, fn($q) => $q->whereDate('updated_at', $date))
            ->when($month, fn($q) =>
                $q->whereMonth('updated_at', date('m', strtotime($month)))
                  ->whereYear('updated_at', date('Y', strtotime($month)))
            )
            ->latest()
            ->get();

        $total = $orders->sum(fn($o) => optional($o->booking->field)->price ?? 0);

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders', 'total', 'date', 'month'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('laporan_transaksi.pdf');
    }
}

