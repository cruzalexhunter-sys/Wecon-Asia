@extends('layouts.brand')

@section('title', 'Our Story | WECON ASIA Media Group')
@section('meta-description', 'Discover the story, mission, and leadership behind WECON ASIA Media Group, founded by CEO Joven Barceñas to connect ideas, people, and opportunities across APAC.')
@section('brand-landing-url', route('home') . '#stay-connected')
@section('brand-landing-target', '_self')
@section('nav-cta-text', 'Stay connected')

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

    /* Hero Styling */
    .story-hero {
        position: relative;
        padding: 7.5rem 0 4.5rem;
        background: radial-gradient(circle at 80% 20%, rgba(18, 97, 181, 0.12) 0%, rgba(255, 255, 255, 0) 60%),
                    linear-gradient(180deg, #F0F6FD 0%, #FFFFFF 100%);
        border-bottom: 1px solid var(--border);
        overflow: hidden;
    }
    .story-hero-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .story-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
    }
    .story-breadcrumb a {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.2s;
    }
    .story-breadcrumb a:hover {
        color: var(--brand-primary);
    }
    .story-hero-badge {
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
    .story-hero-title {
        font-size: clamp(2.4rem, 4.5vw, 3.8rem);
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -0.03em;
        color: var(--navy);
        margin-bottom: 1.5rem;
        max-width: 900px;
    }
    .story-hero-title .gradient-text {
        background: linear-gradient(135deg, var(--blue) 0%, #0284c7 60%, var(--gold-accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .story-hero-lead {
        font-size: 1.2rem;
        line-height: 1.7;
        color: var(--text-body);
    }

    /* CEO Spotlight Section */
    .ceo-section {
        padding: 5rem 0;
        background: #FFFFFF;
    }
    .ceo-card {
        background: linear-gradient(135deg, #071C38 0%, #0B2B55 50%, #123D75 100%);
        border-radius: 28px;
        padding: 3.5rem;
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 45px -10px rgba(11, 43, 85, 0.28);
    }
    .ceo-card::before {
        content: '';
        position: absolute;
        top: -120px;
        right: -120px;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(200, 150, 42, 0.22) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .ceo-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 3.5rem;
        align-items: stretch;
        position: relative;
        z-index: 2;
    }
    .ceo-portrait-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        height: 100%;
    }
    .ceo-avatar-frame {
        flex: 1 1 auto;
        min-height: 0;
        aspect-ratio: 9 / 16;
        max-width: 100%;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.05) 100%);
        border: 2px solid rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        position: relative;
        overflow: hidden;
    }
    .ceo-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        display: block;
    }
    .ceo-avatar-badge {
        position: absolute;
        bottom: 12px;
        z-index: 2;
        background: var(--gold-accent);
        color: #071C38;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 0.2rem 0.75rem;
        border-radius: 9999px;
        letter-spacing: 0.05em;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
    }
    .ceo-name {
        font-size: 1.6rem;
        font-weight: 900;
        color: #FFFFFF;
        margin-bottom: 0.25rem;
    }
    .ceo-role {
        font-size: 0.92rem;
        color: #93C5FD;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .ceo-company {
        font-size: 0.8rem;
        color: #CBD5E1;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .ceo-content-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .ceo-quote-mark {
        font-family: Georgia, serif;
        font-size: 4rem;
        line-height: 1;
        color: var(--gold-accent);
        opacity: 0.6;
        margin-bottom: -1rem;
    }
    .ceo-quote-text {
        font-size: 1.35rem;
        line-height: 1.6;
        font-weight: 500;
        color: #F8FAFC;
        margin-bottom: 1.75rem;
        font-style: italic;
    }
    .ceo-bio-text {
        font-size: 0.96rem;
        line-height: 1.75;
        color: #CBD5E1;
        margin-bottom: 1.25rem;
    }
    .ceo-signature-block {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }
    .ceo-tagline {
        font-size: 0.85rem;
        color: var(--gold-accent);
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    /* Milestones Section Header */
    .milestones-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 3.5rem;
    }
    .milestones-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.95rem;
        background: var(--blue-subtle);
        border: 1px solid var(--brand-border);
        border-radius: 9999px;
        color: var(--brand-primary);
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.85rem;
    }
    .milestones-title {
        font-size: clamp(2rem, 3.2vw, 2.75rem);
        font-weight: 900;
        color: var(--navy);
        letter-spacing: -0.02em;
        margin-bottom: 0.75rem;
        line-height: 1.2;
    }
    .milestones-desc {
        font-size: 1.05rem;
        color: var(--text-body);
        line-height: 1.65;
        margin: 0 auto;
    }

    /* Timeline Section */
    .timeline-section {
        padding: 5rem 0;
        background: #FFFFFF;
        border-top: 1px solid var(--border);
    }
    .timeline-container {
        max-width: 820px;
        margin: 0 auto;
        position: relative;
    }
    .timeline-track {
        position: absolute;
        top: 10px;
        bottom: 10px;
        left: 11px;
        width: 3px;
        background: linear-gradient(180deg, var(--brand-primary) 0%, #38BDF8 50%, var(--gold-accent) 100%);
        border-radius: 9999px;
    }
    .timeline-item {
        position: relative;
        padding-left: 54px;
        margin-bottom: 3rem;
    }
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    .timeline-dot {
        position: absolute;
        left: 0;
        top: 2px;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 4px solid var(--brand-primary);
        box-shadow: 0 0 0 4px rgba(18, 97, 181, 0.15);
        z-index: 2;
    }
    .timeline-item:last-child .timeline-dot {
        border-color: var(--gold-accent);
        box-shadow: 0 0 0 4px rgba(200, 150, 42, 0.2);
    }
    .timeline-year {
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--brand-primary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.35rem;
    }
    .timeline-heading {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }
    .timeline-body {
        font-size: 0.96rem;
        color: var(--text-body);
        line-height: 1.65;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .ceo-grid {
            grid-template-columns: 1fr;
            gap: 2.5rem;
        }
        .ceo-avatar-frame {
            flex: none;
            width: 260px;
            height: auto;
            aspect-ratio: 9 / 16;
        }
        .ceo-card {
            padding: 2.5rem 1.75rem;
        }
    }
    @media (max-width: 600px) {
        .timeline-item {
            padding-left: 44px;
        }
        .timeline-track {
            left: 9px;
        }
        .timeline-dot {
            width: 21px;
            height: 21px;
            border-width: 3px;
        }
    }
</style>
@endsection

@section('content')

<!-- ===== HERO: OUR STORY ===== -->
<section class="story-hero">
    <div class="story-hero-container">
        <nav class="story-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">WECON ASIA</a>
            <span>/</span>
            <a href="{{ route('home') }}#about">About Us</a>
            <span>/</span>
            <span style="color: var(--navy); font-weight: 600;">Our Story</span>
        </nav>

        <div class="story-hero-badge">
            <span>The WECON ASIA Heritage</span>
        </div>

        <h1 class="story-hero-title">
            Connecting Asia's Leaders to <br>
            <span class="gradient-text">Shape Tomorrow's Industries</span>
        </h1>

        <p class="story-hero-lead">
            WECON ASIA Media Group was founded on a singular conviction: that Asia-Pacific's rapid economic dynamism deserves a media, events, and business intelligence ecosystem that is authentically regional, intellectually rigorous, and focused on real-world impact.
        </p>

    </div>
</section>

<!-- ===== CEO & FOUNDER SPOTLIGHT ===== -->
<section class="ceo-section">
    <div class="story-hero-container">
        <div class="ceo-card reveal">
            <div class="ceo-grid">
                <!-- CEO Portrait / Identity -->
                <div class="ceo-portrait-col">
                    <div class="ceo-avatar-frame">
                        <img src="{{ asset('images/JOVEN_LI PROFILE.png') }}" alt="Joven Barceñas - Founder &amp; CEO" class="ceo-avatar-img">
                        <span class="ceo-avatar-badge">Founder &amp; CEO</span>
                    </div>
                    <h2 class="ceo-name">Joven Barceñas</h2>
                    <div class="ceo-role">Founder & Chief Executive Officer</div>
                    <div class="ceo-company">WECON ASIA Media Group, Inc.</div>
                </div>

                <!-- CEO Message & Narrative -->
                <div class="ceo-content-col">
                    <div class="ceo-quote-mark">&ldquo;</div>
                    <blockquote class="ceo-quote-text">
                        At WECON ASIA, our purpose extends far beyond reporting headlines. We exist to convene the thinkers, innovators, and enterprise leaders who are actively defining Asia-Pacific's commercial future — giving them the platforms and cross-border connectivity they need to thrive.
                    </blockquote>
                    <p class="ceo-bio-text">
                        Founded by <strong>Joven Barceñas</strong>, WECON ASIA originated with a clear observation: while Asia Pacific was witnessing unprecedented commercial and technological transformation, regional business leaders often operated in isolated regional silos without a cohesive intelligence and networking bridge.
                    </p>
                    <p class="ceo-bio-text">
                        Under Joven's strategic direction, WECON ASIA has evolved from launching <em>MARKETECH APAC</em> into an interconnected media group encompassing <em>UpTech Media</em> and <em>HR Forward Asia</em>. Today, WECON ASIA stands as a premier platform for high-level summits, benchmark industry awards, and forward-looking journalism that champions Asian excellence on the global stage.
                    </p>
                    <div class="ceo-signature-block">
                        <span class="ceo-tagline">&#x2714; Leadership Grounded in Purpose & Impact</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TIMELINE / JOURNEY ===== -->
<section class="timeline-section">
    <div class="story-hero-container">
        <!-- Milestones Header -->
        <div class="milestones-header reveal">
            <span class="milestones-tag">Our Milestones</span>
            <h2 class="milestones-title">The Journey of Growth</h2>
            <p class="milestones-desc">
                Key chapters in WECON ASIA's continuous trajectory of regional expansion and industry impact.
            </p>
        </div>

        <div class="timeline-container">
            <div class="timeline-track"></div>

            <!-- 2020 -->
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2020</div>
                <h3 class="timeline-heading">Founding &amp; Launch of MARKETECH APAC</h3>
                <p class="timeline-body">
                    CEO Joven Barceñas founded <strong>MARKETECH APAC</strong> to bridge the communication gap in regional marketing technology. It quickly gained acclaim as an independent resource and community for marketing executives navigating rapid digital adoption across Asia-Pacific.
                </p>
            </div>

            <!-- 2022 -->
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2022</div>
                <h3 class="timeline-heading">Scaling Regional Summits &amp; Flagship Awards</h3>
                <p class="timeline-body">
                    Expanded from digital publishing into live conferences and recognition programs—launching flagship series including <strong>What&rsquo;s NEXT in Marketing</strong>, the <strong>Retail &amp; E-Commerce Innovation Conference</strong>, <strong>Digital Experience Asia</strong>, and the <strong>Empowered Women</strong> leadership spotlights across Singapore, the Philippines, Malaysia, and Hong Kong.
                </p>
            </div>

            <!-- 2024 -->
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2024</div>
                <h3 class="timeline-heading">WECON ASIA Media Group &amp; Ecosystem Expansion</h3>
                <p class="timeline-body">
                    Formally structured as <strong>WECON ASIA Media Group, Inc.</strong> to house a multi-brand ecosystem—launching <strong>UpTech Media</strong> for the enterprise tech sector and <strong>HR Forward Asia</strong> for workplace culture and leadership. Scaled <strong>What&rsquo;s NEXT in Marketing</strong> into Indonesia and Malaysia alongside the <strong>NEXT Awards</strong> and <strong>Empowered Women Awards</strong> franchises.
                </p>
            </div>

            <!-- 2026 -->
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2026</div>
                <h3 class="timeline-heading">Multi-Market Growth &amp; Inaugural APAC Awards</h3>
                <p class="timeline-body">
                    Marked a milestone year across Asia-Pacific with the launch of the inaugural <strong>Content Marketing Awards Asia Pacific (CMAA) 2026</strong> and <strong>Advertising Awards Asia Pacific (AAA) 2026</strong> in Singapore, the 2nd edition of the <strong>NEXT Awards Asia-Pacific</strong>, and the expanded <strong>Empowered Women Awards 2026</strong>—alongside <strong>What&rsquo;s NEXT in Marketing</strong> and the <strong>Retail &amp; E-Commerce Innovation Marketing &amp; Tech Summit</strong> across Singapore, the Philippines, Indonesia, Malaysia, Hong Kong, and Thailand.
                </p>
            </div>

            <!-- Present & Future -->
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-year" style="color: var(--gold-accent);">Today &amp; Beyond</div>
                <h3 class="timeline-heading">Pan-Asian Convergence &amp; Executive Communities</h3>
                <p class="timeline-body">
                    Continuing to build cross-border partnerships, executive roundtables, original video series, and benchmark research such as the <strong>Brand Admiration Index</strong>—empowering thousands of enterprise leaders across the Asia-Pacific region.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== CALL TO ACTION STRIP ===== -->
<section style="padding: 4.5rem 0; background: linear-gradient(135deg, var(--navy) 0%, #123D75 100%); color: #FFFFFF; text-align: center;">
    <div class="story-hero-container">
        <h2 style="font-size: 2.2rem; font-weight: 900; margin-bottom: 1rem; color: #FFFFFF;">
            Be Part of Asia's Thriving Business Ecosystem
        </h2>
        <p style="max-width: 650px; margin: 0 auto 2rem; color: #E2E8F0; font-size: 1.05rem; line-height: 1.6;">
            Connect with our editorial desks, explore speaking opportunities at upcoming summits, or collaborate on high-impact brand partnerships across APAC.
        </p>
        <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('home') }}#contact" class="btn btn-brand" style="background: var(--gold-accent); color: #071C38; font-weight: 800;" onclick="document.getElementById('modal-contact-team').classList.add('open'); document.body.style.overflow='hidden'; return false;">
                Get in Touch with Our Team &rarr;
            </a>
            <a href="{{ route('home') }}#about" class="btn" style="background: rgba(255,255,255,0.12); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.25);">
                Explore Brands
            </a>
        </div>
    </div>
</section>

@endsection
