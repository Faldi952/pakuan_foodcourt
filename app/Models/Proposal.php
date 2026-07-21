<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_proposal',
        'nama_pengaju',
        'email_pengaju',
        'no_telepon',
        'deskripsi_usaha',
        'jenis_usaha',
        'modal_usaha',
        'lokasi_diinginkan',
        'tanggal_pengajuan',
        'status',
        'catatan',
        'file_proposal_path',
        'status_spv',
        'status_mo',
        'status_gm',
        'catatan_spv',
        'catatan_mo',
        'catatan_gm',
        'final_status',
        'di_seleksi',
        'is_landing',
        'nama_menu',
        'foto_menu_path',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'modal_usaha' => 'decimal:2',
        'di_seleksi' => 'boolean',
    ];

    public function getOverallStatusAttribute()
    {
        if ($this->status_spv === 'rejected' || $this->status_mo === 'rejected' || $this->status_gm === 'rejected') {
            return 'rejected';
        }

        if ($this->status_spv === 'approved' && $this->status_mo === 'approved' && $this->status_gm === 'approved') {
            return 'approved';
        }

        return 'pending';
    }

    public function proposal() // Nama function sesuaikan dengan yang Anda punya
    {
        // Mengambil proposal yang 'di_seleksi' nya true ATAU statusnya sudah final (disetujui/ditolak)
        // Kita urutkan dari yang terbaru
        $proposals = Proposal::where('di_seleksi', true)
                    ->orWhereIn('status', ['disetujui', 'ditolak'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('landing.proposal', compact('proposals'));
    }
}
