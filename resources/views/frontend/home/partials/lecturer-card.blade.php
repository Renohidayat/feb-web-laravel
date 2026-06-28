<a href="{{ route('lecturers.show', $lecturer->slug) }}"
   class="group block w-60 hover:-translate-y-2 transition-transform duration-300">
    <div class="relative overflow-hidden bg-[#0E1035] w-60 border border-white rounded-lg">
        <!-- PHOTO -->
        <div class="relative h-64 overflow-hidden">
            @if($lecturer->photo)
                <img src="{{ Storage::url($lecturer->photo) }}"
     alt="Foto Dosen {{ $lecturer->name }} - FEB UNSAP"
     class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
            @else
                <div class="w-full h-full bg-gray-600 flex items-center justify-center transition-transform duration-500 ease-in-out group-hover:scale-110">
                    <i class="fas fa-user text-5xl text-gray-300"></i>
                </div>
            @endif
        </div>
        <!-- BOTTOM INFORMATION -->
        <!-- BOTTOM INFORMATION -->
<div class="px-4 py-2 text-center border-t border-gray-700 bg-[#0B0D2A] z-40 min-h-[60px] flex flex-col justify-center">
    <h3 class="font-serif font-semibold text-white text-sm leading-tight">
        {{ $lecturer->name }}
    </h3>
    <p class="text-gray-300 text-[11px] font-serif mt-0.5">
        {{ $lecturer->nidn }}
    </p>
</div>
    </div>
</a>