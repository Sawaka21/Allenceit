<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collections - Allenceit</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #FFF8EC; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #5C4033;
            overflow-x: hidden;
        }
        .font-serif-elegant { font-family: 'Playfair Display', serif; }

        /* --- Animasi Blobs Latar --- */
        .blobs-container {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            overflow: hidden; z-index: 0; pointer-events: none;
        }
        .blob {
            position: absolute; border-radius: 50%; filter: blur(100px);
            opacity: 0.45; animation: float 15s infinite alternate ease-in-out;
        }
        .blob-peach { background-color: #FFD6A5; width: 45vw; height: 45vw; top: -10%; left: -10%; animation-delay: 0s; }
        .blob-mint { background-color: #CAFFBF; width: 40vw; height: 40vw; bottom: -10%; right: -10%; animation-delay: -3s; }
        .blob-sky { background-color: #9BF6FF; width: 35vw; height: 35vw; top: 30%; left: 40%; animation-delay: -6s; }
        .blob-periwinkle { background-color: #A0C4FF; width: 30vw; height: 30vw; bottom: 20%; left: 10%; animation-delay: -9s; }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(8%, 12%) scale(1.05); }
            100% { transform: translate(-5%, -8%) scale(0.95); }
        }

        #cursor-aura {
            position: fixed; width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(255,182,162,0.3) 0%, transparent 70%);
            border-radius: 50%; pointer-events: none;
            transform: translate(-50%, -50%); z-index: 10;
            opacity: 0; transition: opacity 0.5s ease;
        }

        /* --- Style Kartu Belanja --- */
        .product-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            transition: all 0.4s ease;
        }
        .product-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.7);
            box-shadow: 0 20px 40px rgba(92, 64, 51, 0.05);
        }
        
        .era-divider {
            position: relative;
        }
        .era-divider::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 2px;
            background-color: #FFB38A;
        }
    </style>
</head>
<body class="antialiased">

    <div id="cursor-aura"></div>

    <div class="blobs-container">
        <div class="blob blob-peach"></div>
        <div class="blob blob-mint"></div>
        <div class="blob blob-sky"></div>
        <div class="blob blob-periwinkle"></div>
    </div>

    <!-- NAVBAR: Balok putih dibantai, murni sama persis dengan Home dan Notes -->
    <nav class="w-full px-8 md:px-16 py-8 flex justify-between items-center relative z-50">
        <a href="/" class="font-serif-elegant font-bold text-[#5C4033] tracking-tight" style="font-size: 28px; line-height: 32px;">Allenceit</a>
        
        <div class="flex gap-8 text-[#5C4033] font-semibold text-xs tracking-widest uppercase bg-white/40 backdrop-blur-md px-6 py-3 rounded-full border border-white/50 shadow-sm">
            <a href="/" class="hover:text-[#FFB38A] transition-colors">HOME</a>
            <a href="/collections" class="text-[#FFB38A] font-bold">COLLECTIONS</a>
            <a href="/notes" class="hover:text-[#FFB38A] transition-colors">NOTES</a>
            <a href="/story" class="hover:text-[#FFB38A] transition-colors">STORY</a>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="min-h-[85vh] pb-24 px-8 md:px-16 relative z-10 max-w-7xl mx-auto w-full pt-8">
        <header class="text-center mb-20">
            <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-xs mb-4">THE TIMELINE</p>
            <h1 class="text-5xl md:text-6xl font-serif-elegant font-bold text-[#5C4033] tracking-tight mb-4">
                Eras of Scent.
            </h1>
            <p class="text-lg text-[#5C4033] opacity-80 max-w-2xl mx-auto leading-relaxed">
                Menjelajahi sejarah dunia melalui ekstraksi aroma. Dari keagungan peradaban kuno hingga gemerlap era modern.
            </p>
        </header>

        <!-- ================= CHAPTER I: ANCIENT ================= -->
        <div class="mb-24">
            <div class="era-divider pb-4 mb-10 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER I</p>
                <h2 class="text-4xl font-serif-elegant font-bold text-[#5C4033]">Ancient Collections</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Atmosfer peradaban pertama dunia.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Mesopotamia -->
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-64 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-sm group-hover:scale-110 transition-transform duration-500">BABYLON</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-2">EXTRAIT DE PARFUM</p>
                        <h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Mesopotamia</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Ekstraksi Myrrh, Frankincense, dan tanah liat kering tepian sungai Eufrat.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>

                <!-- Persia -->
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-64 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-sm group-hover:scale-110 transition-transform duration-500">PERSEPOLIS</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-2">EXTRAIT DE PARFUM</p>
                        <h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Persia</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Saffron murni, Rose Damascena, dan jejak rempah eksotis sutra.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>

                <!-- Romawi -->
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-64 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-sm group-hover:scale-110 transition-transform duration-500">IMPERIUM</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-2">EXTRAIT DE PARFUM</p>
                        <h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Romawi</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Aroma marmer basah, anggur merah tua, dan cedarwood Mediterania.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>

                <!-- Nusantara Kuno -->
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-64 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-sm group-hover:scale-110 transition-transform duration-500">MAJAPAHIT</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-2">EXTRAIT DE PARFUM</p>
                        <h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Nusantara Kuno</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Gaharu purba, dupa cendana, dan embun pagi hutan tropis.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>

                 <!-- Egypt -->
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-64 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-sm group-hover:scale-110 transition-transform duration-500">ANCIENT EGYPT</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-2">EXTRAIT DE PARFUM</p>
                        <h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Egypt</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Blue Lotus, Honey, Kyphi Incense, Cinnamon, Wine dan Frankincense.</p>
                        <a href="/collections/egypt" class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors text-center block mt-auto">
                             View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= CHAPTER II: MEDIEVAL / CATHEDRAL ================= -->
        <div class="mb-24">
            <div class="era-divider pb-4 mb-10 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER II</p>
                <h2 class="text-4xl font-serif-elegant font-bold text-[#5C4033]">Medieval / Sacred Collections</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Atmosfer arsitektur suci dan abad pertengahan.</p>
            </div>
            
            <!-- Sub-Category: Cathedral Atmosphere -->
            <h4 class="text-[#5C4033] font-bold tracking-[0.2em] uppercase text-xs mb-6">Cathedral Atmosphere (Europe)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">NOTRE DAME</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">France</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Lilin lebah, dupa altar, dan mawar Gothik.</p><button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button></div>
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">COLOGNE</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">Germany</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Pinus hitam, batu dingin, dan old parchment.</p><button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button></div>
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">FLORENCE</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">Italy</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Myrrh murni, lukisan fresco, dan citrus kuno.</p><button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button></div>
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">WESTMINSTER</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">United Kingdom</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Kayu oak lembab, hujan London, dan teh hitam.</p><a href="/collections/uk" class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors text-center block mt-auto">
                             View Details
                        </a></div>
            </div>

            <!-- Sub-Category: Sacred Atmosphere -->
            <h4 class="text-[#5C4033] font-bold tracking-[0.2em] uppercase text-xs mb-6">Sacred Atmosphere (East)</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">BYZANTINE</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">Turkiye</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Tembakau Ottoman, kopi pekat, dan mawar madu.</p><button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button></div>
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">ISFAHAN</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">Iran</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Saffron, pistachio, dan ubin keramik biru.</p><button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button></div>
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer"><div class="w-full h-56 flex items-center justify-center mb-4 relative bg-white/20 rounded-2xl"><p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-xs">KYOTO</p></div><h3 class="text-xl font-serif-elegant font-bold text-[#5C4033] mb-1">Japan</h3><p class="text-xs text-[#5C4033] opacity-70 mb-4 flex-1">Bambu basah, dupa kuil Hinoki, dan Matcha.</p><button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button></div>
            </div>
        </div>

        <!-- ================= CHAPTER III: VICTORIAN / ROYAL ================= -->
        <div class="mb-24">
            <div class="era-divider pb-4 mb-10 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER III</p>
                <h2 class="text-4xl font-serif-elegant font-bold text-[#5C4033]">Victorian / Royal Collections</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Kemegahan dan intrik istana Eropa abad ke-19.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-72 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-lg group-hover:scale-110 transition-transform duration-500">ROYALTY</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB4A2] mb-2">EAU DE PARFUM</p>
                        <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Victorian Rose</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Korset ketat, mawar bubuk, teh Earl Grey, dan vanilla velvet.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= CHAPTER IV: MODERN ================= -->
        <div class="mb-12">
            <div class="era-divider pb-4 mb-10 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER IV</p>
                <h2 class="text-4xl font-serif-elegant font-bold text-[#5C4033]">Modern Collections</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Wewangian kontemporer untuk jiwa masa kini.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-80 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-lg group-hover:scale-110 transition-transform duration-500">AWAKEN</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Awaken The Aura</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Paduan Bergamot dan White Peach modern.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>

                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-80 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-lg group-hover:scale-110 transition-transform duration-500">MIDNIGHT</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Midnight Velvet</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Karakter bold dari Turkish Rose dan Oud Wood.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>

                <div class="product-card rounded-3xl p-6 flex flex-col group cursor-pointer">
                    <div class="w-full h-80 flex items-center justify-center mb-6 relative overflow-hidden rounded-2xl bg-white/20">
                        <p class="text-[#5C4033]/40 font-serif-elegant font-bold rotate-90 tracking-widest text-lg group-hover:scale-110 transition-transform duration-500">DAYDREAM</p>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB38A] transition-colors">Daydream Bloom</h3>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed mb-6 flex-1">Sentuhan floral dari Jasmine dan Vanilla yang dreamy.</p>
                        <button class="w-full bg-transparent border border-[#5C4033] text-[#5C4033] py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#5C4033] hover:text-[#FFF8EC] transition-colors mt-auto">View Details</button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const cursorAura = document.getElementById("cursor-aura");

            let isMouseMoving = false;
            document.addEventListener("mousemove", (e) => {
                if (!isMouseMoving) { cursorAura.style.opacity = "1"; isMouseMoving = true; }
                cursorAura.style.left = `${e.clientX}px`;
                cursorAura.style.top = `${e.clientY}px`;
            });
            document.addEventListener("mouseleave", () => { cursorAura.style.opacity = "0"; isMouseMoving = false; });
        });
    </script>
</body>
</html>