<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mary The Bloody - Allenceit</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body { margin: 0; background-color: #FFF8EC; font-family: 'Plus Jakarta Sans', sans-serif; color: #5C4033; overflow-x: hidden; }
        .font-serif-elegant { font-family: 'Playfair Display', serif; }

        .blobs-container { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; overflow: hidden; z-index: 0; pointer-events: none; }
        .blob { position: absolute; border-radius: 50%; filter: blur(100px); opacity: 0.45; animation: float 15s infinite alternate ease-in-out; }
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

        .bottle-container {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(92, 64, 51, 0.1);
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

    <!-- NAVBAR TRANSPARAN -->
    <nav class="w-full px-8 md:px-16 py-8 flex justify-between items-center fixed top-0 z-50">
        <a href="/" class="font-serif-elegant font-bold text-[#5C4033] tracking-tight" style="font-size: 28px; line-height: 32px;">Allenceit.</a>
        
        <div class="flex gap-8 text-[#5C4033] font-semibold text-xs tracking-widest uppercase bg-white/40 backdrop-blur-md px-6 py-3 rounded-full border border-white/50 shadow-sm items-center">
            <a href="/" class="hover:text-[#FFB38A] transition-colors">HOME</a>
            <a href="/collections" class="text-[#FFB38A] font-bold">COLLECTIONS</a>
            <a href="/notes" class="hover:text-[#FFB38A] transition-colors">NOTES</a>
            <a href="/story" class="hover:text-[#FFB38A] transition-colors">STORY</a>
        </div>
    </nav>

    <main class="min-h-screen pt-36 pb-24 px-8 md:px-16 relative z-10 max-w-7xl mx-auto w-full">
        
        <!-- Tombol Back ke Katalog UK -->
        <a href="/collections/uk" class="inline-flex items-center text-[#5C4033] opacity-60 hover:opacity-100 transition-opacity font-semibold text-xs tracking-widest uppercase mb-10 group">
            <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Back to UK Collection
        </a>

        <div class="flex flex-col md:flex-row gap-16 items-start">
            
            <!-- KIRI: VISUAL BOTOL -->
            <div class="w-full md:w-1/2 flex items-center justify-center relative overflow-hidden rounded-[2rem] bottle-container aspect-[4/5] shadow-2xl shadow-[#5C4033]/5">
                <p class="text-[#5C4033]/30 font-serif-elegant font-bold rotate-90 tracking-[0.5em] text-3xl select-none">BLOODY FLACON</p>
            </div>

            <!-- KANAN: DETAIL PRODUK -->
            <div class="w-full md:w-1/2 flex flex-col justify-center pt-8 md:pt-12">
                
                <p class="text-[10px] font-bold tracking-[0.3em] uppercase text-[#FFB38A] mb-3">CHAPTER II : MEDIEVAL UK</p>
                <h1 class="text-5xl md:text-7xl font-serif-elegant font-bold text-[#5C4033] mb-4 tracking-tight">Mary The Bloody II</h1>
                <p class="text-xl font-serif-elegant text-[#5C4033] opacity-90 mb-8 italic">Rp 459.000</p>
                
                <div class="h-[1px] w-16 bg-[#5C4033] opacity-20 mb-8"></div>

                <p class="text-base text-[#5C4033] opacity-80 leading-relaxed mb-10">
                    Menyusuri lorong dingin katedral dan istana Tudor. Mary The Bloody adalah interpretasi elegan dari mawar merah gelap yang tumbuh di atas bebatuan berlumut, diiringi rintik hujan London dan aroma khas lilin lebah abad pertengahan. Sebuah anomali yang mematikan sekaligus memikat.
                </p>

                <!-- TOMBOL ORDER VIA WHATSAPP -->
                <div class="flex gap-4 mb-12 w-full">
                    <!-- Ganti angka 6281234567890 dengan nomor WA lu -->
                    <a href="https://wa.me/6285789094905?text=Halo%20Allenceit%2C%20saya%20tertarik%20untuk%20memesan%20Parfum%20Mary%20The%20Bloody%20II%20(Medieval%20UK%20Collection)%20seharga%20Rp%20459.000.%20Apakah%20stoknya%20tersedia%3F" target="_blank" class="flex-1 bg-[#5C4033] text-[#FFF8EC] py-4 rounded-full font-semibold text-xs tracking-widest uppercase hover:bg-[#3E2723] transition-all hover:shadow-lg hover:-translate-y-1 active:translate-y-0 duration-300 flex items-center justify-center gap-2">
                        <!-- Icon WA -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                        </svg>
                        Order Via WhatsApp
                    </a>
                    
                    <button class="w-14 h-14 rounded-full border border-[#5C4033]/30 flex items-center justify-center text-[#5C4033] hover:border-[#5C4033] transition-colors shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </button>
                </div>

                <!-- Spesifikasi Aroma -->
                <div class="flex flex-col gap-8">
                    <div>
                        <h4 class="text-[#5C4033] font-bold tracking-[0.2em] uppercase text-[10px] mb-3 opacity-60">Scent Architecture</h4>
                        <ul class="text-sm text-[#5C4033] leading-relaxed space-y-2 opacity-90">
                            <li><span class="font-semibold w-16 inline-block">Top:</span> Burnt Cinnamon, Bitter Orange, Clove Smoke</li>
                            <li><span class="font-semibold w-16 inline-block">Heart:</span> Dark Red Rose, Black Tea, Smoked resin, Black Spice</li>
                            <li><span class="font-semibold w-16 inline-block">Base:</span> Beeswax, Old Leather, Frankincense, Charred Oakwood</li>
                        </ul>
                    </div>

                    <div class="flex gap-16">
                        <div>
                            <h4 class="text-[#5C4033] font-bold tracking-[0.2em] uppercase text-[10px] mb-2 opacity-60">Longevity</h4>
                            <p class="text-sm font-semibold text-[#5C4033]">8 - 10 Hours</p>
                        </div>
                        <div>
                            <h4 class="text-[#5C4033] font-bold tracking-[0.2em] uppercase text-[10px] mb-2 opacity-60">Sillage</h4>
                            <p class="text-sm font-semibold text-[#5C4033]">Moderate to Strong</p>
                        </div>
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