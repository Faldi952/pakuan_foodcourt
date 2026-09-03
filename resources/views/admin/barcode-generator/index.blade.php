@extends('layouts.admin')

@section('title', 'Pembuat Barcode & QR Code')

@section('content')
<div class="page-header">
    <div>
        <h1>Pembuat Barcode & QR Code</h1>
        <p>Hasilkan QR Code dengan cepat dari link atau teks apa pun.</p>
    </div>
</div>

<div class="card-3d" style="max-width: 600px; margin: 0 auto; padding: 24px;">
    <div style="margin-bottom: 20px;">
        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Masukkan Teks / URL (Link)</label>
        <input type="text" id="qr-input" class="input-3d" placeholder="Contoh: https://google.com atau teks bebas" oninput="generateQR()" autocomplete="off">
    </div>

    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 30px; background: rgba(10, 11, 20, 0.4); border-radius: 16px; border: 1px dashed var(--border-main); min-height: 250px;">
        <div id="qr-container" style="display: none; flex-direction: column; align-items: center; gap: 20px;">
            <div style="background: white; padding: 10px; border-radius: 8px;">
                <img id="qr-image" src="" alt="QR Code" style="width: 200px; height: 200px; object-fit: contain;">
            </div>
            
            <a id="download-btn" href="#" class="btn-primary" download="qrcode.png">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download QR Code
            </a>
        </div>
        
        <div id="placeholder" style="color: var(--text-muted); font-size: 0.9rem; text-align: center;">
            <svg style="width: 48px; height: 48px; margin: 0 auto 12px; opacity: 0.5;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
            Ketik sesuatu di atas untuk menghasilkan QR Code.
        </div>
    </div>
</div>

<script>
    let debounceTimer;

    function generateQR() {
        clearTimeout(debounceTimer);
        
        debounceTimer = setTimeout(() => {
            const input = document.getElementById('qr-input').value.trim();
            const container = document.getElementById('qr-container');
            const placeholder = document.getElementById('placeholder');
            const image = document.getElementById('qr-image');
            const downloadBtn = document.getElementById('download-btn');
            
            if (input === '') {
                container.style.display = 'none';
                placeholder.style.display = 'block';
                return;
            }
            
            placeholder.style.display = 'none';
            container.style.display = 'flex';
            
            // Encode the text
            const encodedData = encodeURIComponent(input);
            
            // Generate using an open API
            const url = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodedData}`;
            
            // Update image source
            image.src = url;
            
            // Enable download (need to fetch it as blob to download properly cross-origin if possible, but simplest is using API directly)
            fetch(url)
                .then(response => response.blob())
                .then(blob => {
                    const objectUrl = URL.createObjectURL(blob);
                    downloadBtn.href = objectUrl;
                    downloadBtn.download = `QR-${input.substring(0, 10).replace(/[^a-z0-9]/gi, '_')}.png`;
                })
                .catch(err => {
                    // fallback
                    downloadBtn.href = url;
                    downloadBtn.target = '_blank';
                });
                
        }, 300); // 300ms debounce
    }
</script>
@endsection
