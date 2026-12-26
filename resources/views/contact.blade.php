@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Header Halaman -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Hubungi Kami</h1>
        <p class="text-sm text-gray-500">
            Punya pertanyaan seputar penyewaan peralatan fotografi, kendala teknis, atau kerjasama? Tim PINJAMYUK siap membantu Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Informasi Kontak (Kolom Samping) -->
        <div class="bg-slate-900 text-white p-8 rounded-2xl shadow-sm space-y-8 flex flex-col justify-between">
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Informasi Kontak</h3>
                    <p class="text-xs text-slate-400 mt-1">Hubungi kami melalui kanal resmi berikut di jam operasional kerja.</p>
                </div>

                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-4">
                        <div class="bg-slate-800 p-3 rounded-xl text-amber-400">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-200">Kantor Utama</p>
                            <p class="text-xs text-slate-400 mt-0.5">Komplek Batara, Kota Tasikmalaya, Jawa Barat</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="bg-slate-800 p-3 rounded-xl text-amber-400">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-200">Email Dukungan</p>
                            <p class="text-xs text-slate-400 mt-0.5">admin-rafly@gmail.com</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="bg-slate-800 p-3 rounded-xl text-amber-400">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-200">Telepon / WhatsApp</p>
                            <p class="text-xs text-slate-400 mt-0.5">+62 821-1174-0930</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-6">
                <p class="text-xs text-slate-400 font-medium">Jam Operasional:</p>
                <p class="text-xs text-slate-300 mt-1">Senin - Jumat: 08.00 - 17.00 WIB</p>
            </div>
        </div>

        <!-- Formulir Pesan Profesional (Kolom Utama) -->
        <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <form action="#" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition" placeholder="Masukkan nama Anda">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Email</label>
                        <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition" placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Subjek Pesan</label>
                    <input type="text" name="subject" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition" placeholder="Contoh: Kendala Booking / Tanya Ketersediaan Alat">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pesan Anda</label>
                    <textarea name="message" rows="5" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition resize-none" placeholder="Tuliskan pesan atau detail pertanyaan Anda di sini..."></textarea>
                </div>

                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-6 py-3 rounded-xl text-sm transition shadow-sm w-full sm:w-auto">
                    <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</div>
@endsection