@extends('layouts.brand')

@section('title', 'HR Forward Asia | Pan-Asian Human Capital & Workplace Leadership | WECON ASIA')
@section('meta-description', 'HR Forward Asia is a pan-Asian human capital publication and community empowering HR leaders, talent strategists, recruiters, and executive management.')
@section('active-hrforward', 'active')
@section('brand-landing-url', 'https://hrforwardasia.com')

@section('brand-tokens')
<style>
    :root {
        --brand-primary: #C06C44;
        --brand-secondary: #D97706;
        --brand-subtle: rgba(192, 108, 68, 0.08);
        --brand-border: rgba(192, 108, 68, 0.22);
        --brand-glow: rgba(192, 108, 68, 0.32);
        --brand-glow-subtle: rgba(192, 108, 68, 0.12);
        --brand-hero-bg: linear-gradient(135deg, #FFF8F5 0%, #FFFFFF 55%, #FEE2E2 100%);
    }

    /* 2 Columns Display for Foundational Workforce Focus Areas */
    .pillars-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 2rem;
    }
    .pillar-card {
        padding: 2.25rem;
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px solid var(--border);
        box-shadow: 0 4px 18px rgba(11, 43, 85, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .pillar-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px -6px rgba(192, 108, 68, 0.15);
        border-color: rgba(192, 108, 68, 0.35);
    }
    @media (min-width: 769px) {
        .pillars-grid .pillar-card:last-child:nth-child(odd) {
            grid-column: 1 / -1;
            max-width: calc(50% - 1rem);
            width: 100%;
            justify-self: center;
        }
    }
    @media (max-width: 768px) {
        .pillars-grid {
            grid-template-columns: 1fr !important;
            gap: 1.5rem;
        }
    }
</style>
@endsection

@section('content')

<!-- ===== HERO SECTION & BRIEFING ===== -->
<section class="brand-hero">
    <div class="brand-hero-mesh"></div>
    <div class="brand-hero-inner">
        <!-- Hero Left Column -->
        <div class="reveal">
            <nav class="brand-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">WECON ASIA</a>
                <span class="sep">/</span>
                <span>Our Brands</span>
                <span class="sep">/</span>
                <span class="current">HR Forward Asia</span>
            </nav>

            <div class="brand-hero-badge">
                <span>Pan-Asian Human Capital & People Leadership</span>
            </div>

            <h1 class="brand-hero-title">
                Championing the <span style="color: var(--brand-primary);">Future of Work</span> Across Asia Pacific
            </h1>

            <p class="brand-hero-desc">
                HR Forward Asia is the premier publication and professional community dedicated to chief human resources officers (CHROs), talent acquisition innovators, and modern workplace architects shaping executive leadership and organizational resilience across APAC.
            </p>

            <div class="brand-hero-actions">
                <a href="https://hrforwardasia.com" target="_blank" rel="noopener noreferrer" class="btn btn-brand" id="hero-hrforward-link">
                    Visit Official Website &rarr;
                </a>
                <a href="#what-they-offer" class="btn btn-outline-navy">
                    Explore Offerings
                </a>
            </div>
        </div>

        <!-- Hero Right Column: Floating Brand Icon -->
        <div class="brand-hero-logo-wrap reveal" style="transition-delay: 0.15s">
            <img src="{{ asset('images/Icons/HR Forward Asia.png') }}" alt="HR Forward Asia Icon" class="brand-hero-floating-icon">
        </div>
    </div>
</section>

<!-- ===== BRIEFING DESCRIPTION: WHO WE ARE ===== -->
<section id="briefing" class="section-padding" style="background: #FFFFFF;">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Elevating the Human Core of Enterprise</h2>
            <p class="section-desc">
                As technological disruption redefines workplaces, sustainable organizational growth hinges on inspired leadership, empathetic culture, and progressive human capital management.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;" class="reveal">
            <div style="background: var(--surface-alt); border: 1px solid var(--border); border-radius: 20px; padding: 2.25rem;">
                <div class="briefing-card-header">
                    <h3 class="briefing-card-title">Human-Centric Leadership</h3>
                </div>
                <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.7; margin-top: 0.85rem;">
                    Empowering C-suite executives and people leaders to build high-performance cultures anchored in empathy, continuous upskilling, and psychological safety.
                </p>
            </div>

            <div style="background: var(--surface-alt); border: 1px solid var(--border); border-radius: 20px; padding: 2.25rem;">
                <div class="briefing-card-header">
                    <h3 class="briefing-card-title">Workplace Evolution</h3>
                </div>
                <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.7; margin-top: 0.85rem;">
                    Investigating the practical nuances of hybrid workplace dynamics, agile organizational design, and employee experience (EX) across diverse Asian cultures.
                </p>
            </div>

            <div style="background: var(--surface-alt); border: 1px solid var(--border); border-radius: 20px; padding: 2.25rem;">
                <div class="briefing-card-header">
                    <h3 class="briefing-card-title">HR Tech Synergy</h3>
                </div>
                <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.7; margin-top: 0.85rem;">
                    Bridging human intuition with data-driven HR tech—from AI candidate matching and sentiment tracking to unified workforce analytics systems.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHAT THE BRAND DOES: CORE PILLARS ===== -->
<section id="what-they-do" class="section-padding" style="background: #F8FAFC; border-top: 1px solid var(--border);">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-tag">What The Brand Does</span>
            <h2 class="section-title">Seven Core Content Pillars</h2>
            <p class="section-desc">
                HR Forward Asia focuses its timely reporting and in-depth features around seven core content pillars shaping how organisations navigate change across Asia.
            </p>
        </div>

        <div class="pillars-grid reveal">
            <!-- Pillar 1: Talent Development -->
            <div class="pillar-card" id="talent-development">
                <div class="pillar-header">
                    <h3 class="pillar-title">Talent Development</h3>
                </div>
                <p class="pillar-desc">
                    Developing skills that keep pace with change. This pillar focuses on reskilling, performance management, feedback, and how organisations manage growth, exits, and transitions.
                </p>
                <ul class="pillar-bullets">
                    <li>Reskilling & Continuous Upskilling</li>
                    <li>Performance Management & Feedback Loops</li>
                    <li>Organisational Growth, Exits & Transitions</li>
                </ul>
            </div>

            <!-- Pillar 2: Leadership -->
            <div class="pillar-card" id="leadership">
                <div class="pillar-header">
                    <h3 class="pillar-title">Leadership</h3>
                </div>
                <p class="pillar-desc">
                    Leading people through change. We explore leadership development, organisational transformation, evolving CHRO roles, and managing multigenerational, multicultural workforces in Asia.
                </p>
                <ul class="pillar-bullets">
                    <li>Leadership Development & Organisational Transformation</li>
                    <li>Evolving CHRO & Executive Leadership Roles</li>
                    <li>Multigenerational & Multicultural Teams in Asia</li>
                </ul>
            </div>

            <!-- Pillar 3: Employee Experience -->
            <div class="pillar-card" id="employee-experience">
                <div class="pillar-header">
                    <h3 class="pillar-title">Employee Experience</h3>
                </div>
                <p class="pillar-desc">
                    What work feels like across Asia. We look at engagement, retention, workforce realities, and hybrid work—focusing on lived experiences rather than surface-level perks.
                </p>
                <ul class="pillar-bullets">
                    <li>Engagement, Retention & Workforce Realities</li>
                    <li>Hybrid Work & Workplace Culture</li>
                    <li>Lived Employee Experiences & Well-Being</li>
                </ul>
            </div>

            <!-- Pillar 4: Total Rewards -->
            <div class="pillar-card" id="total-rewards">
                <div class="pillar-header">
                    <h3 class="pillar-title">Total Rewards</h3>
                </div>
                <p class="pillar-desc">
                    Pay, benefits, and fairness at scale. This pillar covers compensation, payroll, benefits, and flexible work policies, with a focus on benchmarking and regional localisation.
                </p>
                <ul class="pillar-bullets">
                    <li>Compensation, Payroll & Benefits Strategy</li>
                    <li>Flexible Work Policies & Pay Fairness</li>
                    <li>Benchmarking & Regional Localisation</li>
                </ul>
            </div>

            <!-- Pillar 5: HR Tech -->
            <div class="pillar-card" id="hr-tech">
                <div class="pillar-header">
                    <h3 class="pillar-title">HR Tech</h3>
                </div>
                <p class="pillar-desc">
                    The technology shaping work and HR. From AI and automation to build-vs-buy decisions and new HR roles, this pillar examines what HR tech delivers—and what it doesn't.
                </p>
                <ul class="pillar-bullets">
                    <li>AI, Automation & Modern HRIS Platforms</li>
                    <li>Build-vs-Buy HR Technology Decisions</li>
                    <li>Emerging HR Roles & Workforce Analytics</li>
                </ul>
            </div>

            <!-- Pillar 6: Recruitment -->
            <div class="pillar-card" id="recruitment">
                <div class="pillar-header">
                    <h3 class="pillar-title">Recruitment</h3>
                </div>
                <p class="pillar-desc">
                    How Asia hires. We cover employer branding, sourcing, assessment, and skills-based hiring across Asian markets, including cross-border recruitment and onboarding effectiveness.
                </p>
                <ul class="pillar-bullets">
                    <li>Employer Branding, Sourcing & Assessment</li>
                    <li>Skills-Based Hiring Across Asian Markets</li>
                    <li>Cross-Border Recruitment & Onboarding</li>
                </ul>
            </div>

            <!-- Pillar 7: Legal Landscape -->
            <div class="pillar-card" id="legal-landscape">
                <div class="pillar-header">
                    <h3 class="pillar-title">Legal Landscape</h3>
                </div>
                <p class="pillar-desc">
                    The rules shaping work. We unpack employment law, workplace policies, and cross-border compliance to help HR leaders manage risk across Asia.
                </p>
                <ul class="pillar-bullets">
                    <li>Employment Law & Workplace Policy Updates</li>
                    <li>Cross-Border Compliance & Governance</li>
                    <li>Managing Organisational HR Risk Across Asia</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHAT THEY OFFER: COMPREHENSIVE OFFERINGS ===== -->
<section id="what-they-offer" class="section-padding offerings-section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-tag">What HR Forward Asia Offers</span>
            <h2 class="section-title">Platforms & Solutions for People Leaders</h2>
            <p class="section-desc">
                From flagship human resources summits to custom workplace whitepapers, discover the full range of opportunities available through HR Forward Asia.
            </p>
        </div>

        <div class="offerings-slider-wrapper reveal">
            <div class="offerings-carousel-stage">
                <!-- Left Side Arrow -->
                <button type="button" class="offerings-side-arrow prev-arrow" aria-label="Previous Slide">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>

                <div class="offerings-slider-track">
            <!-- Offering 1: Conferences -->
            <div class="offering-card">
                <span class="offering-tag">Conferences &amp; Summits</span>
                <h3 class="offering-title">People &amp; Culture Summits</h3>
                <p class="offering-desc">
                    Come together with CHROs, Chief People Officers, and talent builders across Asia for lively panels, candid fireside chats, and hands-on workshops.
                </p>
                <a href="https://hrforwardasia.com/events/" target="_blank" rel="noopener noreferrer" class="offering-cta">
                    View Upcoming Events &rarr;
                </a>
            </div>

            <!-- Offering 2: CHRO Roundtables -->
            <div class="offering-card">
                <span class="offering-tag">Executive Dialogues</span>
                <h3 class="offering-title">Closed-Door CHRO Roundtables</h3>
                <p class="offering-desc">
                    Join open, confidential peer exchanges where senior HR leaders share practical ways to navigate talent retention, rewards, and organizational change.
                </p>
                <a href="#modal-interest" class="offering-cta open-interest-modal" data-brand="HR Forward Asia">
                    Register Your Interest &rarr;
                </a>
            </div>

            <!-- Offering 3: Thought Leadership -->
            <div class="offering-card">
                <span class="offering-tag">Thought Leadership</span>
                <h3 class="offering-title">Executive Spotlights &amp; Interviews</h3>
                <p class="offering-desc">
                    Tell the story behind your workplace culture and people-first initiatives through engaging feature profiles, podcasts, and guest columns.
                </p>
                <a href="#modal-storytelling-kit" class="offering-cta open-storytelling-modal" data-brand="HR Forward Asia">
                    Request Storytelling Kit &rarr;
                </a>
            </div>

            <!-- Offering 4: Whitepapers & Research -->
            <div class="offering-card">
                <span class="offering-tag">Workplace Research</span>
                <h3 class="offering-title">Human Capital Whitepapers</h3>
                <p class="offering-desc">
                    Explore practical benchmarking reports on salary trends, hybrid work sentiment, employee engagement, and HR tech adoption across Asia.
                </p>
                <a href="https://hrforwardasia.com/reports/" target="_blank" rel="noopener noreferrer" class="offering-cta">
                    Visit Latest Report &rarr;
                </a>
            </div>

            <!-- Offering 5: Sponsorship -->
            <div class="offering-card">
                <span class="offering-tag">Sponsorship</span>
                <h3 class="offering-title">HR Tech &amp; Event Sponsorship</h3>
                <p class="offering-desc">
                    Connect your HR solutions and workplace brand directly with decision-making people leaders across Asia through sponsored events and showcases.
                </p>
                <a href="#modal-sponsor" class="offering-cta open-sponsor-modal" data-brand="HR Forward Asia">
                    Become a Sponsor &rarr;
                </a>
            </div>

            <!-- Offering 6: Recognition & Awards -->
            <div class="offering-card">
                <span class="offering-tag">Industry Insights</span>
                <h3 class="offering-title">Excellence in People Leadership</h3>
                <p class="offering-desc">
                    Discover inspiring HR leaders, standout workplace cultures, and fresh stories shaping the future of work across Asia-Pacific.
                </p>
                <a href="https://hrforwardasia.com/recent-articles/" target="_blank" rel="noopener noreferrer" class="offering-cta">
                    Explore Recent Articles &rarr;
                </a>
            </div>

                <!-- Right Side Arrow -->
                <button type="button" class="offerings-side-arrow next-arrow" aria-label="Next Slide">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </div>

            <!-- Bottom Pagination Dots -->
            <div class="offerings-pagination"></div>
        </div>
    </div>
</section>
@endsection

@section('extra-scripts')
<script>
    // Live WordPress REST API fetch for HR Forward Asia
    async function loadLiveHrforwardPosts() {
        try {
            const res = await fetch('https://hrforwardasia.com/wp-json/wp/v2/posts?_embed=1&per_page=3');
            if (!res.ok) return;
            const posts = await res.json();
            if (!posts || !posts.length) return;

            const container = document.getElementById('hrforward-live-articles');
            if (!container) return;

            let html = '';
            posts.forEach(post => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = post.title?.rendered || 'HR Forward Asia Article';
                const title = tempDiv.textContent;

                const excerptDiv = document.createElement('div');
                excerptDiv.innerHTML = post.excerpt?.rendered || '';
                const excerpt = excerptDiv.textContent.substring(0, 150) + '...';

                const link = post.link || 'https://hrforwardasia.com';
                const date = post.date ? new Date(post.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'Recent';
                const img = post._embedded?.['wp:featuredmedia']?.[0]?.source_url;

                html += `
                    <div class="article-card">
                        <div class="article-img-wrap" style="${!img ? 'background: linear-gradient(135deg, #9A3412, #C06C44); display: flex; align-items: center; justify-content: center; color: #FFFFFF; font-size: 2.5rem;' : ''}">
                            ${img ? `<img src="${img}" alt="${title}" class="article-img">` : `🌟`}
                        </div>
                        <div class="article-body">
                            <span class="article-date">${date}</span>
                            <h3 class="article-title">
                                <a href="${link}" target="_blank" rel="noopener noreferrer">${title}</a>
                            </h3>
                            <p class="article-excerpt">${excerpt}</p>
                            <a href="${link}" target="_blank" rel="noopener noreferrer" class="article-link">
                                Read Full Article &rarr;
                            </a>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        } catch (err) {
            console.log('Using static fallback for HR Forward live articles');
        }
    }
    loadLiveHrforwardPosts();
</script>
@endsection
