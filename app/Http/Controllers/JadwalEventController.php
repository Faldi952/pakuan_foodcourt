<?php

namespace App\Http\Controllers;

use App\Models\JadwalEvent;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalEventController extends Controller
{
    /**
     * Store a newly created resource in storage (Public Access from Landing Page).
     */
    public function storePublic(Request $request)
    {
        $request->validate([
            'asal_event' => 'required|string|max:255',
            'nama_event' => 'required|string|max:255',
            'tanggal_event' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'pic' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
        ]);

        // Check if the date is already booked
        $exists = JadwalEvent::where('tanggal_event', $request->tanggal_event)->exists();
        if ($exists) {
            return back()->with('error', 'Tanggal event sudah di-booking oleh pihak lain. Silakan pilih tanggal yang berbeda.');
        }

        JadwalEvent::create($request->all());

        return back()->with('success', 'Berhasil mendaftarkan event! Menunggu konfirmasi admin.');
    }

    /**
     * Get booked dates for the frontend calendar.
     */
    public function getBookedDates()
    {
        $dates = JadwalEvent::pluck('tanggal_event');
        return response()->json($dates);
    }

    /**
     * Display a listing of the resource (Admin Access).
     */
    public function indexAdmin()
    {
        $events = JadwalEvent::orderBy('tanggal_event', 'desc')->get();
        return view('admin.jadwal-event.index', compact('events'));
    }

    /**
     * Remove the specified resource from storage (Admin Access).
     */
    public function destroy($id)
    {
        $event = JadwalEvent::findOrFail($id);
        $event->delete();

        return back()->with('success', 'Jadwal event berhasil dihapus.');
    }
}
