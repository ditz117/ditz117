@extends('layouts.app')

@section('title', 'Aditya Pratama — Web Developer')
@section('meta_description', 'Portfolio Aditya Pratama, Web Developer dan mahasiswa Teknik Informatika Universitas Muhammadiyah Riau dengan pengalaman lebih dari 2 tahun dalam pengembangan website dan sistem berbasis web.')

@section('content')

{{-- ====================================================
     HERO SECTION
     ==================================================== --}}
<section class="hero" id="home" aria-label="Bagian Utama Hero">
    <div class="hero__bg-grid" aria-hidden="true"></div>
    <div class="hero__bg-glow" aria-hidden="true"></div>

    <div class="container">
        <div class="hero__inner hero__inner--centered">

            {{-- Top Headline Header --}}
            <div class="hero__header reveal">
                <h1 class="hero__name">Aditya Pratama</h1>
                <div class="hero__role">
                    <span id="typingRole"></span><span class="typing-cursor" aria-hidden="true">|</span>
                </div>
            </div>

            {{-- Center Main Profile Image Banner --}}
            <div class="hero__banner reveal reveal-delay-1">
                <div class="hero__banner-frame">
                    <img
                        src="{{ asset('assets/images/hero-banner.png') }}"
                        alt="Aditya Pratama — Web Developer dengan background code"
                        loading="eager"
                    >
                </div>
            </div>

            {{-- Hero Details: Status, Quick Links, CV, Bio --}}
            <div class="hero__details reveal reveal-delay-2">

                {{-- Status Indicator --}}
                <div class="hero__status-label">
                    <span class="hero__status-pulse" aria-hidden="true"></span>
                    TERSEDIA UNTUK PROYEK BARU
                </div>

                {{-- Quick Social Links --}}
                <div class="hero__quick-links">
                    <a href="https://github.com/250401048-glitch" target="_blank" rel="noopener noreferrer" class="hero__quick-link">GitHub</a>
                    <a href="https://www.linkedin.com/in/aditya-pratama-29028b429?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank" rel="noopener noreferrer" class="hero__quick-link">LinkedIn</a>
                    <a href="mailto:250401048@student.umri.ac.id" class="hero__quick-link">Email</a>
                </div>


                {{-- Main Bio Paragraph --}}
                <p class="hero__bio">
                    Mahasiswa Teknik Informatika Universitas Muhammadiyah Riau yang memiliki pengalaman lebih dari 2 tahun dalam pengembangan website dan sistem berbasis web.
                </p>

            </div>

        </div>
    </div>
</section>

{{-- ====================================================
     INTRO SECTION
     ==================================================== --}}
<section class="intro" aria-label="Pengenalan Singkat">
    <div class="container">
        <h2 class="intro__headline reveal">
            Mengubah ide menjadi<br>
            <span>pengalaman digital.</span>
        </h2>
        <p class="intro__description reveal reveal-delay-1">
            Saya senang mengubah ide menjadi website dan sistem digital yang modern, fungsional, responsive, dan mudah digunakan.
        </p>
    </div>
</section>

{{-- ====================================================
     MARQUEE TICKER BANNER 01 — TENTANG SAYA
     ==================================================== --}}
<div class="marquee-ticker" aria-hidden="true">
    <div class="marquee-ticker__track">
        <div class="marquee-ticker__content">
            <span>01. TENTANG SAYA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>ABOUT ME</span>
            <span class="marquee-ticker__star">✳</span>
            <span>MAHASISWA TEKNIK INFORMATIKA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>UNIVERSITAS MUHAMMADIYAH RIAU</span>
            <span class="marquee-ticker__star">✳</span>
            <span>2+ YEARS EXPERIENCE</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
        <div class="marquee-ticker__content">
            <span>01. TENTANG SAYA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>ABOUT ME</span>
            <span class="marquee-ticker__star">✳</span>
            <span>MAHASISWA TEKNIK INFORMATIKA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>UNIVERSITAS MUHAMMADIYAH RIAU</span>
            <span class="marquee-ticker__star">✳</span>
            <span>2+ YEARS EXPERIENCE</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
    </div>
</div>

{{-- ====================================================
     ABOUT SECTION
     ==================================================== --}}
<section class="about section" id="about" aria-label="Tentang saya">
    <div class="container">

        <div class="about__grid">

            {{-- Left: Profile Photo --}}
            <div class="about__photo-side reveal">
                <div class="about__photo-frame">
                    <img
                        src="{{ asset('assets/images/profile.aditya.jpeg') }}"
                        alt="Foto profil Aditya Pratama di kebun teh"
                        loading="lazy"
                        class="about__photo-img"
                    >
                    <div class="about__photo-badge">
                        <span class="about__photo-badge-dot" aria-hidden="true"></span>
                        Tersedia
                    </div>
                </div>
            </div>

            {{-- Right: Text + Info Cards --}}
            <div>
                <span class="section-label reveal">Tentang Saya</span>
                <h2 class="section-heading reveal reveal-delay-1">Siapa Saya</h2>

                <div class="about__text">
                    <p class="reveal reveal-delay-2">
                        Saya Aditya Pratama, mahasiswa Teknik Informatika Universitas Muhammadiyah Riau dengan pengalaman lebih dari 2 tahun dalam pengembangan website dan sistem berbasis web.
                    </p>
                    <p class="reveal reveal-delay-3">
                        Saya memiliki ketertarikan pada frontend development, backend development, database, serta pengembangan aplikasi menggunakan Laravel.
                    </p>
                    <p class="reveal reveal-delay-4">
                        Selama proses belajar dan mengembangkan berbagai project, saya terus meningkatkan kemampuan dalam membangun solusi digital yang tidak hanya menarik secara visual tetapi juga memiliki fungsi yang jelas dan mudah digunakan.
                    </p>
                </div>

                {{-- Info Cards --}}
                <div class="about__info-cards">

                    {{-- Education --}}
                    <div class="about__card reveal reveal-delay-1">
                        <div class="about__card-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <div class="about__card-label">Pendidikan</div>
                        <div class="about__card-title">Teknik Informatika</div>
                        <div class="about__card-subtitle">Universitas Muhammadiyah Riau</div>
                    </div>

                    {{-- Experience --}}
                    <div class="about__card reveal reveal-delay-2">
                        <div class="about__card-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2"/>
                                <path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                            </svg>
                        </div>
                        <div class="about__card-label">Pengalaman</div>
                        <div class="about__card-title">2+ Tahun</div>
                        <div class="about__card-subtitle">Pengembangan Web</div>
                    </div>

                    {{-- Focus --}}
                    <div class="about__card reveal reveal-delay-3">
                        <div class="about__card-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </div>
                        <div class="about__card-label">Fokus</div>
                        <div class="about__card-title">Pengembangan Web</div>
                        <div class="about__card-subtitle">Frontend & Backend</div>
                    </div>

                    {{-- Specialization --}}
                    <div class="about__card reveal reveal-delay-4">
                        <div class="about__card-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="16 18 22 12 16 6"/>
                                <polyline points="8 6 2 12 8 18"/>
                            </svg>
                        </div>
                        <div class="about__card-label">Spesialisasi</div>
                        <div class="about__card-title">Laravel</div>
                        <div class="about__card-subtitle">Fullstack Development</div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

{{-- ====================================================
     MARQUEE TICKER BANNER 02 — KEAHLIAN & TEKNOLOGI
     ==================================================== --}}
<div class="marquee-ticker marquee-ticker--subtle" aria-hidden="true">
    <div class="marquee-ticker__track">
        <div class="marquee-ticker__content">
            <span>02. KEAHLIAN & TEKNOLOGI</span>
            <span class="marquee-ticker__star">✳</span>
            <span>SKILLS & TECH STACK</span>
            <span class="marquee-ticker__star">✳</span>
            <span>FRONTEND DEVELOPMENT</span>
            <span class="marquee-ticker__star">✳</span>
            <span>BACKEND & DATABASE</span>
            <span class="marquee-ticker__star">✳</span>
            <span>LARAVEL FRAMEWORK</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
        <div class="marquee-ticker__content">
            <span>02. KEAHLIAN & TEKNOLOGI</span>
            <span class="marquee-ticker__star">✳</span>
            <span>SKILLS & TECH STACK</span>
            <span class="marquee-ticker__star">✳</span>
            <span>FRONTEND DEVELOPMENT</span>
            <span class="marquee-ticker__star">✳</span>
            <span>BACKEND & DATABASE</span>
            <span class="marquee-ticker__star">✳</span>
            <span>LARAVEL FRAMEWORK</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
    </div>
</div>

{{-- ====================================================
     SKILLS SECTION
     ==================================================== --}}
<section class="skills section" id="skills" aria-label="Keahlian dan teknologi">
    <div class="container">

        <span class="section-label reveal">Keahlian</span>
        <h2 class="section-heading reveal reveal-delay-1">Keahlian & Teknologi</h2>
        <p class="section-subheading reveal reveal-delay-2">Tools dan teknologi yang saya gunakan untuk membangun produk digital.</p>

        <div class="skills__categories">

            {{-- Frontend --}}
            <div class="reveal">
                <div class="skills__category-header">
                    <p class="skills__category-label">Frontend</p>
                    <div class="skills__category-line"></div>
                </div>
                <div class="skills__grid" role="list">

                    <div class="skill-card" role="listitem" aria-label="HTML5">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#e34c26"><path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.565-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z"/></svg>
                        </span>
                        <span class="skill-card__name">HTML5</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="CSS3">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#1572b6"><path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm17.09 4.413L5.41 4.41l.213 2.622 10.125.002-.255 2.716h-6.64l.24 2.573h6.182l-.366 3.523-2.91.804-2.956-.81-.188-2.11h-2.61l.29 3.855L12 19.288l5.373-1.53L18.59 4.413z"/></svg>
                        </span>
                        <span class="skill-card__name">CSS3</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="JavaScript">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#f7df1e"><path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z"/></svg>
                        </span>
                        <span class="skill-card__name">JavaScript</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="React">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#61dafb"><path d="M14.23 12.004a2.236 2.236 0 01-2.235 2.236 2.236 2.236 0 01-2.236-2.236 2.236 2.236 0 012.235-2.236 2.236 2.236 0 012.236 2.236zm2.648-10.69c-1.346 0-3.107.96-4.888 2.622-1.78-1.653-3.542-2.602-4.887-2.602-.41 0-.783.093-1.106.278-1.375.793-1.683 3.264-.973 6.365C1.98 8.917 0 10.42 0 12.004c0 1.59 1.99 3.097 5.043 4.03-.704 3.113-.39 5.588.988 6.38.32.187.69.275 1.102.275 1.345 0 3.107-.96 4.888-2.624 1.78 1.654 3.542 2.603 4.887 2.603.41 0 .783-.09 1.106-.275 1.374-.792 1.683-3.263.973-6.365C22.02 15.096 24 13.59 24 12.004c0-1.59-1.99-3.097-5.043-4.032.704-3.11.39-5.587-.988-6.38-.318-.184-.688-.277-1.092-.278zm-.005 1.09v.006c.225 0 .406.044.558.127.666.382.955 1.835.73 3.704-.054.46-.142.945-.25 1.44-.96-.236-2.006-.417-3.107-.534-.66-.905-1.345-1.727-2.035-2.447 1.592-1.48 3.087-2.292 4.105-2.295zm-9.77.02c1.012 0 2.514.808 4.11 2.28-.686.72-1.37 1.537-2.02 2.442-1.107.117-2.154.298-3.113.538-.112-.49-.195-.964-.254-1.42-.23-1.868.054-3.32.714-3.707.19-.09.4-.127.563-.132zm4.882 3.05c.455.468.91.992 1.36 1.564-.44-.02-.89-.034-1.345-.034-.46 0-.915.01-1.36.034.44-.572.895-1.096 1.345-1.565zM12 8.1c.74 0 1.477.034 2.202.093.406.582.802 1.203 1.183 1.86.372.64.71 1.29 1.018 1.946-.308.655-.646 1.31-1.013 1.95-.38.66-.773 1.288-1.18 1.87-.728.063-1.466.098-2.21.098-.74 0-1.477-.035-2.202-.093-.406-.582-.802-1.204-1.183-1.86-.372-.64-.71-1.29-1.018-1.946.303-.657.646-1.313 1.013-1.954.38-.66.773-1.286 1.18-1.868.728-.064 1.466-.098 2.21-.098zm-3.635.254c-.24.377-.48.763-.704 1.16-.225.39-.435.782-.635 1.174-.265-.656-.49-1.31-.676-1.947.64-.15 1.315-.283 2.015-.386zm7.26 0c.695.103 1.365.23 2.006.387-.18.632-.405 1.282-.66 1.933-.2-.39-.41-.783-.64-1.174-.225-.392-.465-.774-.705-1.146zm3.063.675c.484.15.944.317 1.375.498 1.732.74 2.852 1.706 2.852 2.476-.005.768-1.13 1.74-2.87 2.475-.42.18-.88.342-1.354.493-.28-.958-.646-1.956-1.1-2.98.45-1.017.81-2.01 1.097-2.964zm-13.395.004c.278.96.645 1.957 1.1 2.98-.45 1.017-.812 2.01-1.1 2.966-.484-.15-.944-.318-1.37-.5-1.732-.737-2.852-1.706-2.852-2.474 0-.768 1.13-1.735 2.873-2.474.42-.18.88-.342 1.349-.498zm11.872 9.864c.225 1.876-.063 3.346-.726 3.737-.186.108-.398.16-.607.155-1.012 0-2.514-.807-4.11-2.28.686-.72 1.37-1.536 2.02-2.44 1.107-.118 2.154-.3 3.113-.54.11.49.19.963.25 1.416-.004.004-.004.004 0 .004h.06zm-9.77.02c-.45 1.016-.803 2.01-1.097 2.96-.485-.148-.946-.317-1.375-.498-1.732-.74-2.852-1.706-2.852-2.476.005-.768 1.13-1.74 2.87-2.475.42-.18.88-.342 1.354-.492.28.958.646 1.956 1.1 2.98zm4.882 2.032c-.44.572-.895 1.096-1.345 1.565-.455-.468-.91-.993-1.36-1.564.44.02.89.034 1.345.034.46-.003.915-.013 1.36-.035z"/></svg>
                        </span>
                        <span class="skill-card__name">React</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="Tailwind CSS">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#38bdf8"><path d="M12.001 4.8c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624C13.666 10.618 15.027 12 18.001 12c3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C16.337 6.182 14.976 4.8 12.001 4.8zm-6 7.2c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624 1.177 1.194 2.538 2.576 5.512 2.576 3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C10.337 13.382 8.976 12 6.001 12z"/></svg>
                        </span>
                        <span class="skill-card__name">Tailwind CSS</span>
                    </div>

                </div>
            </div>

            {{-- Backend --}}
            <div class="reveal">
                <div class="skills__category-header">
                    <p class="skills__category-label">Backend</p>
                    <div class="skills__category-line"></div>
                </div>
                <div class="skills__grid" role="list">

                    <div class="skill-card" role="listitem" aria-label="PHP">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#777bb4"><path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.22 7.476a3.26 3.26 0 01-.767.748c-.29.19-.644.334-1.062.43-.417.097-.91.145-1.482.145H3.814l.42-2.18H3l.195-1.002h1.23l.24-1.235H3.45l.197-1.006h3.583c.72 0 1.248.187 1.583.56.336.373.433.935.294 1.686-.133.696-.41 1.24-.83 1.633zm3.077-2.183h-.963l-.59 3.027H9.266l1.254-6.415h1.042l-.304 1.562h1.008c.754 0 1.295.155 1.623.465.328.31.432.794.313 1.452l-.59 2.936h-1.065l.567-2.91c.055-.287.03-.496-.076-.627-.107-.13-.316-.196-.627-.196l-.354.706zm8.1 1.002h-2.97l-.2 1.02h2.97l-.2 1.002h-4.025l1.254-6.416h4.025l-.197 1.006h-2.97l-.196 1.004h2.97z"/></svg>
                        </span>
                        <span class="skill-card__name">PHP</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="Laravel">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#FF2D20"><path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.008-.01.014-.026.023-.038.011-.015.022-.023.033-.035.01-.012.02-.025.033-.034.016-.01.033-.016.05-.024.012-.006.02-.014.032-.018L4.978.076a.383.383 0 01.38 0l4.478 2.58a.383.383 0 01.19.327v4.916l3.751-2.16V1.004a.381.381 0 01.19-.327l4.479-2.58a.382.382 0 01.38 0l4.476 2.58a.38.38 0 01.19.327l-.001 4.427zM9.1 8.65L5.52 6.572 9.1 4.494l3.58 2.078L9.1 8.65zm4.523-5.743L9.961.578 6.4 2.653l3.562 2.07 3.661-2.116zm-8.458 5.117L1.6 5.886V20.08l3.565 2.06V8.024zm.756 13.379l3.572-2.073V6.27L5.921 8.03v13.373zm8.139-8.195l-3.567-2.056v4.15l3.567-2.095zm3.942.553L14.5 11.438v13.573l3.502-2.024V8.508zm-3.942 9.35L14 20.07v-4.15l-3.94 2.303V17.858zm3.942-8.796L14.5 9.32v4.16l3.502-2.016zm-.754 13.52l3.565-2.061V8.03l-3.565 2.07v11.483z"/></svg>
                        </span>
                        <span class="skill-card__name">Laravel</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="Node.js">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#339933"><path d="M11.998 24c-.321 0-.641-.084-.922-.247l-2.936-1.737c-.438-.245-.224-.332-.08-.383.585-.203.703-.25 1.328-.605.065-.037.151-.023.218.017l2.256 1.339c.082.045.198.045.272 0l8.795-5.076c.082-.047.134-.141.134-.238V6.921c0-.099-.053-.192-.137-.242l-8.791-5.072c-.081-.047-.189-.047-.271 0L3.075 6.68c-.085.05-.139.145-.139.243v10.15c0 .097.053.189.137.235l2.409 1.392c1.307.654 2.108-.116 2.108-.891V7.787c0-.142.114-.253.256-.253h1.115c.139 0 .255.111.255.253v10.021c0 1.745-.95 2.745-2.604 2.745-.508 0-.909 0-2.026-.551L2.28 18.675c-.57-.329-.922-.944-.922-1.604V6.921c0-.66.351-1.275.922-1.603l8.795-5.082c.557-.315 1.296-.315 1.848 0l8.794 5.082c.57.329.924.944.924 1.603v10.15c0 .659-.354 1.273-.924 1.604l-8.794 5.078c-.28.164-.601.247-.925.247zm2.718-7.001c-3.855 0-4.663-1.772-4.663-3.259 0-.142.114-.253.256-.253h1.138c.127 0 .233.091.252.217.172 1.161.685 1.748 3.017 1.748 1.857 0 2.648-.42 2.648-1.404 0-.568-.224-.99-3.117-1.273-2.416-.238-3.91-.773-3.91-2.709 0-1.785 1.504-2.848 4.027-2.848 2.833 0 4.236.984 4.412 3.097a.255.255 0 01-.065.198.249.249 0 01-.191.083h-1.143a.253.253 0 01-.247-.199c-.277-1.226-.946-1.619-2.766-1.619-2.036 0-2.271.709-2.271 1.241 0 .644.28.833 3.022 1.196 2.715.36 4.001.87 4.001 2.769-.001 1.93-1.611 3.014-4.419 3.014z"/></svg>
                        </span>
                        <span class="skill-card__name">Node.js</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="REST API">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="none" stroke="var(--gold-light)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 11-6.219-8.56"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                        </span>
                        <span class="skill-card__name">REST API</span>
                    </div>

                </div>
            </div>

            {{-- Database --}}
            <div class="reveal">
                <div class="skills__category-header">
                    <p class="skills__category-label">Database</p>
                    <div class="skills__category-line"></div>
                </div>
                <div class="skills__grid" role="list">

                    <div class="skill-card" role="listitem" aria-label="MySQL">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#4479A1"><path d="M16.405 5.501c-.115 0-.193.014-.274.033v.013h.014c.054.104.146.18.214.273.054.107.1.214.154.32l.014-.015c.094-.066.14-.172.14-.333-.04-.047-.046-.094-.08-.133-.04-.04-.107-.06-.182-.158zM5.77 18.695h-.927a50.854 50.854 0 00-.27-4.41h-.008l-1.41 4.41H2.45l-1.4-4.41h-.01a72.892 72.892 0 00-.195 4.41H0c.055-1.966.192-3.81.41-5.53h1.15l1.335 4.064h.008l1.347-4.064h1.095c.242 2.015.384 3.86.428 5.53zm4.017-4.08c-.378 2.045-.876 3.533-1.492 4.46-.482.716-1.01 1.073-1.583 1.073-.153 0-.34-.046-.566-.138v-.494c.11.017.24.026.386.026.268 0 .483-.075.647-.222.197-.18.295-.382.295-.605 0-.155-.077-.47-.23-.944L6.23 14.615h.91l.727 2.36c.164.536.233.91.205 1.123.4-1.064.678-2.227.835-3.483zm12.325 4.08h-2.63v-5.53h.885v4.85h1.745zm-3.32.135l-1.016-.5c.09-.076.177-.158.255-.25.433-.506.648-1.258.648-2.253 0-1.83-.718-2.746-2.155-2.746-.704 0-1.254.232-1.65.697-.43.508-.646 1.256-.646 2.245 0 .972.19 1.686.574 2.14.38.45.97.675 1.77.675.359 0 .68-.06.96-.18zm-1.88-1.652c-.16.26-.404.39-.73.39-.368 0-.627-.13-.78-.39-.153-.26-.228-.684-.228-1.275 0-1.21.34-1.816 1.02-1.816.682 0 1.02.605 1.02 1.816 0 .59-.1 1.015-.302 1.275z"/></svg>
                        </span>
                        <span class="skill-card__name">MySQL</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="PostgreSQL">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#4169E1"><path d="M17.128 0a10.134 10.134 0 00-2.755.403C13.325.7 12.324 1.352 12 1.555c-.324-.203-1.325-.856-2.373-1.152A10.134 10.134 0 006.872 0C3.437 0 0 2.046 0 7.102c0 3.204 1.658 6.257 4.064 6.257.75 0 1.48-.201 1.866-.643.317-.36.427-.797.448-1.223.027-.608-.044-1.42-.044-1.42-.068-.67-.097-1.428.2-1.961.098-.178.206-.32.248-.524.059-.28.01-.556-.023-.726-.049-.257-.07-.427-.07-.427.061-1.12 1.24-1.38 1.79-1.38.44 0 .96.19 1.172.385.4.36.573.81.573 1.59 0 .428-.07 1.002-.07 1.002-.07.68.008 1.398.195 1.942.174.51.536 1.063 1.126 1.063.588 0 .95-.553 1.125-1.063.187-.544.265-1.262.195-1.942 0 0-.07-.574-.07-1.002 0-.78.173-1.23.573-1.59.213-.196.732-.385 1.172-.385.55 0 1.729.26 1.79 1.38 0 0-.021.17-.07.427-.032.17-.082.446-.022.726.042.205.15.346.247.524.298.533.27 1.291.2 1.961 0 0-.07.812-.043 1.42.02.426.13.863.447 1.223.386.442 1.116.643 1.866.643 2.406 0 4.064-3.053 4.064-6.257C24 2.046 20.563 0 17.128 0zm-5.09 13.476c-.292-.264-.558-.387-.682-.387-.123 0-.39.123-.682.387-.137.123-.345.304-.467.54-.017.03-.028.052-.04.078a15.85 15.85 0 01-.034.2c-.052.293-.126.713-.126 1.23 0 .89.15 1.95.462 2.77.47 1.24 1.27 2.062 2.077 2.062.806 0 1.604-.823 2.076-2.062.31-.82.463-1.88.463-2.77 0-.517-.075-.937-.127-1.23a15.85 15.85 0 01-.034-.2c-.012-.026-.023-.047-.04-.077-.122-.237-.33-.418-.466-.54z"/></svg>
                        </span>
                        <span class="skill-card__name">PostgreSQL</span>
                    </div>

                </div>
            </div>

            {{-- Perangkat / Tools --}}
            <div class="reveal">
                <div class="skills__category-header">
                    <p class="skills__category-label">Tools</p>
                    <div class="skills__category-line"></div>
                </div>
                <div class="skills__grid" role="list">

                    <div class="skill-card" role="listitem" aria-label="Git">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#F05032"><path d="M23.546 10.93L13.067.452c-.604-.603-1.582-.603-2.188 0L8.708 2.627l2.76 2.76c.645-.215 1.379-.07 1.889.441.516.515.658 1.258.438 1.9l2.658 2.66c.645-.223 1.387-.078 1.9.435.721.72.721 1.884 0 2.604-.719.719-1.881.719-2.6 0-.539-.541-.674-1.337-.404-1.996L12.86 8.955v6.525c.176.086.342.203.488.348.713.721.713 1.883 0 2.6-.719.721-1.889.721-2.609 0-.719-.719-.719-1.879 0-2.598.182-.18.387-.316.605-.406V8.835c-.217-.091-.424-.222-.6-.401-.545-.545-.676-1.342-.396-2.009L7.636 3.7.45 10.881c-.6.605-.6 1.584 0 2.189l10.48 10.477c.604.604 1.582.604 2.186 0l10.43-10.43c.605-.603.605-1.582 0-2.187"/></svg>
                        </span>
                        <span class="skill-card__name">Git</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="GitHub">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#E8EDF5"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        </span>
                        <span class="skill-card__name">GitHub</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="VS Code">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#007ACC"><path d="M23.15 2.587L18.21.21a1.494 1.494 0 00-1.705.29l-9.46 8.63-4.12-3.128a.999.999 0 00-1.276.057L.327 7.261A1 1 0 00.326 8.74L3.899 12 .326 15.26a1 1 0 00.001 1.479L1.65 17.94a.999.999 0 001.276.057l4.12-3.128 9.46 8.63a1.492 1.492 0 001.704.29l4.942-2.377A1.5 1.5 0 0024 20.06V3.939a1.5 1.5 0 00-.85-1.352zm-5.146 14.861L10.826 12l7.178-5.448v10.896z"/></svg>
                        </span>
                        <span class="skill-card__name">VS Code</span>
                    </div>

                    <div class="skill-card" role="listitem" aria-label="Figma">
                        <span class="skill-card__icon" aria-hidden="true">
                            <svg class="skill-icon" viewBox="0 0 24 24" fill="#F24E1E"><path d="M15.852 8.981h-4.588V0h4.588c2.476 0 4.49 2.014 4.49 4.49s-2.014 4.491-4.49 4.491zM12.735 7.51h3.117c1.665 0 3.019-1.355 3.019-3.019s-1.355-3.019-3.019-3.019h-3.117V7.51zm0 1.471H8.148c-2.476 0-4.49-2.014-4.49-4.49S5.672 0 8.148 0h4.588v8.981zm-4.587-7.51c-1.665 0-3.019 1.355-3.019 3.019s1.354 3.02 3.019 3.02h3.117V1.471H8.148zm4.587 15.019H8.148c-2.476 0-4.49-2.014-4.49-4.49s2.014-4.49 4.49-4.49h4.588v8.98zM8.148 8.981c-1.665 0-3.019 1.355-3.019 3.019s1.355 3.019 3.019 3.019h3.117V8.981H8.148zM8.172 24c-2.489 0-4.515-2.014-4.515-4.49s2.014-4.49 4.49-4.49h4.588v4.441c0 2.503-2.047 4.539-4.563 4.539zm-.024-7.51a3.023 3.023 0 00-3.019 3.019c0 1.665 1.365 3.019 3.044 3.019 1.705 0 3.093-1.376 3.093-3.068v-2.97H8.148zm7.704 0h-.098c-2.476 0-4.49-2.014-4.49-4.49s2.014-4.49 4.49-4.49c2.476 0 4.49 2.014 4.49 4.49s-2.014 4.49-4.392 4.49zm-.098-7.509c-1.665 0-3.019 1.355-3.019 3.019s1.355 3.019 3.019 3.019c1.665 0 3.019-1.355 3.019-3.019s-1.354-3.019-3.019-3.019z"/></svg>
                        </span>
                        <span class="skill-card__name">Figma</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


{{-- ====================================================
     MARQUEE TICKER BANNER 04 — LAYANAN SAYA
     ==================================================== --}}
<div class="marquee-ticker marquee-ticker--subtle" aria-hidden="true">
    <div class="marquee-ticker__track">
        <div class="marquee-ticker__content">
            <span>04. LAYANAN SAYA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>WHAT I CAN BUILD</span>
            <span class="marquee-ticker__star">✳</span>
            <span>WEBSITE DEVELOPMENT</span>
            <span class="marquee-ticker__star">✳</span>
            <span>LARAVEL APPLICATIONS</span>
            <span class="marquee-ticker__star">✳</span>
            <span>DATABASE & API</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
        <div class="marquee-ticker__content">
            <span>04. LAYANAN SAYA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>WHAT I CAN BUILD</span>
            <span class="marquee-ticker__star">✳</span>
            <span>WEBSITE DEVELOPMENT</span>
            <span class="marquee-ticker__star">✳</span>
            <span>LARAVEL APPLICATIONS</span>
            <span class="marquee-ticker__star">✳</span>
            <span>DATABASE & API</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
    </div>
</div>

{{-- ====================================================
     SERVICES SECTION
     ==================================================== --}}
<section class="services section" id="services" aria-label="Layanan yang ditawarkan">
    <div class="container">

        <span class="section-label reveal">Layanan</span>
        <h2 class="section-heading reveal reveal-delay-1">Apa yang Bisa Saya Bangun</h2>

        <div class="services__grid">

            <div class="service-item reveal reveal-delay-1">
                <div class="service-item__number">01</div>
                <div class="service-item__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <path d="M3 9h18M9 21V9"/>
                    </svg>
                </div>
                <h3 class="service-item__title">Website Development</h3>
                <p class="service-item__desc">Membangun website modern, responsive, dan mudah digunakan untuk kebutuhan personal, organisasi, maupun bisnis.</p>
            </div>

            <div class="service-item reveal reveal-delay-2">
                <div class="service-item__number">02</div>
                <div class="service-item__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="16 18 22 12 16 6"/>
                        <polyline points="8 6 2 12 8 18"/>
                    </svg>
                </div>
                <h3 class="service-item__title">Laravel Development</h3>
                <p class="service-item__desc">Mengembangkan aplikasi web menggunakan Laravel dan PHP dengan struktur yang rapi dan scalable.</p>
            </div>

            <div class="service-item reveal reveal-delay-3">
                <div class="service-item__number">03</div>
                <div class="service-item__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h3 class="service-item__title">Web Application</h3>
                <p class="service-item__desc">Membangun aplikasi berbasis web sesuai kebutuhan dan alur kerja pengguna.</p>
            </div>

            <div class="service-item reveal reveal-delay-1">
                <div class="service-item__number">04</div>
                <div class="service-item__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <ellipse cx="12" cy="5" rx="9" ry="3"/>
                        <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/>
                        <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>
                    </svg>
                </div>
                <h3 class="service-item__title">Sistem Informasi</h3>
                <p class="service-item__desc">Mengembangkan sistem informasi untuk membantu pengelolaan data dan proses kerja menjadi lebih terstruktur.</p>
            </div>

            <div class="service-item reveal reveal-delay-2">
                <div class="service-item__number">05</div>
                <div class="service-item__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2"/>
                        <path d="M8 21h8M12 17v4"/>
                    </svg>
                </div>
                <h3 class="service-item__title">Frontend Development</h3>
                <p class="service-item__desc">Mengubah konsep desain menjadi interface website yang responsive dan interaktif.</p>
            </div>

            <div class="service-item reveal reveal-delay-3">
                <div class="service-item__number">06</div>
                <div class="service-item__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="service-item__title">Backend & Database</h3>
                <p class="service-item__desc">Membangun backend, API, database, authentication, dan pengelolaan data.</p>
            </div>

        </div>
    </div>
</section>

{{-- ====================================================
     MARQUEE TICKER BANNER 05 — PENGALAMAN KERJA
     ==================================================== --}}
<div class="marquee-ticker" aria-hidden="true">
    <div class="marquee-ticker__track">
        <div class="marquee-ticker__content">
            <span>05. PENGALAMAN KERJA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>2+ YEARS EXPERIENCE</span>
            <span class="marquee-ticker__star">✳</span>
            <span>FREELANCE & COLLABORATION</span>
            <span class="marquee-ticker__star">✳</span>
            <span>FULLSTACK DEVELOPER</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
        <div class="marquee-ticker__content">
            <span>05. PENGALAMAN KERJA</span>
            <span class="marquee-ticker__star">✳</span>
            <span>2+ YEARS EXPERIENCE</span>
            <span class="marquee-ticker__star">✳</span>
            <span>FREELANCE & COLLABORATION</span>
            <span class="marquee-ticker__star">✳</span>
            <span>FULLSTACK DEVELOPER</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
    </div>
</div>

{{-- ====================================================
     EXPERIENCE SECTION
     ==================================================== --}}
<section class="experience section" id="experience" aria-label="Pengalaman dan status">
    <div class="container">
        <div class="experience__inner">

            {{-- Left --}}
            <div>
                <span class="section-label reveal">Pengalaman</span>
                <h2 class="experience__headline reveal reveal-delay-1">
                    <span>2+</span> Tahun Mengembangkan Aplikasi Web.
                </h2>
                <p class="experience__description reveal reveal-delay-2">
                    Lebih dari 2 tahun mempelajari, mengembangkan, dan mengerjakan berbagai project website serta sistem berbasis web.
                </p>

                <div class="experience__stats">
                    <div class="stat-item reveal reveal-delay-1">
                        <span class="stat-item__number" data-counter="2" data-suffix="+">2+</span>
                        <span class="stat-item__label">Tahun Pengalaman</span>
                    </div>
                    <div class="stat-item reveal reveal-delay-2">
                        <span class="stat-item__number" data-counter="10" data-suffix="+">10+</span>
                        <span class="stat-item__label">Project</span>
                    </div>
                    <div class="stat-item reveal reveal-delay-3">
                        <span class="stat-item__number" style="-webkit-text-fill-color: unset; background: none; color: var(--gold-light); font-size: 1.8rem;">Beragam</span>
                        <span class="stat-item__label">Teknologi</span>
                    </div>
                </div>
            </div>

            {{-- Right --}}
            <div class="experience__cards">

                <div class="exp-card reveal reveal-delay-1">
                    <div class="exp-card__tag">Saat Ini</div>
                    <div class="exp-card__title">Menempuh Pendidikan Teknik Informatika</div>
                    <div class="exp-card__items">
                        <span class="exp-card__item">Teknik Informatika</span>
                        <span class="exp-card__item">Universitas Muhammadiyah Riau</span>
                    </div>
                </div>

                <div class="exp-card reveal reveal-delay-2">
                    <div class="exp-card__tag">Terbuka Untuk</div>
                    <div class="exp-card__title">Tersedia untuk Kolaborasi & Freelance</div>
                    <div class="exp-card__items">
                        <span class="exp-card__item">Freelance</span>
                        <span class="exp-card__item">Kolaborasi</span>
                        <span class="exp-card__item">Project Web</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

{{-- ====================================================
     MARQUEE TICKER BANNER 06 — MULAI DISKUSI
     ==================================================== --}}
<div class="marquee-ticker marquee-ticker--subtle" aria-hidden="true">
    <div class="marquee-ticker__track">
        <div class="marquee-ticker__content">
            <span>06. MULAI DISKUSI</span>
            <span class="marquee-ticker__star">✳</span>
            <span>LET'S BUILD SOMETHING MEANINGFUL</span>
            <span class="marquee-ticker__star">✳</span>
            <span>AVAILABLE FOR FREELANCE</span>
            <span class="marquee-ticker__star">✳</span>
            <span>CONTACT ME</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
        <div class="marquee-ticker__content">
            <span>06. MULAI DISKUSI</span>
            <span class="marquee-ticker__star">✳</span>
            <span>LET'S BUILD SOMETHING MEANINGFUL</span>
            <span class="marquee-ticker__star">✳</span>
            <span>AVAILABLE FOR FREELANCE</span>
            <span class="marquee-ticker__star">✳</span>
            <span>CONTACT ME</span>
            <span class="marquee-ticker__star">✳</span>
        </div>
    </div>
</div>

{{-- ====================================================
     CONTACT SECTION
     ==================================================== --}}
<section class="contact section" id="contact" aria-label="Bagian kontak">
    <div class="container">

        <div class="contact__header">
            <h2 class="contact__headline reveal">Punya ide?</h2>
            <p class="contact__subheadline reveal reveal-delay-1">Mari bangun sesuatu yang berdampak.</p>
            <p class="contact__desc reveal reveal-delay-2">
                Punya ide website, sistem informasi, atau project digital? Mari berdiskusi dan mencari solusi terbaik untuk mewujudkannya.
            </p>
        </div>

        <div class="contact__grid">

            {{-- Contact Info --}}
            <div class="contact__info">

                <a href="mailto:250401048@student.umri.ac.id" class="contact-info-item reveal reveal-delay-1" style="text-decoration: none; color: inherit;" aria-label="Kirim Email">
                    <div class="contact-info-item__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <div class="contact-info-item__content">
                        <div class="contact-info-item__label">Email</div>
                        <div class="contact-info-item__value">250401048@student.umri.ac.id</div>
                    </div>
                </a>

                <a href="https://wa.me/6288279093586" target="_blank" rel="noopener noreferrer" class="contact-info-item reveal reveal-delay-2" style="text-decoration: none; color: inherit;" aria-label="Hubungi via WhatsApp">
                    <div class="contact-info-item__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <div class="contact-info-item__content">
                        <div class="contact-info-item__label">WhatsApp</div>
                        <div class="contact-info-item__value">088279093586</div>
                    </div>
                </a>

                <a href="https://github.com/250401048-glitch" target="_blank" rel="noopener noreferrer" class="contact-info-item reveal reveal-delay-3" style="text-decoration: none; color: inherit;" aria-label="Profil GitHub">
                    <div class="contact-info-item__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                        </svg>
                    </div>
                    <div class="contact-info-item__content">
                        <div class="contact-info-item__label">GitHub</div>
                        <div class="contact-info-item__value">github.com/250401048-glitch</div>
                    </div>
                </a>

                <a href="https://www.instagram.com/aditboboy_117?stkn=MXJ3ZWVrM3B3eGlpbw%3D%3D&utm_source=qr" target="_blank" rel="noopener noreferrer" class="contact-info-item reveal reveal-delay-3" style="text-decoration: none; color: inherit;" aria-label="Profil Instagram">
                    <div class="contact-info-item__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </div>
                    <div class="contact-info-item__content">
                        <div class="contact-info-item__label">Instagram</div>
                        <div class="contact-info-item__value">@aditboboy_117</div>
                    </div>
                </a>

                <a href="https://www.linkedin.com/in/aditya-pratama-29028b429?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank" rel="noopener noreferrer" class="contact-info-item reveal reveal-delay-4" style="text-decoration: none; color: inherit;" aria-label="Profil LinkedIn">
                    <div class="contact-info-item__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </div>
                    <div class="contact-info-item__content">
                        <div class="contact-info-item__label">LinkedIn</div>
                        <div class="contact-info-item__value">Aditya Pratama</div>
                    </div>
                </a>

            </div>

            {{-- Contact Form --}}
            <div class="contact__form-wrapper reveal reveal-delay-1">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success" role="alert" id="successAlert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="alert alert-error" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        Mohon periksa dan perbaiki input berikut.
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" id="contactForm" novalidate>
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">
                                Nama Lengkap <span aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-input @error('name') is-invalid @enderror"
                                placeholder="Nama lengkap Anda"
                                value="{{ old('name') }}"
                                required
                                aria-required="true"
                                aria-describedby="name-error"
                                autocomplete="name"
                            >
                            @error('name')
                                <p class="form-error" id="name-error" role="alert">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">
                                Alamat Email <span aria-hidden="true">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input @error('email') is-invalid @enderror"
                                placeholder="email@anda.com"
                                value="{{ old('email') }}"
                                required
                                aria-required="true"
                                aria-describedby="email-error"
                                autocomplete="email"
                            >
                            @error('email')
                                <p class="form-error" id="email-error" role="alert">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">
                            Subjek <span aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            class="form-input @error('subject') is-invalid @enderror"
                            placeholder="Topik yang ingin dibahas"
                            value="{{ old('subject') }}"
                            required
                            aria-required="true"
                            aria-describedby="subject-error"
                        >
                        @error('subject')
                            <p class="form-error" id="subject-error" role="alert">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="message">
                            Pesan <span aria-hidden="true">*</span>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            class="form-textarea @error('message') is-invalid @enderror"
                            placeholder="Ceritakan ide atau project Anda..."
                            required
                            aria-required="true"
                            aria-describedby="message-error message-counter"
                        >{{ old('message') }}</textarea>
                        <small id="message-counter" style="color: var(--text-muted); font-size: 11px; display: block; text-align: right; margin-top: 4px;">
                            <span id="charCounter">0</span>/5000
                        </small>
                        @error('message')
                            <p class="form-error" id="message-error" role="alert">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn" aria-label="Kirim pesan — Mulai Diskusi">
                        Mulai Diskusi
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                    </button>

                </form>

            </div>

        </div>
    </div>
</section>

{{-- Floating Action Contact Widget --}}
<a href="#contact" class="floating-chat-btn" aria-label="Buka formulir kontak cepat">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
    </svg>
</a>

@endsection
