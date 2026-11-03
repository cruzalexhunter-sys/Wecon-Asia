@extends('layouts.brand')

@section('title', 'Our Vision & Mission | WECON Asia Media Group')
@section('meta-description', 'Learn about WECON Asia\'s vision, mission, and core values led by CEO Joven Barceñas to connect ideas, people, and opportunities across the Asia-Pacific business landscape.')
@section('brand-landing-url', route('home') . '#stay-connected')
@section('brand-landing-target', '_self')
@section('nav-cta-text', 'Stay Connected')

@section('brand-tokens')
<style>
    :root {
        --brand-primary: #1261B5;
        --brand-secondary: #0B2B55;
        --brand-subtle: rgba(18, 97, 181, 0.08);
        --brand-border: rgba(18, 97, 181, 0.2);
        --brand-glow: rgba(18, 97, 181, 0.25);
        --gold-accent: #C8962A;
    }

    /* Hero */
    .vm-hero {
        position: relative;
        padding: 7.5rem 0 4.5rem;
        background: radial-gradient(circle at 20% 20%, rgba(18, 97, 181, 0.12) 0%, rgba(255, 255, 255, 0) 60%),
                    linear-gradient(180deg, #F0F6FD 0%, #FFFFFF 100%);
        border-bottom: 1px solid var(--border);
        overflow: hidden;
    }
    .vm-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .vm-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
    }
    .vm-breadcrumb a {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.2s;
    }
    .vm-breadcrumb a:hover {
        color: var(--brand-primary);
    }
    .vm-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.95rem;
        background: #FFFFFF;
        border: 1px solid var(--brand-border);
        border-radius: 9999px;
        color: var(--brand-primary);
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        box-shadow: 0 2px 8px rgba(18, 97, 181, 0.08);
        margin-bottom: 1.25rem;
    }
    .vm-hero-title {
        font-size: clamp(2.4rem, 4.5vw, 3.8rem);
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -0.03em;
        color: var(--navy);
        margin-bottom: 1.5rem;
        max-width: 900px;
    }
    .vm-hero-title .gradient-text {
        background: linear-gradient(135deg, var(--blue) 0%, #0284c7 60%, var(--gold-accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .vm-hero-lead {
        font-size: 1.2rem;
        line-height: 1.7;
        color: var(--text-body);
        max-width: 820px;
    }

    /* Vision & Mission Dual Grid */
    .vm-dual-section {
        padding: 5rem 0;
        background: #FFFFFF;
    }
    .vm-dual-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2.5rem;
    }
    .vm-card {
        border-radius: 24px;
        padding: 3rem 2.75rem;
        border: 1px solid var(--border);
        box-shadow: 0 10px 30px -4px rgba(11, 43, 85, 0.06);
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .vm-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 40px -8px rgba(11, 43, 85, 0.12);
    }
    .vm-card-vision {
        background: linear-gradient(145deg, #071C38 0%, #0B2B55 100%);
        color: #FFFFFF;
        border-color: #123D75;
    }
    .vm-card-mission {
        background: #FFFFFF;
        border: 2px solid var(--brand-border);
    }
    .vm-card-pill {
        display: inline-block;
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 0.3rem 0.85rem;
        border-radius: 9999px;
        margin-bottom: 1.5rem;
    }
    .vm-card-vision .vm-card-pill {
        background: rgba(200, 150, 42, 0.2);
        color: var(--gold-accent);
        border: 1px solid rgba(200, 150, 42, 0.4);
    }
    .vm-card-mission .vm-card-pill {
        background: var(--blue-subtle);
        color: var(--brand-primary);
        border: 1px solid var(--brand-border);
    }
    .vm-card-title {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 1.25rem;
        line-height: 1.2;
    }
    .vm-card-vision .vm-card-title { color: #FFFFFF; }
    .vm-card-mission .vm-card-title { color: var(--navy); }
    .vm-card-text {
        font-size: 1.12rem;
        line-height: 1.7;
        margin-bottom: 2rem;
    }
    .vm-card-vision .vm-card-text { color: #E2E8F0; }
    .vm-card-mission .vm-card-text { color: var(--text-body); }

    .vm-card-points {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .vm-card-point {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.95rem;
        font-weight: 600;
    }
    .vm-card-vision .vm-card-point { color: #F1F5F9; }
    .vm-card-mission .vm-card-point { color: var(--text-heading); }
    .vm-point-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.75rem;
    }
    .vm-card-vision .vm-point-icon {
        background: var(--gold-accent);
        color: #071C38;
    }
    .vm-card-mission .vm-point-icon {
        background: var(--brand-primary);
        color: #FFFFFF;
    }

    /* CEO Commitment Box */
    .ceo-statement-box {
        margin-top: 3.5rem;
        background: #F8FAFC;
        border: 1px solid var(--border);
        border-left: 5px solid var(--brand-primary);
        border-radius: 16px;
        padding: 2.25rem 2.5rem;
        display: flex;
        gap: 2rem;
        align-items: center;
    }
    .ceo-badge-mark {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: var(--blue-subtle);
        border: 2px solid var(--brand-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--brand-primary);
        flex-shrink: 0;
    }
    .ceo-badge-mark svg {
        width: 32px;
        height: 32px;
    }
    .ceo-statement-quote {
        font-size: 1.1rem;
        line-height: 1.65;
        color: var(--navy);
        font-style: italic;
        margin-bottom: 0.5rem;
    }
    .ceo-statement-author {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text-muted);
    }
    .ceo-statement-author strong {
        color: var(--brand-primary);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .vm-dual-grid {
            grid-template-columns: 1fr;
        }
        .ceo-statement-box {
            flex-direction: column;
            text-align: center;
            padding: 2rem;
        }
    }
    @media (max-width: 600px) {
        .vm-container {
            padding: 0 1.25rem;
        }
        .vm-hero {
            padding: 5.5rem 0 3rem;
        }
        .vm-hero-title {
            font-size: clamp(1.85rem, 5.5vw, 2.4rem);
        }
        .vm-card {
            padding: 2rem 1.35rem;
            border-radius: 18px;
        }
        .vm-card-title {
            font-size: 1.6rem;
        }
        .ceo-statement-box {
            padding: 1.75rem 1.25rem;
            margin-top: 2.5rem;
        }
    }
</style>
@endsection

@section('content')

<!-- ===== HERO: VISION & MISSION ===== -->
<section class="vm-hero">
    <div class="vm-container">
        <nav class="vm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">WECON Asia</a>
            <span>/</span>
            <a href="{{ route('home') }}#about">About Us</a>
            <span>/</span>
            <span style="color: var(--navy); font-weight: 600;">Vision & Mission</span>
        </nav>

        <div class="vm-hero-badge">
            <span>Purpose & Core Principles</span>
        </div>

        <h1 class="vm-hero-title">
            Empowering Asia's Leaders Through <br>
            <span class="gradient-text">Purpose, Insight & Collaboration</span>
        </h1>

        <p class="vm-hero-lead">
            WECON Asia Media Group exists to bridge geographic, technological, and strategic boundaries across Asia-Pacific — connecting enterprise ideas, people, and opportunities to catalyze sustainable business growth.
        </p>
    </div>
</section>

<!-- ===== DUAL PRESENTATION: VISION & MISSION ===== -->
<section class="vm-dual-section">
    <div class="vm-container">
        <div class="vm-dual-grid">
            <!-- OUR VISION -->
            <div class="vm-card vm-card-vision reveal" style="transition-delay: 0.05s">
                <span class="vm-card-pill">Our North Star</span>
                <h2 class="vm-card-title">Our Vision</h2>
                <p class="vm-card-text">
                    To be the definitive Asia-Pacific media, events, and business intelligence ecosystem that empowers industries, breaks cross-border barriers, and inspires transformative economic progress.
                </p>

                <ul class="vm-card-points">
                    <li class="vm-card-point">
                        <span class="vm-point-icon">&#x2714;</span>
                        <span>Pan-Asian Executive Reach & Collaboration</span>
                    </li>
                    <li class="vm-card-point">
                        <span class="vm-point-icon">&#x2714;</span>
                        <span>Benchmark Industry Excellence Across Sectors</span>
                    </li>
                    <li class="vm-card-point">
                        <span class="vm-point-icon">&#x2714;</span>
                        <span>Trusted Regional Business Intelligence</span>
                    </li>
                </ul>
            </div>

            <!-- OUR MISSION -->
            <div class="vm-card vm-card-mission reveal" style="transition-delay: 0.12s">
                <span class="vm-card-pill">Our Daily Commitment</span>
                <h2 class="vm-card-title">Our Mission</h2>
                <p class="vm-card-text">
                    To connect ideas, people, and transformative opportunities by delivering fearless industry journalism, producing premier executive summits, recognizing stellar peer achievements, and cultivating high-trust business communities.
                </p>

                <ul class="vm-card-points">
                    <li class="vm-card-point">
                        <span class="vm-point-icon">&#x2714;</span>
                        <span>Convening Leaders & Cross-Border Thinkers</span>
                    </li>
                    <li class="vm-card-point">
                        <span class="vm-point-icon">&#x2714;</span>
                        <span>Democratizing Actionable Enterprise Knowledge</span>
                    </li>
                    <li class="vm-card-point">
                        <span class="vm-point-icon">&#x2714;</span>
                        <span>Celebrating Innovation on the Global Stage</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- CEO Perspective Statement -->
        <div class="ceo-statement-box reveal" style="transition-delay: 0.18s">
            <div class="ceo-badge-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </div>
            <div>
                <p class="ceo-statement-quote">
                    &ldquo;Our vision and mission are rooted in accountability and real-world value. When we bring Marketing, Technology, and Human Capital leaders into constructive dialogue, we accelerate answers to Asia's most pivotal enterprise challenges.&rdquo;
                </p>
                <div class="ceo-statement-author">
                    — <strong>Joven Barceñas</strong>, Founder & CEO, WECON Asia Media Group, Inc.
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ===== CALL TO ACTION STRIP ===== -->
<section style="padding: 4.5rem 0; background: linear-gradient(135deg, var(--navy) 0%, #123D75 100%); color: #FFFFFF; text-align: center;">
    <div class="vm-container">
        <h2 style="font-size: 2.2rem; font-weight: 900; margin-bottom: 1rem; color: #FFFFFF;">
            Collaborate with WECON Asia
        </h2>
        <p style="max-width: 650px; margin: 0 auto 2rem; color: #E2E8F0; font-size: 1.05rem; line-height: 1.6;">
            Discover how your organization can partner with our publications, participate in regional summits, or submit for industry recognition.
        </p>
        <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('home') }}#contact" class="btn btn-brand" style="background: var(--gold-accent); color: #071C38; font-weight: 800;" onclick="document.getElementById('modal-contact-team').classList.add('open'); document.body.style.overflow='hidden'; return false;">
                Connect with Our Leadership &rarr;
            </a>
            <a href="{{ route('our-story') }}" class="btn" style="background: rgba(255,255,255,0.12); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.25);">
                Read Our Story
            </a>
        </div>
    </div>
</section>

@endsection
