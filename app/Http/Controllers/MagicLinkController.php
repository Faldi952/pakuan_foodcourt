<?php

namespace App\Http\Controllers;

use App\Models\MagicLink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class MagicLinkController extends Controller
{
    public function index()
    {
        $links = MagicLink::with('user')->latest()->paginate(15);
        $users = User::all();
        return view('admin.magic_links.index', compact('links', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url_target' => 'required|string',
            'user_id' => 'nullable|exists:users,id',
            'pin_code' => 'nullable|string|min:4',
            'is_single_use' => 'boolean'
        ]);

        MagicLink::create([
            'title' => $request->title,
            'url_target' => $request->url_target,
            'user_id' => $request->user_id,
            'pin_code' => $request->pin_code,
            'is_single_use' => $request->boolean('is_single_use', false),
            'is_active' => true,
            'token' => Str::random(32),
        ]);

        return back()->with('success', 'Link/QR Code berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'pin_code' => 'nullable|string|min:4',
        ]);

        $link = MagicLink::findOrFail($id);
        
        $data = [
            'title' => $request->title,
            'pin_code' => $request->pin_code,
            'is_active' => $request->has('is_active'),
        ];

        // Reset usage condition
        if ($request->has('reset_usage')) {
            $data['is_used'] = false;
        }

        $link->update($data);

        return back()->with('success', 'Riwayat Link berhasil diperbarui.');
    }

    public function destroy($id)
    {
        MagicLink::findOrFail($id)->delete();
        return back()->with('success', 'Data Link/QR Code berhasil dihapus!');
    }

    // PUBLIC ENDPOINTS

    public function authenticate(Request $request, $token)
    {
        $link = MagicLink::where('token', $token)->firstOrFail();

        if (!$link->is_active) {
            abort(403, 'Akses Ditolak: Tautan ini telah dinonaktifkan oleh Admin.');
        }

        if ($link->is_single_use && $link->is_used) {
            abort(403, 'Link ini sudah kadaluarsa (Hanya sekali pakai).');
        }

        // Jika butuh PIN, kembalikan halaman form input PIN
        if (!empty($link->pin_code)) {
            return view('auth.magic_pin', compact('link'));
        }

        return $this->processLoginAndRedirect($link);
    }

    public function verifyPin(Request $request, $token)
    {
        $link = MagicLink::where('token', $token)->firstOrFail();

        if (!$link->is_active) {
            abort(403, 'Akses Ditolak: Tautan ini telah dinonaktifkan.');
        }

        if ($link->is_single_use && $link->is_used) {
            abort(403, 'Link ini sudah kadaluarsa.');
        }

        if ($link->pin_code === $request->pin) {
            return $this->processLoginAndRedirect($link);
        }

        return back()->with('error', 'PIN SAKTI Salah! Akses Ditolak.');
    }

    private function processLoginAndRedirect(MagicLink $link)
    {
        $link->used_count += 1;
        $link->used_at = now();
        if ($link->is_single_use) {
            $link->is_used = true;
        }
        $link->save();

        if ($link->user_id) {
            $user = User::find($link->user_id);
            if ($user) {
                // Gunakan Guard 'web' secara eksplisit
                Auth::guard('web')->login($user);
                
                // PENTING: Regenerate session untuk memastikan session tersimpan 
                // dan CSRF token baru terbit untuk request selanjutnya.
                request()->session()->regenerate();
                
                session()->put('magic_isolated', true);
            }
        }

        return redirect($link->url_target);
    }

    public function exitIsolated()
    {
        session()->forget('magic_isolated');
        Auth::logout();
        return redirect('/login')->with('success', 'Anda telah memutuskan sesi Akses Jalur Cepat.');
    }
}
