<nav class="navbar" id="navbar" role="navigation" aria-label="Navigasi Utama">
    <div class="navbar__inner">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="navbar__logo" aria-label="Aditya Pratama — Beranda">
            ADITYA<span>.</span>
        </a>

        {{-- Desktop Navigation --}}
        <div class="navbar__nav" role="menubar">
            <a href="#home" class="navbar__link" data-section="home" role="menuitem" aria-label="Home">Home</a>
            <a href="#about" class="navbar__link" data-section="about" role="menuitem" aria-label="About">About</a>
            <a href="#skills" class="navbar__link" data-section="skills" role="menuitem" aria-label="Skills">Skills</a>
            <a href="#services" class="navbar__link" data-section="services" role="menuitem" aria-label="Services">Services</a>
            <a href="#experience" class="navbar__link" data-section="experience" role="menuitem" aria-label="Experience">Experience</a>
            <a href="#contact" class="navbar__link" data-section="contact" role="menuitem" aria-label="Contact">Contact</a>
        </div>

        {{-- Controls (Theme Toggle & CTA) --}}
        <div class="navbar__controls">
            {{-- Dark Mode / Theme Toggle Button --}}
            <button class="navbar__theme-toggle" id="themeToggle" aria-label="Ganti mode tampilan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                </svg>
            </button>

            {{-- Desktop CTA --}}
            <a href="#contact" class="navbar__cta" aria-label="Hubungi Aditya Pratama">
                Hubungi Saya
            </a>

            {{-- Mobile Hamburger --}}
            <button class="navbar__hamburger" id="hamburger" aria-label="Buka navigasi menu" aria-expanded="false" aria-controls="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div>
</nav>

{{-- Mobile Menu Overlay --}}
<div class="navbar__mobile" id="mobileMenu" role="dialog" aria-label="Menu navigasi mobile" aria-modal="true">
    <a href="#home" class="navbar__mobile-link" data-section="home" aria-label="Home">Home</a>
    <a href="#about" class="navbar__mobile-link" data-section="about" aria-label="About">About</a>
    <a href="#skills" class="navbar__mobile-link" data-section="skills" aria-label="Skills">Skills</a>
    <a href="#services" class="navbar__mobile-link" data-section="services" aria-label="Services">Services</a>
    <a href="#experience" class="navbar__mobile-link" data-section="experience" aria-label="Experience">Experience</a>
    <a href="#contact" class="navbar__mobile-link" data-section="contact" aria-label="Contact">Contact</a>
    <a href="#contact" class="navbar__mobile-cta" aria-label="Hubungi Saya">Hubungi Saya →</a>
</div>
