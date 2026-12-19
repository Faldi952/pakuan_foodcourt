<?php

namespace App\Http\Controllers;

use App\Models\SaranKritik;
use App\Support\PublicFormGuard;
use Illuminate\Http\Request;

class SaranKritikController extends Controller
{
    public function index()
    {
        // Ambil data terbaru dengan pagination
        $items = SaranKritik::latest()->paginate(10);
        return view('admin.saran.index', compact('items'));
    }

    public function destroy($id)
    {
        SaranKritik::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    public function store(Request $request)
    {
        // 0. Cek batas pengiriman sukses (tidak menghitung retry salah ketik)
        if ($limitError = PublicFormGuard::checkSubmissionLimit($request, 'saran', 5)) {
            return redirect()->back()
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['captcha_answer' => $limitError]);
        }

        // 1. Verifikasi anti-bot (honeypot, durasi isi, dan hitungan session)
        if ($guardError = PublicFormGuard::verifySubmission($request, 'saran', 3)) {
            return redirect()->back()
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['captcha_answer' => $guardError]);
        }

        // 2. Validasi ketat input
        $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'no_hp' => 'nullable|string|max:25',
            'pesan' => 'required|string|min:10|max:2000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 2 karakter.',
            'pesan.required' => 'Pesan masukan wajib diisi.',
            'pesan.min' => 'Pesan masukan terlalu singkat (minimal 10 karakter).',
            'pesan.max' => 'Pesan masukan maksimal 2.000 karakter.',
        ]);

        // 3. Validasi nomor HP Indonesia (jika diisi)
        $rawPhone = trim((string) $request->input('no_hp', ''));
        $cleanPhone = null;
        if ($rawPhone !== '') {
            if (!PublicFormGuard::isValidIndonesianPhone($rawPhone)) {
                return redirect()->back()
                    ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                    ->withErrors(['no_hp' => 'Format nomor WhatsApp/HP tidak valid. Gunakan awalan 08 atau 628.']);
            }
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        }

        // 4. Blokir link / URL spam pada nama atau pesan
        if (PublicFormGuard::containsSpamLink($request->nama) || PublicFormGuard::containsSpamLink($request->pesan)) {
            return redirect()->back()
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['pesan' => 'Demi keamanan, masukan tidak diperbolehkan menyertakan tautan atau URL.']);
        }

        SaranKritik::create([
            'nama' => strip_tags(trim($request->nama)),
            'no_hp' => $cleanPhone,
            'pesan' => strip_tags(trim($request->pesan)),
            'is_read' => false,
        ]);

        PublicFormGuard::recordSubmission($request, 'saran', 600);

        return redirect()->back()->with('success', 'Terima kasih! Masukan Anda telah kami terima.');
    }
}
