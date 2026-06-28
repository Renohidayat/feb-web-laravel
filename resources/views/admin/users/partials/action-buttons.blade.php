@if($user->id !== auth()->id() && (auth()->user()->isSuperAdmin() || !$user->isAdmin()))
    <form action="{{ route('admin.users.toggle-status', $user) }}" 
          method="POST" 
          class="d-inline">
        @csrf
        @method('PATCH')
        

@endif

@if(auth()->user()->isSuperAdmin() || (!$user->isAdmin() && $user->id !== auth()->id()))
    <a href="{{ route('admin.users.edit', $user) }}" 
       class="btn btn-sm btn-warning text-white" 
       data-bs-toggle="tooltip" 
       title="Edit User">
        <i class="fas fa-edit"></i>
    </a>
@endif

@if($user->id !== auth()->id() && (auth()->user()->isSuperAdmin() || !$user->isAdmin()))
    {{-- 
        Cukup tambahkan atribut 'data-confirm-message' & 'data-confirm-detail'.
        Script di Layout akan otomatis menangkap form ini & memunculkan popup keren.
    --}}
    <form action="{{ route('admin.users.destroy', $user) }}" 
          method="POST" 
          class="d-inline"
          data-confirm-message="Hapus User {{ $user->name }}?"
          data-confirm-detail="Data login, riwayat surat, dan profil akan dihapus permanen.">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-sm btn-danger"
                data-bs-toggle="tooltip" 
                title="Hapus User">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>
@endif

{{-- SCRIPT KHUSUS UNTUK TOGGLE STATUS (Agar Style Popup Sama dengan Layout) --}}
<script>
    function confirmToggle(form, name, isActive) {
        // Tentukan teks & warna berdasarkan status saat ini
        const actionText = isActive ? 'Menonaktifkan' : 'Mengaktifkan';
        const colorClass = isActive ? 'text-orange-500' : 'text-green-500';
        const bgClass = isActive ? 'bg-orange-50' : 'bg-green-50';
        const icon = isActive 
            ? '<i class="fas fa-ban text-4xl"></i>' // Icon untuk deactivate
            : '<i class="fas fa-check-circle text-4xl"></i>'; // Icon untuk activate

        Swal.fire({
            backdrop: `rgba(0,0,0,0.5)`,
            html: `
                <div class="p-6 pt-8">
                    <div class="mx-auto w-20 h-20 ${bgClass} rounded-full flex items-center justify-center mb-5 relative">
                        <div class="absolute w-full h-full ${bgClass} rounded-full animate-ping opacity-20"></div>
                        <div class="${colorClass} icon-moving">${icon}</div>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">${actionText} ${name}?</h2>
                    <p class="text-gray-500 text-sm leading-relaxed">User yang dinonaktifkan tidak akan bisa login ke sistem.</p>
                </div>
            `,
            width: 360,
            showCancelButton: true,
            focusCancel: true,
            reverseButtons: true,
            buttonsStyling: false,
            // Class animasi & style ini diambil dari Layout Anda
            showClass: { popup: 'anim-spring-in' },
            hideClass: { popup: 'anim-zoom-out' },
            customClass: {
                popup: 'modern-popup',
                confirmButton: `btn-modern ${isActive ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-600 hover:bg-green-700'} text-white font-semibold py-3 px-6 rounded-xl shadow-md mx-2 w-32`,
                cancelButton: 'btn-modern bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold py-3 px-6 rounded-xl mx-2 w-32',
                actions: 'mb-6 flex justify-center w-full px-4'
            },
            confirmButtonText: isActive ? 'Nonaktifkan' : 'Aktifkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    // Inisialisasi Tooltip Bootstrap (Agar hover muncul teks kecil)
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>