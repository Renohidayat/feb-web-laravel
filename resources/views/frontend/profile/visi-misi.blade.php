@extends('layouts.app')

@section('title', 'Visi & Misi FEB - UNSAP')
@section('meta_description', 'Visi & Misi Fakultas Ekonomi dan Bisnis UNSAP Sumedang menuju 2036. Mencetak lulusan kompeten berjiwa entrepreneur berbasis kearifan lokal!')

@section('content')
{{-- Hero Section: Professional & Corporate Look --}}
<div class="relative bg-slate-900 text-white pt-12 pb-20 overflow-hidden border-b border-orange-500/20">
    {{-- Subtle Pattern Overlay --}}
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] z-0"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <nav class="flex items-center text-xs font-semibold tracking-widest uppercase mb-12 font-poppins">
            <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2">
                <i class="fas fa-home text-orange-500"></i> Beranda
            </a>
            <span class="mx-3 text-slate-600">/</span>
            <span class="text-orange-500">Visi & Misi</span>
        </nav>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-left"> 
                <span class="text-orange-500 font-bold tracking-widest uppercase text-xs mb-2 block">Our Direction</span>
                <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight font-poppins">
                    Visi & Misi <br>
                    <span class="text-orange-500">Menuju 2036</span>
                </h1>
                <div class="w-16 h-1 bg-orange-500 mb-8"></div>
                <p class="text-lg text-slate-300 font-light leading-relaxed max-w-xl">
                    Komitmen kami dalam mencetak lulusan kompeten dan berjiwa entrepreneur berbasis kerakyatan, kejuangan, dan kearifan lokal.
                </p>
            </div>

            <div class="hidden lg:flex justify-end relative">
                {{-- Geometric Decoration --}}
                <div class="relative p-1 border border-white/10 rounded-2xl bg-slate-800/30 backdrop-blur-sm">
                    <div class="w-full h-full border border-orange-500/20 rounded-xl p-8 bg-slate-900/50">
                        <i class="fas fa-bullseye text-6xl text-orange-500/20 absolute -top-8 -right-8"></i>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-orange-500/10 border border-orange-500/30 flex items-center justify-center text-orange-500 rounded-lg">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <span class="font-poppins font-semibold text-sm tracking-wider uppercase">Strategic Goals</span>
                            </div>
                            <div class="h-px bg-gradient-to-r from-orange-500/50 to-transparent w-full"></div>
                            <p class="text-xs text-slate-400 leading-relaxed italic">
                                "Membangun ekosistem pendidikan tinggi yang unggul dan berkelanjutan untuk kemajuan bangsa."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="bg-white py-24">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            
            {{-- Introduction Section --}}
            <div class="grid lg:grid-cols-12 gap-16 mb-28">
                <div class="lg:col-span-5">
                    <span class="text-orange-600 font-bold text-xs uppercase tracking-widest mb-4 block">Foundation Context</span>
                    <h2 class="text-3xl font-bold text-slate-900 leading-tight font-poppins mb-6">
                        Peran Strategis <br>
                        <span class="text-slate-500">Pendidikan Tinggi</span>
                    </h2>
                    <p class="text-slate-600 leading-relaxed font-light mb-6 text-justify">
                        Peran sumber daya manusia sebagai tulang punggung pembangunan mutlak perlu direncanakan dan dipersiapkan dengan sungguh-sungguh. Hal ini menuntut pemikiran yang serius mengingat kondisi bangsa Indonesia yang semakin tertinggal dalam berbagai aspek kehidupan, khususnya di bidang ekonomi dari bangsa lainnya.
                    </p>
                    <div class="inline-flex items-center gap-4 p-4 border-l-4 border-orange-500 bg-slate-50 rounded-r-xl">
                        <span class="text-3xl font-bold text-slate-900">2036</span>
                        <span class="text-xs text-slate-500 font-semibold uppercase leading-tight">Target <br> Pencapaian</span>
                    </div>
                </div>
                
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:border-orange-200 transition-all duration-300">
                        <h3 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-3 font-poppins">
                            <span class="text-orange-500 text-sm">01.</span> Komitmen Pembangunan SDM
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-sm mb-4 text-justify">
                            Dalam rangka menyiapkan SDM yang handal dan berkualitas dalam membangun dan mengembangkan ekonomi bangsa, lembaga pendidikan Fakultas Ekonomi Dan Bisnis Universitas Sebelas April siap memfasilitasi melalui program pendidikan yang terstruktur, berbasis riset, dan berorientasi pada kebutuhan industri serta masyarakat.
                        </p>
                    </div>

                    <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:border-orange-200 transition-all duration-300">
                        <h3 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-3 font-poppins">
                            <span class="text-orange-500 text-sm">02.</span> Pendekatan Holistik
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-sm text-justify">
                            FEB UNSAP mengintegrasikan nilai-nilai kerakyatan, kejuangan, dan kearifan lokal dalam setiap proses pembelajaran untuk menghasilkan lulusan yang tidak hanya kompeten secara akademik, tetapi juga memiliki karakter kuat, jiwa entrepreneur, dan kepedulian terhadap pembangunan berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Vision Section --}}
            <section class="mb-28">
                <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-10 md:p-16 relative overflow-hidden shadow-xl border border-white/5">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-orange-500/5 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10">
                        <div class="text-center mb-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-500/10 border border-orange-500/30 rounded-xl mb-6">
                                <i class="fas fa-eye text-2xl text-orange-500"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-4 font-poppins tracking-wide uppercase">Visi</h2>
                            <div class="h-1 w-16 bg-orange-500 mx-auto mb-8"></div>
                        </div>

                        <div class="max-w-4xl mx-auto">
                            <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 md:p-12 rounded-xl">
                                <p class="text-white text-lg md:text-xl leading-relaxed text-center font-light">
                                    Terwujudnya <strong class="font-semibold text-orange-400">Fakultas Ekonomi dan Bisnis</strong> yang dapat melahirkan lulusan yang <strong class="font-semibold text-orange-400">kompeten</strong> dan <strong class="font-semibold text-orange-400">berjiwa entrepreneur</strong> di tingkat nasional berdasarkan <strong class="font-semibold text-blue-400">kerakyatan</strong>, <strong class="font-semibold text-blue-400">kejuangan</strong>, dan <strong class="font-semibold text-blue-400">kearifan lokal</strong> pada tahun <strong class="font-semibold text-orange-400">2036</strong>.
                                </p>
                            </div>

                            {{-- Vision Key Points --}}
                            <div class="grid md:grid-cols-3 gap-6 mt-10">
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-orange-500/10 border border-orange-500/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-graduation-cap text-orange-500"></i>
                                    </div>
                                    <h4 class="text-white font-semibold text-sm mb-2">Kompetensi Unggul</h4>
                                    <p class="text-slate-400 text-xs leading-relaxed">Lulusan berkualitas tinggi dengan kemampuan akademik dan praktis</p>
                                </div>
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-orange-500/10 border border-orange-500/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-lightbulb text-orange-500"></i>
                                    </div>
                                    <h4 class="text-white font-semibold text-sm mb-2">Jiwa Entrepreneur</h4>
                                    <p class="text-slate-400 text-xs leading-relaxed">Menciptakan inovator dan pelaku bisnis yang tangguh</p>
                                </div>
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-blue-500/10 border border-blue-500/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-heart text-blue-500"></i>
                                    </div>
                                    <h4 class="text-white font-semibold text-sm mb-2">Nilai Lokal</h4>
                                    <p class="text-slate-400 text-xs leading-relaxed">Berbasis kerakyatan, kejuangan, dan kearifan lokal</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Mission Section --}}
            <section class="mb-10">
                <div class="text-center mb-20">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 border border-slate-200 rounded-xl mb-6">
                        <i class="fas fa-tasks text-2xl text-orange-600"></i>
                    </div>
                    <span class="text-orange-600 font-bold tracking-[0.3em] uppercase text-xs font-poppins block mb-3">Strategic Missions</span>
                    <h2 class="text-3xl font-bold text-slate-900 font-poppins uppercase">Misi Kami</h2>
                    <div class="h-1 w-12 bg-orange-500 mx-auto mt-4"></div>
                </div>

                <div class="space-y-8 max-w-5xl mx-auto">
                    {{-- Mission 1 --}}
                    <div class="group relative">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-orange-500 rounded-full"></div>
                        <div class="pl-8 pr-6 py-6 bg-slate-50 rounded-r-2xl border border-slate-100 hover:border-orange-200 hover:bg-white transition-all duration-300 hover:shadow-lg">
                            <div class="flex items-start gap-6">
                                <div class="flex-shrink-0 w-14 h-14 bg-orange-500 text-white rounded-xl flex items-center justify-center font-bold text-xl font-poppins shadow-lg">
                                    01
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-slate-900 mb-3 font-poppins">Pendidikan Berkualitas Berbasis Ilmiah</h3>
                                    <p class="text-slate-600 leading-relaxed text-sm mb-4 text-justify">
                                        Meningkatkan kualitas pendidikan dan pengajaran berbasis ilmiah, entrepreneur, dan religius melalui kurikulum yang dinamis, metode pembelajaran inovatif, serta pengembangan kompetensi dosen yang berkelanjutan untuk menghasilkan lulusan yang siap bersaing di era global.
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">Ilmiah</span>
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">Entrepreneur</span>
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Religius</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mission 2 --}}
                    <div class="group relative">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500 rounded-full"></div>
                        <div class="pl-8 pr-6 py-6 bg-slate-50 rounded-r-2xl border border-slate-100 hover:border-blue-200 hover:bg-white transition-all duration-300 hover:shadow-lg">
                            <div class="flex items-start gap-6">
                                <div class="flex-shrink-0 w-14 h-14 bg-blue-500 text-white rounded-xl flex items-center justify-center font-bold text-xl font-poppins shadow-lg">
                                    02
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-slate-900 mb-3 font-poppins">Riset dan Inovasi Berkelanjutan</h3>
                                    <p class="text-slate-600 leading-relaxed text-sm mb-4 text-justify">
                                        Mendorong kualitas dan kuantitas di bidang penelitian bagi sivitas akademik, khususnya dosen dan mahasiswa, yang menghasilkan pengembangan ilmu dan aplikasinya berbasis kearifan lokal untuk menunjang pembangunan berkelanjutan serta memberikan solusi terhadap permasalahan ekonomi dan bisnis kontemporer.
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">Penelitian</span>
                                        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold">Kearifan Lokal</span>
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Berkelanjutan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mission 3 --}}
                    <div class="group relative">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-500 rounded-full"></div>
                        <div class="pl-8 pr-6 py-6 bg-slate-50 rounded-r-2xl border border-slate-100 hover:border-green-200 hover:bg-white transition-all duration-300 hover:shadow-lg">
                            <div class="flex items-start gap-6">
                                <div class="flex-shrink-0 w-14 h-14 bg-green-500 text-white rounded-xl flex items-center justify-center font-bold text-xl font-poppins shadow-lg">
                                    03
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-slate-900 mb-3 font-poppins">Pengabdian Masyarakat Berbasis Ekonomi Kerakyatan</h3>
                                    <p class="text-slate-600 leading-relaxed text-sm mb-4 text-justify">
                                        Melaksanakan pengabdian masyarakat dalam rangka pengembangan masyarakat berbasis ekonomi kerakyatan, kejuangan, atau kearifan lokal yang memberdayakan masyarakat dan budaya lokal untuk menunjang pembangunan nasional, serta meningkatkan kesejahteraan masyarakat melalui program-program pemberdayaan ekonomi yang aplikatif dan berdampak nyata.
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Pengabdian</span>
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Ekonomi Kerakyatan</span>
                                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Pemberdayaan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mission 4 --}}
                    <div class="group relative">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-purple-500 rounded-full"></div>
                        <div class="pl-8 pr-6 py-6 bg-slate-50 rounded-r-2xl border border-slate-100 hover:border-purple-200 hover:bg-white transition-all duration-300 hover:shadow-lg">
                            <div class="flex items-start gap-6">
                                <div class="flex-shrink-0 w-14 h-14 bg-purple-500 text-white rounded-xl flex items-center justify-center font-bold text-xl font-poppins shadow-lg">
                                    04
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-slate-900 mb-3 font-poppins">Kolaborasi dan Jejaring Strategis</h3>
                                    <p class="text-slate-600 leading-relaxed text-sm mb-4 text-justify">
                                        Membangun jejaring dan kolaborasi dengan berbagai institusi publik maupun privat, baik dalam maupun luar negeri, dalam penyelenggaraan kegiatan akademik dan non-akademik untuk membangun kampus merdeka yang adaptif, inovatif, dan responsif terhadap perkembangan dunia industri dan bisnis global serta kebutuhan lokal.
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold">Kolaborasi</span>
                                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">Kampus Merdeka</span>
                                        <span class="px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-xs font-semibold">Jejaring Global</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Core Values Section --}}
            <section class="mt-32 mb-10">
                <div class="bg-slate-900 rounded-2xl p-10 md:p-16 relative overflow-hidden shadow-xl border border-white/5">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/5 rotate-45 translate-x-32 -translate-y-32 border border-orange-500/10"></div>
                    
                    <div class="relative z-10">
                        <div class="text-center max-w-3xl mx-auto mb-16">
                            <h2 class="text-2xl font-bold text-white mb-4 font-poppins tracking-wide uppercase">Nilai-Nilai Inti</h2>
                            <p class="text-slate-400 font-light italic leading-relaxed text-lg">
                                "Fondasi karakter yang menjadi pedoman dalam setiap langkah menuju pencapaian visi FEB UNSAP"
                            </p>
                        </div>

                        <div class="grid md:grid-cols-3 gap-8 text-center">
                            <div class="bg-white/5 border border-white/10 p-6 rounded-xl hover:bg-white/10 transition-all">
                                <div class="text-orange-500 text-3xl mb-3"><i class="fas fa-users"></i></div>
                                <h4 class="text-white font-bold mb-2 font-poppins text-sm">Kerakyatan</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Mengutamakan kepentingan dan kesejahteraan rakyat dalam setiap program pendidikan.</p>
                            </div>
                            <div class="bg-white/5 border border-white/10 p-6 rounded-xl hover:bg-white/10 transition-all">
                                <div class="text-red-500 text-3xl mb-3"><i class="fas fa-fist-raised"></i></div>
                                <h4 class="text-white font-bold mb-2 font-poppins text-sm">Kejuangan</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Semangat pantang menyerah dan berdedikasi tinggi untuk mencapai keunggulan.</p>
                            </div>
                            <div class="bg-white/5 border border-white/10 p-6 rounded-xl hover:bg-white/10 transition-all">
                                <div class="text-green-500 text-3xl mb-3"><i class="fas fa-leaf"></i></div>
                                <h4 class="text-white font-bold mb-2 font-poppins text-sm">Kearifan Lokal</h4>
                                <p class="text-slate-400 text-xs leading-relaxed">Menghargai dan mengintegrasikan nilai-nilai budaya lokal dalam pendidikan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    .font-poppins { font-family: 'Poppins', sans-serif; }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }
</style>
@endsection