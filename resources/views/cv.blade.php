@extends('layouts.app')

@section('title', 'Aditya Pratama — Web Developer & Informatics Engineering Student')
@section('meta_description', 'Portfolio dan CV Aditya Pratama, mahasiswa Teknik Informatika dan Web Developer yang berfokus pada Web Development, UI/UX, dan Software Development.')

@section('content')

<div class="cv-page">
    <div class="container">

        {{-- Flash / Notification Message --}}
        @if (session('success'))
            <div class="cv-alert cv-alert--info reveal" role="alert">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ====================================================
             1. HEADER / PROFILE BANNER
             ==================================================== --}}
        <header class="cv-header reveal" id="home">
            <div class="cv-header__glow" aria-hidden="true"></div>
            
            <div class="cv-header__inner">
                <div class="cv-header__avatar-wrapper">
                    <div class="cv-header__avatar">
                        <span>AP</span>
                    </div>
                    <span class="cv-header__status-badge" title="Tersedia untuk proyek">
                        <span class="cv-header__pulse"></span> Active
                    </span>
                </div>

                <div class="cv-header__content">
                    <h1 class="cv-header__name">{{ $cvData['profile']['name'] }}</h1>
                    
                    <div class="cv-header__roles">
                        @foreach ($cvData['profile']['roles'] as $role)
                            <span class="cv-header__role-chip">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                {{ $role }}
                            </span>
                        @endforeach
                    </div>

                    <p class="cv-header__bio">
                        {{ $cvData['profile']['bio_short'] }}
                    </p>

                    <div class="cv-header__actions">
                        <a href="{{ route('cv.download') }}" class="cv-btn cv-btn--primary" aria-label="Download CV Aditya Pratama PDF">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            Download CV
                        </a>

                        <a href="{{ route('home') }}" class="cv-btn cv-btn--secondary" aria-label="Lihat Portfolio">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                            View Portfolio
                        </a>

                        <a href="#contact" class="cv-btn cv-btn--outline" aria-label="Hubungi Aditya Pratama">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            Contact Me
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- ====================================================
             2. PROFIL SECION
             ==================================================== --}}
        <section class="cv-section reveal" id="about" aria-labelledby="heading-about">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <h2 id="heading-about" class="cv-section__title">PROFIL PROFESIONAL</h2>
            </div>
            <div class="cv-card cv-card--glass">
                <p class="cv-profile__text">
                    {{ $cvData['profile']['bio_full'] }}
                </p>
            </div>
        </section>

        {{-- ====================================================
             3. EXPERIENCE SECTION (WORK)
             ==================================================== --}}
        <section class="cv-section reveal" id="experience" aria-labelledby="heading-experience">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </div>
                <h2 id="heading-experience" class="cv-section__title">PENGALAMAN KERJA</h2>
            </div>

            <div class="cv-timeline">
                @foreach ($cvData['experience'] as $exp)
                    <div class="cv-timeline__item">
                        <div class="cv-timeline__marker"></div>
                        <div class="cv-timeline__content cv-card">
                            <div class="cv-timeline__header">
                                <div>
                                    <h3 class="cv-timeline__role">{{ $exp['role'] }}</h3>
                                    @if ($exp['company'])
                                        <p class="cv-timeline__company">{{ $exp['company'] }}</p>
                                    @else
                                        <span class="cv-badge cv-badge--blue">Freelance / Independen</span>
                                    @endif
                                </div>
                                <span class="cv-timeline__period">{{ $exp['period'] }}</span>
                            </div>
                            <ul class="cv-list">
                                @foreach ($exp['points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             4. PROJECT EXPERIENCE SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="projects" aria-labelledby="heading-projects">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                </div>
                <h2 id="heading-projects" class="cv-section__title">PROJECT EXPERIENCE</h2>
            </div>

            <div class="cv-projects-grid">
                @foreach ($cvData['projects'] as $project)
                    <div class="cv-project-card cv-card">
                        <div class="cv-project-card__top">
                            <span class="cv-project-card__tag">{{ $project['id'] }}</span>
                            <div class="cv-project-card__links">
                                @if ($project['view_url'])
                                    <a href="{{ $project['view_url'] }}" target="_blank" rel="noopener noreferrer" class="cv-project-card__link" title="Lihat Project">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    </a>
                                @else
                                    <span class="cv-project-card__link cv-project-card__link--disabled" title="URL Belum Tersedia">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    </span>
                                @endif

                                @if ($project['github_url'])
                                    <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener noreferrer" class="cv-project-card__link" title="GitHub Repository">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                    </a>
                                @else
                                    <span class="cv-project-card__link cv-project-card__link--disabled" title="GitHub Belum Tersedia">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <h3 class="cv-project-card__title">{{ $project['title'] }}</h3>
                        <p class="cv-project-card__desc">{{ $project['description'] }}</p>

                        <div class="cv-project-card__tech">
                            @foreach ($project['technology'] as $tech)
                                <span class="cv-chip cv-chip--tech">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             5. ORGANIZATION SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="organization" aria-labelledby="heading-organization">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h2 id="heading-organization" class="cv-section__title">PENGALAMAN ORGANISASI</h2>
            </div>

            <div class="cv-timeline">
                @foreach ($cvData['organization'] as $org)
                    <div class="cv-timeline__item">
                        <div class="cv-timeline__marker"></div>
                        <div class="cv-timeline__content cv-card">
                            <div class="cv-timeline__header">
                                <h3 class="cv-timeline__role">{{ $org['name'] }}</h3>
                                <span class="cv-timeline__period">{{ $org['year'] }}</span>
                            </div>
                            <ul class="cv-list">
                                @foreach ($org['points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             6. KEPANITIAAN SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="committees" aria-labelledby="heading-committees">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                </div>
                <h2 id="heading-committees" class="cv-section__title">PENGALAMAN KEPANITIAAN</h2>
            </div>

            <div class="cv-grid-2">
                @foreach ($cvData['committees'] as $comm)
                    <div class="cv-card">
                        <div class="cv-card__header">
                            <h3 class="cv-card__title">{{ $comm['title'] }}</h3>
                            <span class="cv-badge cv-badge--blue">{{ $comm['period'] }}</span>
                        </div>
                        <ul class="cv-list">
                            @foreach ($comm['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             7. EDUCATION SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="education" aria-labelledby="heading-education">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
                <h2 id="heading-education" class="cv-section__title">RIWAYAT PENDIDIKAN</h2>
            </div>

            <div class="cv-grid-2">
                @foreach ($cvData['education'] as $edu)
                    <div class="cv-card cv-card--highlight">
                        <div class="cv-card__header">
                            <div>
                                <h3 class="cv-card__title">{{ $edu['institution'] }}</h3>
                                <p class="cv-card__subtitle">{{ $edu['degree'] }}</p>
                            </div>
                            <span class="cv-timeline__period">{{ $edu['period'] }}</span>
                        </div>

                        @if (!empty($edu['courses']))
                            <div class="cv-card__courses">
                                <p class="cv-card__label">Mata Kuliah / Fokus Pembelajaran:</p>
                                <div class="cv-chips-group">
                                    @foreach ($edu['courses'] as $course)
                                        <span class="cv-chip cv-chip--course">{{ $course }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             8. SKILLS SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="skills" aria-labelledby="heading-skills">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
                <h2 id="heading-skills" class="cv-section__title">KEAHLIAN & TEKNOLOGI</h2>
            </div>

            <div class="cv-skills-grid">
                @foreach ($cvData['skills'] as $category => $items)
                    <div class="cv-skill-category cv-card">
                        <h3 class="cv-skill-category__title">{{ $category }}</h3>
                        <div class="cv-chips-group">
                            @foreach ($items as $skill)
                                <span class="cv-chip cv-chip--skill">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             9. CERTIFICATIONS SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="certifications" aria-labelledby="heading-certifications">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                </div>
                <h2 id="heading-certifications" class="cv-section__title">SERTIFIKASI & PELATIHAN</h2>
            </div>

            <div class="cv-grid-2">
                @foreach ($cvData['certifications'] as $cert)
                    <div class="cv-card cv-card--editable">
                        <div class="cv-card__header">
                            <div>
                                <h3 class="cv-card__title">{{ $cert['title'] }}</h3>
                                <p class="cv-card__subtitle">{{ $cert['issuer'] }}</p>
                            </div>
                            <span class="cv-timeline__period">{{ $cert['year'] }}</span>
                        </div>
                        <span class="cv-badge cv-badge--muted">{{ $cert['status'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             10. ACHIEVEMENTS SECTION
             ==================================================== --}}
        <section class="cv-section reveal" id="achievements" aria-labelledby="heading-achievements">
            <div class="cv-section__header">
                <div class="cv-section__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/></svg>
                </div>
                <h2 id="heading-achievements" class="cv-section__title">PRESTASI & PENGHARGAAN</h2>
            </div>

            <div class="cv-grid-1">
                @foreach ($cvData['achievements'] as $ach)
                    <div class="cv-card cv-card--editable">
                        <div class="cv-card__header">
                            <div>
                                <h3 class="cv-card__title">{{ $ach['title'] }}</h3>
                                <p class="cv-card__subtitle">{{ $ach['issuer'] }}</p>
                            </div>
                            <span class="cv-timeline__period">{{ $ach['year'] }}</span>
                        </div>
                        <p class="cv-card__desc">{{ $ach['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ====================================================
             11. CONTACT SECTION
             ==================================================== --}}
        <section class="cv-section cv-section--contact reveal" id="contact" aria-labelledby="heading-contact">
            <div class="cv-card cv-card--contact">
                <div class="cv-contact__inner">
                    <div class="cv-contact__info">
                        <span class="cv-badge cv-badge--cyan">GET IN TOUCH</span>
                        <h2 id="heading-contact" class="cv-contact__name">{{ $cvData['contact']['name'] }}</h2>
                        <p class="cv-contact__role">{{ $cvData['contact']['role'] }}</p>
                        <p class="cv-contact__text">
                            Tertarik untuk berkolaborasi, mendiskusikan proyek, atau mengajukan tawaran pekerjaan? Kontak saya melalui informasi di bawah ini.
                        </p>
                    </div>

                    <div class="cv-contact__grid">
                        {{-- Email --}}
                        <a href="mailto:{{ $cvData['contact']['email'] }}" class="cv-contact-item">
                            <div class="cv-contact-item__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div class="cv-contact-item__content">
                                <span class="cv-contact-item__label">Email</span>
                                <span class="cv-contact-item__value">{{ $cvData['contact']['email'] }}</span>
                            </div>
                        </a>

                        {{-- WhatsApp --}}
                        <a href="{{ $cvData['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="cv-contact-item">
                            <div class="cv-contact-item__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <div class="cv-contact-item__content">
                                <span class="cv-contact-item__label">WhatsApp</span>
                                <span class="cv-contact-item__value">{{ $cvData['contact']['whatsapp'] }}</span>
                            </div>
                        </a>

                        {{-- Instagram --}}
                        @if(!empty($cvData['contact']['instagram_url']))
                        <a href="{{ $cvData['contact']['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="cv-contact-item">
                            <div class="cv-contact-item__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            </div>
                            <div class="cv-contact-item__content">
                                <span class="cv-contact-item__label">Instagram</span>
                                <span class="cv-contact-item__value">{{ $cvData['contact']['instagram'] }}</span>
                            </div>
                        </a>
                        @endif

                        {{-- GitHub --}}
                        @if(!empty($cvData['contact']['github_url']))
                        <a href="{{ $cvData['contact']['github_url'] }}" target="_blank" rel="noopener noreferrer" class="cv-contact-item">
                            <div class="cv-contact-item__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                            </div>
                            <div class="cv-contact-item__content">
                                <span class="cv-contact-item__label">GitHub</span>
                                <span class="cv-contact-item__value">{{ $cvData['contact']['github'] }}</span>
                            </div>
                        </a>
                        @endif

                        {{-- LinkedIn --}}
                        <a href="{{ $cvData['contact']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="cv-contact-item">
                            <div class="cv-contact-item__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </div>
                            <div class="cv-contact-item__content">
                                <span class="cv-contact-item__label">LinkedIn</span>
                                <span class="cv-contact-item__value">Aditya Pratama</span>
                            </div>
                        </a>

                        {{-- Portfolio Link --}}
                        <a href="{{ $cvData['contact']['portfolio'] }}" class="cv-contact-item">
                            <div class="cv-contact-item__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            </div>
                            <div class="cv-contact-item__content">
                                <span class="cv-contact-item__label">Portfolio</span>
                                <span class="cv-contact-item__value">Visit Main Portfolio</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

@endsection
