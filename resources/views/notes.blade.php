<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent Notes - Allenceit</title>
    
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

        .era-divider { position: relative; }
        .era-divider::after { content: ''; position: absolute; bottom: 0; left: 0; width: 60px; height: 2px; background-color: #FFB38A; }

        .note-column {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all 0.4s ease;
        }
        .note-column:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 20px 40px rgba(92, 64, 51, 0.05);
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

    <!-- NAVBAR: Konsisten, Transparan, Logo Fix 28px -->
    <nav class="w-full px-8 md:px-16 py-8 flex justify-between items-center fixed top-0 z-50">
        <a href="/" class="font-serif-elegant font-bold text-[#5C4033] tracking-tight" style="font-size: 28px; line-height: 32px;">Allenceit</a>
        
        <div class="flex gap-8 text-[#5C4033] font-semibold text-xs tracking-widest uppercase bg-white/40 backdrop-blur-md px-6 py-3 rounded-full border border-white/50 shadow-sm">
            <a href="/" class="hover:text-[#FFB38A] transition-colors">HOME</a>
            <a href="/collections" class="hover:text-[#FFB38A] transition-colors">COLLECTIONS</a>
            <a href="/notes" class="text-[#FFB38A] font-bold">NOTES</a> <!-- AKTIF DI SINI -->
            <a href="/story" class="hover:text-[#FFB38A] transition-colors">STORY</a>
        </div>
    </nav>

    <!-- KONTEN UTAMA: EVOLUSI NOTES BERDASARKAN ERA -->
    <main class="min-h-screen pt-36 pb-24 px-8 md:px-16 relative z-10 max-w-7xl mx-auto w-full">
        
        <header class="text-center mb-20 max-w-3xl mx-auto">
            <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-xs mb-4">ANATOMI AROMA LINTAS ZAMAN</p>
            <h1 class="text-5xl md:text-6xl font-serif-elegant font-bold text-[#5C4033] tracking-tight mb-6">
                The Architecture of Scent.
            </h1>
            <p class="text-base md:text-lg text-[#5C4033] opacity-80 leading-relaxed">
                Karakteristik wewangian berubah seiring berjalannya sejarah. Temukan bagaimana komposisi Top, Heart, dan Base Notes berevolusi dari ritual purba hingga mahakarya modern.
            </p>
        </header>

        <!-- CHAPTER I: ANCIENT NOTES -->
        <div class="mb-24">
            <div class="era-divider pb-4 mb-8 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER I</p>
                <h2 class="text-3xl font-serif-elegant font-bold text-[#5C4033]">Ancient Notes</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Karakter bahan dari Mesir Kuno, Persia, dan Nusantara.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-4">TOP NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#7DD3C7] transition-colors">Raw Spices & Wine</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Kesan pertama yang tajam dan natural. Memanfaatkan rempah mentah, ekstrak anggur merah kuno, dan kayu manis murni yang langsung menguasai udara.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB4A2] mb-4">HEART NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB4A2] transition-colors">Sacred Florals & Honey</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Inti aroma yang memabukkan. Bunga sakral seperti Teratai Biru Nil dan Rose Damascena yang direndam dalam madu liar untuk ritual keagungan.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFD6A5] mb-4">BASE NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFD6A5] transition-colors">Resins & Ancient Woods</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Jejak yang abadi. Didominasi oleh getah pohon langka seperti Myrrh, Frankincense (Kemenyan), dan Gaharu purba yang dibakar di kuil suci.</p>
                </div>
            </div>
        </div>

        <!-- CHAPTER II: MEDIEVAL / SACRED NOTES -->
        <div class="mb-24">
            <div class="era-divider pb-4 mb-8 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER II</p>
                <h2 class="text-3xl font-serif-elegant font-bold text-[#5C4033]">Medieval & Sacred Notes</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Karakter bahan dari era Katedral Eropa dan Kekaisaran Timur.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-4">TOP NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#7DD3C7] transition-colors">Cold Minerals & Citrus</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Aroma pembuka yang dingin dan mistis. Menyerupai uap batu marmer basah di Florence, dipadu dengan kesegaran pahit dari Bitter Orange.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB4A2] mb-4">HEART NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB4A2] transition-colors">Gothic Rose & Incense</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Lapisan tengah yang gelap dan kontemplatif. Asap dupa altar katedral berpadu dengan kepekatan Tembakau Ottoman dan Matcha dari Kyoto.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFD6A5] mb-4">BASE NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFD6A5] transition-colors">Beeswax & Deep Oakmoss</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Pondasi yang berat dan hangat. Lilin lebah yang meleleh, kulit tua, dan kayu Oak lembab yang mengingatkan pada perpustakaan biara kuno.</p>
                </div>
            </div>
        </div>

        <!-- CHAPTER III: VICTORIAN / ROYAL NOTES -->
        <div class="mb-24">
            <div class="era-divider pb-4 mb-8 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER III</p>
                <h2 class="text-3xl font-serif-elegant font-bold text-[#5C4033]">Victorian & Royal Notes</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Karakter bahan dari intrik istana dan aristokrasi abad ke-19.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-4">TOP NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#7DD3C7] transition-colors">Earl Grey & Bergamot</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Pengantar yang elegan dan sopan. Kesegaran dari daun teh pilihan berpadu dengan Bergamot Italia yang meredam aroma pekat istana.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB4A2] mb-4">HEART NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB4A2] transition-colors">Powdery Violet & Rose</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Karakter bedak yang mewah. Bunga Violet, Iris, dan Mawar Inggris yang menciptakan aura anggun khas gaun sutra dan korset bangsawan.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFD6A5] mb-4">BASE NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFD6A5] transition-colors">Vanilla Velvet & Soft Musk</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Kehangatan yang intim. Basis Vanila, kayu Cendana, dan Musk lembut yang menempel layaknya beludru pada kulit hingga fajar menyingsing.</p>
                </div>
            </div>
        </div>

        <!-- CHAPTER IV: MODERN NOTES -->
        <div class="mb-12">
            <div class="era-divider pb-4 mb-8 border-b border-[#5C4033]/10">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-[10px] mb-2">CHAPTER IV</p>
                <h2 class="text-3xl font-serif-elegant font-bold text-[#5C4033]">Modern Notes</h2>
                <p class="text-sm text-[#5C4033] opacity-70 mt-2">Karakter bahan masa kini; presisi, bersih, dan kontemporer.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#7DD3C7] mb-4">TOP NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#7DD3C7] transition-colors">Bright Zest & Aldehydes</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Ekstraksi mutakhir yang menghasilkan kilauan aroma instan. Citrus yang sangat jernih dan molekul udara segar yang membangkitkan aura.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFB4A2] mb-4">HEART NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFB4A2] transition-colors">Transparent Florals</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Bunga yang diringankan. White Peach dan Jasmine modern yang tidak menyengat, namun menyatu transparan seperti lapisan air di atas kulit.</p>
                </div>
                <div class="note-column rounded-3xl p-8 flex flex-col group cursor-pointer">
                    <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#FFD6A5] mb-4">BASE NOTES</p>
                    <h3 class="text-2xl font-serif-elegant font-bold text-[#5C4033] mb-2 group-hover:text-[#FFD6A5] transition-colors">Clean Skin Musk & Ambroxan</h3>
                    <p class="text-sm text-[#5C4033] opacity-80 leading-relaxed">Bukan lagi kayu atau getah berat, melainkan ilusi aroma kulit alami yang bersih, hangat, dan sangat personal sebagai signature Anda.</p>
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