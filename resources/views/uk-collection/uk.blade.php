<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>United Kingdom Collection - Allenceit</title>
    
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
    </style>
</head>
<body class="antialiased">

    <div id="cursor-aura"></div>

    <div class="blobs-container">
        <div class="blob blob-peach"></div>
        <div class="blob blob-mint"></div>
        <div class="blob blob-sky"></div>
    </div>

    <!-- NAVBAR TRANSPARAN MUTLAK -->
    <nav class="w-full px-8 md:px-16 py-8 flex justify-between items-center fixed top-0 z-50">
        <a href="/" class="font-serif-elegant font-bold text-[#5C4033] tracking-tight" style="font-size: 28px; line-height: 32px;">Allenceit.</a>
        
        <div class="flex gap-8 text-[#5C4033] font-semibold text-xs tracking-widest uppercase bg-white/40 backdrop-blur-md px-6 py-3 rounded-full border border-white/50 shadow-sm items-center">
            <a href="/" class="hover:text-[#FFB38A] transition-colors">HOME</a>
            <a href="/collections" class="text-[#FFB38A] font-bold">COLLECTIONS</a>
            <a href="/notes" class="hover:text-[#FFB38A] transition-colors">NOTES</a>
            <a href="/story" class="hover:text-[#FFB38A] transition-colors">STORY</a>
        </div>
    </nav>

    <!-- KONTEN UTAMA: SUB-KATEGORI UK -->
    <main class="min-h-screen pt-36 pb-24 px-8 md:px-16 relative z-10 max-w-7xl mx-auto w-full">
        
        <!-- Tombol Back -->
        <a href="/collections" class="inline-flex items-center text-[#5C4033] opacity-60 hover:opacity-100 transition-opacity font-semibold text-xs tracking-widest uppercase mb-10 group">
            <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Back to Timeline
        </a>

        <header class="mb-16 border-b border-[#5C4033]/10 pb-10">
            <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-xs mb-4">CHAPTER II : MEDIEVAL</p>
            <h1 class="text-5xl md:text-6xl font-serif-elegant font-bold text-[#5C4033] tracking-tight mb-6">
                United Kingdom Collection
            </h1>
            <p class="text-base md:text-lg text-[#5C4033] opacity-80 max-w-2xl leading-relaxed">
                Atmosfer arsitektur suci, lorong katedral dingin, dan intrik mawar berduri dari era Tudor. Sebuah koleksi yang elegan sekaligus mematikan.
            </p>
        </header>

        <!-- Grid Produk Spesifik UK (DESAIN BERSIH TANPA KOTAK) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 md:gap-16">
            
            <!-- PARFUM 1: MARY THE BLOODY -->
            <div class="flex flex-col group cursor-pointer transition-transform duration-300 hover:-translate-y-2">
                
                <!-- Placeholder Image Bersih Tanpa Border Kasar -->
                <div class="w-full h-80 flex items-center justify-center mb-6 relative overflow-hidden rounded-3xl bg-black/5 shadow-inner">
                    <p class="text-[#5C4033]/30 font-serif-elegant font-bold rotate-90 tracking-widest text-xl group-hover:scale-110 transition-transform duration-500">BLOODY</p>
                </div>
                
                <div class="flex-1 flex flex-col">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB38A] mb-2">EXTRAIT DE PARFUM • 50ML</p>
                    <h3 class="text-3xl font-serif-elegant font-bold text-[#5C4033] mb-4 group-hover:text-[#FFB38A] transition-colors">Mary The Bloody I</h3>
                    
                    <div class="mb-6 flex-1">
                        <p class="text-sm text-[#5C4033] opacity-90 leading-relaxed font-semibold mb-2">Key Ingredients:</p>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed">
                            Dark Red Rose, Cold London Rain, Beeswax, dan Frankincense murni.
                        </p>
                        <p class="text-xs text-[#5C4033] opacity-60 leading-relaxed mt-3 italic">
                            "Aroma mawar merah gelap yang seakan tumbuh di atas bebatuan kastil berlumut."
                        </p>
                    </div>

                    <div class="flex items-center justify-between border-t border-[#5C4033]/10 pt-4 mt-auto">
                        <p class="text-lg font-semibold text-[#5C4033]">Rp 599.000</p>
                        
                        <!-- Link untuk masuk ke detail produk Mary The Bloody nanti -->
                        <a href="/collections/uk/mary" class="bg-[#5C4033] text-[#FFF8EC] px-6 py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#3E2723] transition-colors inline-block text-center">
                            VIEW PRODUCT
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tempat untuk nambah produk UK lainnya nanti -->

             <!-- PARFUM 1: MARY THE BLOODY -->
            <div class="flex flex-col group cursor-pointer transition-transform duration-300 hover:-translate-y-2">
                
                <!-- Placeholder Image Bersih Tanpa Border Kasar -->
                <div class="w-full h-80 flex items-center justify-center mb-6 relative overflow-hidden rounded-3xl bg-black/5 shadow-inner">
                    <p class="text-[#5C4033]/30 font-serif-elegant font-bold rotate-90 tracking-widest text-xl group-hover:scale-110 transition-transform duration-500">BLOODY</p>
                </div>
                
                <div class="flex-1 flex flex-col">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB38A] mb-2">EXTRAIT DE PARFUM • 50ML</p>
                    <h3 class="text-3xl font-serif-elegant font-bold text-[#5C4033] mb-4 group-hover:text-[#FFB38A] transition-colors">Mary The Bloody II</h3>
                    
                    <div class="mb-6 flex-1">
                        <p class="text-sm text-[#5C4033] opacity-90 leading-relaxed font-semibold mb-2">Key Ingredients:</p>
                        <p class="text-sm text-[#5C4033] opacity-70 leading-relaxed">
                            Dark red rose, Smoke, Heavy Cinnamon.
                        </p>
                        <p class="text-xs text-[#5C4033] opacity-60 leading-relaxed mt-3 italic">
                            "Aroma eksekusi dikastil merah."
                        </p>
                    </div>

                    <div class="flex items-center justify-between border-t border-[#5C4033]/10 pt-4 mt-auto">
                        <p class="text-lg font-semibold text-[#5C4033]">Rp 459.000</p>
                        
                        <!-- Link untuk masuk ke detail produk Mary The Bloody nanti -->
                        <a href="/collections/uk/mary2" class="bg-[#5C4033] text-[#FFF8EC] px-6 py-2.5 rounded-full font-semibold text-xs tracking-wider uppercase hover:bg-[#3E2723] transition-colors inline-block text-center">
                            VIEW PRODUCT
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tempat untuk nambah produk UK lainnya nanti -->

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