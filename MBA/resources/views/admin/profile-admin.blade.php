@extends('layouts.admin')

@section('content')
<!-- ============================================== -->
<!-- TAB 10: PROFIL ADMIN -->
<!-- ============================================== -->
<div id="tab-content-profil" class="tab-pane space-y-8 max-w-xl mx-auto">
    <div class="text-center">
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Profil Administrator</h2>
        <p class="text-[10px] text-gray-500 mt-1">Ubah password administrator atau konfigurasi data profil Anda.</p>
    </div>

    <div class="premium-card bg-white p-6 space-y-6 text-left">
        <form id="adminProfileForm" onsubmit="submitAdminProfile(event)" enctype="multipart/form-data" class="space-y-4 text-xs text-gray-500">
            <div class="flex flex-col items-center space-y-3">
                <img id="adminProfileAvatar" src="{{ Auth::user()->photo ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80' }}" alt="Avatar" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-md animate-fade-in">
                <div class="text-center">
                    <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">{{ Auth::user()->name }}</h3>
                    <p class="text-[9px] text-gray-400 font-semibold">{{ Auth::user()->email }}</p>
                </div>
                <div>
                    <label class="cursor-pointer bg-brand-light border hover:bg-gray-100 text-black px-4 py-2 rounded-xl font-bold uppercase text-[9px] tracking-wider transition-all">
                        Ganti Foto
                        <input type="file" name="photo" onchange="previewAdminPhoto(event)" class="hidden">
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Username</label>
                    <input type="text" name="username" value="{{ Auth::user()->username ?? 'admin_mba' }}" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Email Terdaftar</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Nomor HP</label>
                    <input type="text" name="phone_number" value="{{ Auth::user()->phone_number ?? '+62 812-3456-7890' }}" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                </div>
            </div>

            <div class="space-y-1">
                <label class="font-bold text-black uppercase text-[9px]">Alamat Rumah</label>
                <textarea name="address" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red h-16">{{ Auth::user()->address ?? 'Jakarta, Indonesia' }}</textarea>
            </div>

            <div class="space-y-1">
                <label class="font-bold text-black uppercase text-[9px]">Ganti Password Baru</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin diubah" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold py-3.5 rounded-xl transition-all text-xs tracking-wider uppercase">Simpan Perubahan Profil</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function initPage() {
        // Nothing specific to run on load
    }

    function previewAdminPhoto(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('adminProfileAvatar');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function submitAdminProfile(e) {
        e.preventDefault();
        const formData = new FormData(document.getElementById('adminProfileForm'));

        fetch("{{ route('admin.profil.update') }}", {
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
                window.showToast('⚠ ' + (data.message || 'Gagal memperbarui.'), 'error');
            }
        })
        .catch(() => {
            window.showToast('⚠ Terjadi kesalahan jaringan.', 'error');
        });
    }
</script>
@endsection
