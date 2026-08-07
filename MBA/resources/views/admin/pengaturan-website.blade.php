@extends('layouts.admin')

@section('content')
<!-- ============================================== -->
<!-- TAB 9: PENGATURAN WEBSITE -->
<!-- ============================================== -->
<div id="tab-content-pengaturan" class="tab-pane space-y-8">
    <div>
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Pengaturan Global Platform</h2>
        <p class="text-[10px] text-gray-500">Konfigurasi nama website, setting landing page, nomor kontak representatif resmi, dan syarat ketentuan MBA.</p>
    </div>

    <form id="settingsForm" onsubmit="submitSettings(event)" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-8 text-xs text-gray-500 text-left">
        <div class="premium-card bg-white p-6 space-y-4">
            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Pengaturan Identitas Website</h3>
            <div class="space-y-3">
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Nama Platform</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Management Brain App (MBA)' }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Email Kontak</label>
                    <input type="email" name="site_email" value="{{ $settings['site_email'] ?? 'support@mba.com' }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Nomor WhatsApp</label>
                    <input type="text" name="site_whatsapp" value="{{ $settings['site_whatsapp'] ?? '6281234567890' }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Alamat Kantor</label>
                    <textarea name="site_address" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red h-20">{{ $settings['site_address'] ?? 'Jakarta, Indonesia' }}</textarea>
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Footer Copyright</label>
                    <input type="text" name="site_footer" value="{{ $settings['site_footer'] ?? '© 2026 Management Brain App. All rights reserved.' }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
            </div>
        </div>

        <div class="premium-card bg-white p-6 space-y-4">
            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Logo & Media Sosial</h3>
            <div class="space-y-3">
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Logo Platform (Upload)</label>
                    <input type="file" name="site_logo" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    @if(isset($settings['site_logo']) && $settings['site_logo'])
                        <img src="{{ $settings['site_logo'] }}" class="w-12 h-12 mt-2 object-contain bg-gray-50 border p-1 rounded">
                    @endif
                </div>

                @php
                    $socials = json_decode($settings['site_socials'] ?? '{}', true);
                @endphp
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Facebook URL</label>
                    <input type="text" name="facebook" value="{{ $socials['facebook'] ?? 'https://facebook.com' }}" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>

                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Instagram URL</label>
                    <input type="text" name="instagram" value="{{ $socials['instagram'] ?? 'https://instagram.com' }}" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>

                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Twitter URL</label>
                    <input type="text" name="twitter" value="{{ $socials['twitter'] ?? 'https://twitter.com' }}" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>

                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Mode Maintenance</label>
                    <select name="maintenance_mode" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red cursor-pointer">
                        <option value="0" {{ ($settings['maintenance_mode'] ?? '0') === '0' ? 'selected' : '' }}>Aktif (Normal)</option>
                        <option value="1" {{ ($settings['maintenance_mode'] ?? '0') === '1' ? 'selected' : '' }}>Maintenance Mode</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-brand-red hover:bg-red-700 text-white font-bold py-3.5 rounded-xl transition-all uppercase tracking-wider text-[10px] shadow-md">Simpan Semua Pengaturan</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function initPage() {
        // Nothing specific to run on load
    }

    function submitSettings(e) {
        e.preventDefault();
        const formData = new FormData(document.getElementById('settingsForm'));

        fetch("{{ route('admin.settings.update') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                window.showToast('⚠ ' + (data.message || 'Gagal menyimpan.'), 'error');
            }
        })
        .catch(() => {
            window.showToast('⚠ Terjadi kesalahan jaringan.', 'error');
        });
    }
</script>
@endsection
