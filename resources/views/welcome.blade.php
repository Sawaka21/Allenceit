<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allenceit</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #FFF8EC; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #5C4033;
            overflow: hidden; 
            will-change: overflow;
        }
        .font-serif-elegant { font-family: 'Playfair Display', serif; }

        /* --- Animasi Blobs Latar --- */
        .blobs-container {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            overflow: hidden; z-index: 0; pointer-events: none;
        }
        .blob {
            position: absolute; border-radius: 50%; filter: blur(100px);
            opacity: 0.55; animation: float 15s infinite alternate ease-in-out;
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

        /* --- Slogan 10 Bahasa --- */
        #slogan-container {
            position: absolute; top: 50%; left: 50%; width: 100%;
            transform: translate(-50%, -50%); display: flex;
            justify-content: center; align-items: center; height: 120px; z-index: 20;
        }
        .phrase-item {
            position: absolute; width: 100%; text-align: center;
            opacity: 0; transform: translateY(40px);
            will-change: transform, opacity;
        }
        #particle-canvas {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 30;
        }

        /* --- TEKS LOGO TERBANG --- */
        #final-text-container {
            position: absolute; top: 50%; left: 50%; width: 100%; text-align: center;
            z-index: 60; opacity: 0; transform: translate(-50%, -40%);
            transition: all 1s cubic-bezier(0.25, 1, 0.5, 1);
            will-change: transform, opacity, top, left;
            text-decoration: none; 
        }
        /* Transisi Font Size Murni untuk Ngecilin Logo */
        #final-brand { 
            transition: font-size 1s cubic-bezier(0.25, 1, 0.5, 1), line-height 1s cubic-bezier(0.25, 1, 0.5, 1); 
            will-change: font-size, line-height; 
        }
        #final-tagline { transition: opacity 0.4s ease; }

        /* --- Layout Home --- */
        #home-layout {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            z-index: 40; opacity: 0; pointer-events: none;
            transition: opacity 1s ease 0.2s; 
            display: flex; flex-direction: column;
        }
        
        #nav-links {
            opacity: 0; transform: translateY(-20px);
            transition: all 0.8s ease 0.6s; 
        }
    </style>
</head>
<body class="antialiased">

    <div id="cursor-aura"></div>
    <canvas id="particle-canvas"></canvas>

    <div class="blobs-container">
        <div class="blob blob-peach"></div>
        <div class="blob blob-mint"></div>
        <div class="blob blob-sky"></div>
        <div class="blob blob-periwinkle"></div>
    </div>

    <div id="slogan-container"></div>

    <!-- LOGO TERBANG (Netap di pojok) -->
    <a href="/" id="final-text-container" class="flex flex-col items-center justify-center cursor-pointer">
        <h1 id="final-brand" class="text-6xl md:text-8xl font-serif-elegant font-bold text-[#5C4033] tracking-tight drop-shadow-md">
            Allenceit
        </h1>
        <p id="final-tagline" class="text-xl md:text-2xl font-light text-[#5C4033] opacity-80 tracking-[0.2em] uppercase mt-4">
            "Every Era is History, Even Today."
        </p>
    </a>

    <div id="home-layout">
        <!-- Navbar menu (Kiri dikosongin buat logo terbang) -->
        <nav class="w-full px-8 md:px-16 py-8 flex justify-end items-center relative z-50">
            <div id="nav-links" class="flex gap-8 text-[#5C4033] font-semibold text-xs tracking-widest uppercase bg-white/40 backdrop-blur-md px-6 py-3 rounded-full border border-white/50 shadow-sm">
                <a href="/" class="text-[#FFB38A] font-bold">HOME</a>
                <a href="/collections" class="hover:text-[#FFB38A] transition-colors">COLLECTIONS</a>
                <a href="/notes" class="hover:text-[#FFB38A] transition-colors">NOTES</a>
                <a href="/story" class="hover:text-[#FFB38A] transition-colors">STORY</a>
            </div>
        </nav>

        <!-- AREA KONTEN (100% Bersih dari Card) -->
        <section class="flex-1 flex flex-col md:flex-row items-center justify-center px-8 md:px-16 max-w-7xl mx-auto w-full relative pt-10 md:pt-0">
            
            <!-- Kiri: Call to Action -->
            <div class="flex-1 flex flex-col items-center md:items-start text-center md:text-left z-10 mb-16 md:mb-0">
                <p class="text-[#FFB38A] font-bold tracking-[0.3em] uppercase text-xs mb-4">SIGNATURE COLLECTION</p>
                <h2 class="text-5xl md:text-7xl font-serif-elegant font-bold text-[#5C4033] leading-tight mb-6">
                    Timeless <br> Elegance.
                </h2>
                <p class="text-base md:text-lg text-[#5C4033] opacity-80 max-w-md mb-8 leading-relaxed">
                    Lebih dari sekadar wewangian, ini adalah sebuah identitas. Diciptakan dari esensi material premium untuk meninggalkan jejak yang tak terlupakan.
                </p>
                <a href="/collections" class="bg-[#5C4033] text-[#FFF8EC] px-8 py-4 rounded-full font-semibold tracking-wider hover:bg-[#3E2723] transition-all hover:shadow-lg hover:scale-105 inline-block text-center text-sm">
                     Explore Collection
                </a>
            </div>
            
            <!-- Kanan: Murni Teks Filosofi (No Box, No Border, No Card) -->
            <div class="flex-1 flex flex-col justify-center items-center md:items-end text-center md:text-right relative z-10 w-full md:pr-8">
                <div class="max-w-md">
                    <h3 class="text-3xl md:text-4xl font-serif-elegant font-bold text-[#5C4033] mb-6 leading-snug">
                        "Aroma adalah memori <br> yang tak terlihat."
                    </h3>
                    <p class="text-sm md:text-base text-[#5C4033] opacity-80 leading-relaxed font-medium">
                        Setiap tetes racikan kami diekstrak murni dari paduan bahan natural terbaik di kelasnya. Diformulasikan khusus untuk melebur sempurna dengan suhu tubuh, menciptakan identitas aroma yang mustahil diduplikasi.
                    </p>
                </div>
            </div>

        </section>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const container = document.getElementById("slogan-container");
            const finalContainer = document.getElementById("final-text-container");
            const finalBrand = document.getElementById("final-brand");
            const finalTagline = document.getElementById("final-tagline");
            const homeLayout = document.getElementById("home-layout");
            const navLinks = document.getElementById("nav-links");
            const cursorAura = document.getElementById("cursor-aura");
            const canvas = document.getElementById("particle-canvas");
            const ctx = canvas.getContext("2d");

            const hasSeenIntro = sessionStorage.getItem("allenceit_intro_played");

            function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
            window.addEventListener('resize', resizeCanvas); resizeCanvas();

            // Cursor Aura
            let isMouseMoving = false;
            document.addEventListener("mousemove", (e) => {
                if (!isMouseMoving) { cursorAura.style.opacity = "1"; isMouseMoving = true; }
                cursorAura.style.left = `${e.clientX}px`; cursorAura.style.top = `${e.clientY}px`;
            });
            document.addEventListener("mouseleave", () => { cursorAura.style.opacity = "0"; isMouseMoving = false; });

            if (hasSeenIntro) {
                // TIAP REFRESH: Langsung siap terbang
                runRapidTransition();
            } else {
                // PERTAMA DATANG: Animasi 10 Bahasa + Meledak
                setTimeout(() => { runFullMasterSequence(); }, 500);
            }

            const phrases = [
                "Thy Scent Beyond All Time", "Dein Duft jenseits aller Zeit",
                "Ton parfum au-delà du temps", "Il tuo profumo oltre ogni tempo",
                "Aromamu Melampaui Segala Waktu", "時を超える汝の香り",
                "汝之香，超越时光", "عطرك يتجاوز كل الأزمان",
                "Твой аромат вне времени", "Tu aroma más allá del tiempo"
            ];

            function animatePhrase(text, speedMs) {
                return new Promise(resolve => {
                    const el = document.createElement('h1');
                    el.className = "phrase-item text-3xl md:text-5xl font-serif-elegant font-semibold text-[#5C4033] tracking-wide drop-shadow-sm";
                    el.innerText = text; container.appendChild(el); void el.offsetWidth;
                    const t = speedMs * 0.3; const p = speedMs * 0.4;
                    el.style.transition = `transform ${t}ms ease-out, opacity ${t}ms ease-out`;
                    el.style.transform = "translateY(0px)"; el.style.opacity = "1";
                    setTimeout(() => {
                        el.style.transition = `transform ${t}ms ease-in, opacity ${t}ms ease-in`;
                        el.style.transform = "translateY(-40px)"; el.style.opacity = "0";
                        setTimeout(() => { el.remove(); resolve(); }, t);
                    }, t + p);
                });
            }

            async function runFullMasterSequence() {
                await animatePhrase(phrases[0], 3500);
                let idx = 1; let spd = 3150; let spins = 0;
                while (spins < 100) {
                    await animatePhrase(phrases[idx % phrases.length], spd);
                    idx++; spins++; spd = Math.max(50, spd * 0.82);
                }
                let finalSpins = 0;
                while (true) {
                    let ti = idx % phrases.length;
                    if (finalSpins >= 3 && ti === 0) break; 
                    await animatePhrase(phrases[ti], spd);
                    idx++; finalSpins++; spd = spd * 1.35;
                }

                const el = document.createElement('h1');
                el.className = "phrase-item text-3xl md:text-5xl font-serif-elegant font-semibold text-[#5C4033] tracking-wide drop-shadow-sm";
                el.innerText = phrases[0]; container.appendChild(el); void el.offsetWidth;
                el.style.transition = "transform 0.6s ease-out, opacity 0.6s ease-out";
                el.style.transform = "translateY(0px)"; el.style.opacity = "1";

                setTimeout(() => { explodeIntoParticles(el); }, 1200);
            }

            let particles = [];
            let colors = ['#5C4033', '#FFD6A5', '#CAFFBF', '#9BF6FF']; 
            class Particle {
                constructor(x, y) {
                    this.x = x; this.y = y; this.speedX = (Math.random() - 0.5) * 12; this.speedY = (Math.random() - 0.5) * 12;
                    this.size = Math.random() * 4 + 1; this.color = colors[Math.floor(Math.random() * colors.length)]; this.life = 1.0; 
                }
                update() { this.x += this.speedX; this.y += this.speedY; this.life -= 0.02; this.size *= 0.96; }
                draw() {
                    ctx.globalAlpha = Math.max(0, this.life); ctx.fillStyle = this.color;
                    ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fill();
                }
            }

            function explodeIntoParticles(targetElement) {
                const rect = targetElement.getBoundingClientRect(); targetElement.style.opacity = "0"; 
                for (let i = 0; i < 150; i++) { particles.push(new Particle(rect.left + Math.random() * rect.width, rect.top + Math.random() * rect.height)); }
                function animParticles() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height); let active = false;
                    for (let i = 0; i < particles.length; i++) {
                        particles[i].update(); particles[i].draw(); if (particles[i].life > 0) active = true;
                    }
                    if (active) requestAnimationFrame(animParticles); else ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
                animParticles();

                setTimeout(() => {
                    finalContainer.style.opacity = "1";
                    finalContainer.style.transform = "translate(-50%, -50%)";
                    setTimeout(() => { transitionToHome(); }, 2500);
                }, 400);
            }

            // FUNGSI INTI TERBANG & NGECILIN UKURAN (BUG FIX MUTLAK)
            function transitionToHome() {
                finalTagline.style.opacity = "0";
                
                let leftPos = window.innerWidth >= 768 ? "64px" : "32px";
                let topPos = "32px";

                finalContainer.style.top = topPos;
                finalContainer.style.left = leftPos;
                finalContainer.style.transform = "translate(0, 0)";
                finalContainer.style.width = "auto";
                finalContainer.style.textAlign = "left";
                finalContainer.classList.remove("items-center", "justify-center");
                finalContainer.classList.add("items-start");
                
                // PAKSA FONT JADI KECIL PAKAI INLINE CSS (Anti Bug Tailwind)
                finalBrand.style.fontSize = "28px";
                finalBrand.style.lineHeight = "32px";

                homeLayout.style.opacity = "1";
                homeLayout.style.pointerEvents = "auto"; 
                navLinks.style.opacity = "1";
                navLinks.style.transform = "translateY(0)";
                
                setTimeout(() => {
                    document.body.style.overflow = "auto";
                    sessionStorage.setItem("allenceit_intro_played", "true");
                }, 1000);
            }

            // FUNGSI REFRESH: DIJAMIN MELAYANG TIAP REFRESH
            function runRapidTransition() {
                container.style.display = "none";
                canvas.style.display = "none";
                
                finalContainer.style.transition = "none";
                finalBrand.style.transition = "none";
                
                // Set awal gede banget di tengah
                finalContainer.style.top = "50%";
                finalContainer.style.left = "50%";
                finalContainer.style.transform = "translate(-50%, -50%)";
                finalContainer.style.opacity = "1";
                finalTagline.style.opacity = "0";
                
                // Bersihin inline style biar ngikutin text-6xl / md:text-8xl bawaan HTML dulu
                finalBrand.style.fontSize = "";
                finalBrand.style.lineHeight = "";

                void finalContainer.offsetWidth; // Refresh browser memory

                // Aktifin transisi
                finalContainer.style.transition = "all 1s cubic-bezier(0.25, 1, 0.5, 1)";
                finalBrand.style.transition = "font-size 1s cubic-bezier(0.25, 1, 0.5, 1), line-height 1s cubic-bezier(0.25, 1, 0.5, 1)";

                // Langsung jalanin terbang & ngecilin font
                setTimeout(() => {
                    transitionToHome();
                }, 100); 
            }
        });
    </script>
</body>
</html>