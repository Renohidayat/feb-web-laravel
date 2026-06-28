{{-- LAYANAN PENGADUAN MAHASISWA --}}
<div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-[9999] flex flex-col items-end">

    <div id="pengaduan-popup"
         class="hidden mb-3 w-[280px] sm:w-[320px] bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-200 transition-all duration-300 transform translate-y-4 opacity-0">

        {{-- Header --}}
        <div class="bg-blue-700 p-3.5 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                <div>
                    <div class="text-white font-semibold text-sm">Layanan Pengaduan</div>
                    <div class="text-blue-200 text-xs">FEB UNSAP</div>
                </div>
            </div>
            <button onclick="togglePengaduan()"
                    class="text-white/70 hover:text-white transition-colors p-1"
                    aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="p-3.5 bg-gray-50">
            <p class="text-[13px] text-gray-600 leading-relaxed mb-3">
                Halo! Sampaikan pengaduan atau masukan kamu. Kami siap membantu. 🎓
            </p>

            <div class="flex flex-col gap-2">

                {{-- WhatsApp --}}
                <a href="https://wa.me/6285315654194?text=Halo%20Admin%20FEB%20UNSAP%2C%20saya%20ingin%20menyampaikan%20pengaduan%20mengenai..."
                   target="_blank"
                   class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-[13px] text-gray-800">WhatsApp</div>
                        <div class="text-[11px] text-gray-500">Respon cepat via chat</div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- Email --}}
                <a href="mailto:feb@unsap.ac.id?subject=Pengaduan%20Mahasiswa"
                   class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-[13px] text-gray-800">Email</div>
                        <div class="text-[11px] text-gray-500 truncate">feb@unsap.ac.id</div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

            </div>
        </div>

        {{-- Footer --}}
        <div class="px-4 py-2 border-t border-gray-100 text-center bg-white">
            <span class="text-[11px] text-gray-400">Senin–Jumat, 08.00–16.00 WIB</span>
        </div>
    </div>

    {{-- Trigger Button (Lebih Compact) --}}
    <button onclick="togglePengaduan()"
            id="pengaduan-button"
            class="bg-blue-700 text-white px-4 h-11 rounded-full shadow-lg hover:bg-blue-800 transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-2 relative"
            aria-label="Layanan Pengaduan Mahasiswa">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-4 4v-4z"/>
        </svg>
        <span class="text-[13px] font-medium whitespace-nowrap">Pengaduan</span>
        
        {{-- Badge notif (Lebih proporsional) --}}
        <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
    </button>
</div>

<script>
function togglePengaduan() {
    const popup = document.getElementById('pengaduan-popup');
    const isHidden = popup.classList.contains('hidden');

    if (isHidden) {
        popup.classList.remove('hidden');
        setTimeout(() => {
            popup.classList.remove('translate-y-4', 'opacity-0');
            popup.classList.add('translate-y-0', 'opacity-100');
        }, 10);
    } else {
        popup.classList.add('translate-y-4', 'opacity-0');
        popup.classList.remove('translate-y-0', 'opacity-100');
        setTimeout(() => popup.classList.add('hidden'), 300);
    }
}
</script>