@extends('layouts.brand')

@section('title', 'MARKETECH APAC | Marketing Technology & Brand Intelligence | WECON ASIA')
@section('meta-description', 'MARKETECH APAC is Asia-Pacific\'s premier marketing technology intelligence platform reporting on digital advertising, MarTech innovation, and brand strategy across APAC.')
@section('active-marketech', 'active')
@section('brand-landing-url', 'https://marketech-apac.com')

@section('brand-tokens')
<style>
    :root {
        --brand-primary: #DC2626;
        --brand-secondary: #EF4444;
        --brand-subtle: rgba(220, 38, 38, 0.08);
        --brand-border: rgba(220, 38, 38, 0.22);
        --brand-glow: rgba(220, 38, 38, 0.32);
        --brand-glow-subtle: rgba(220, 38, 38, 0.12);
        --brand-hero-bg: linear-gradient(135deg, #FEF2F2 0%, #FFFFFF 55%, #FEE2E2 100%);
    }

    /* 2 Columns & 2 Rows Display for Foundational Content Pillars */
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
        box-shadow: 0 16px 36px -6px rgba(220, 38, 38, 0.15);
        border-color: rgba(220, 38, 38, 0.35);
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
                <span class="current">MARKETECH APAC</span>
            </nav>

            <div class="brand-hero-badge">
                <span>Asia-Pacific Marketing & MarTech Intelligence</span>
            </div>

            <h1 class="brand-hero-title">
                Creating a <span style="color: var(--brand-primary);">well-connected marketing</span> industry in APAC
            </h1>

            <p class="brand-hero-desc">
                MARKETECH APAC is the dedicated digital media and community platform spotlighting breakthrough innovations in marketing technology, digital advertising, consumer experience, and brand strategy across Southeast Asia, East Asia, South Asia, and ANZ.
            </p>

            <div class="brand-hero-actions">
                <a href="https://marketech-apac.com" target="_blank" rel="noopener noreferrer" class="btn btn-brand" id="hero-official-link">
                    Visit Official Website &rarr;
                </a>
                <a href="#what-they-offer" class="btn btn-outline-navy">
                    Explore Offerings
                </a>
            </div>
        </div>

        <!-- Hero Right Column: Floating Brand Icon -->
        <div class="brand-hero-logo-wrap reveal" style="transition-delay: 0.15s">
            <img src="{{ asset('images/Icons/MarkeTech Apac.png') }}" alt="MARKETECH APAC Icon" class="brand-hero-floating-icon">
        </div>
    </div>
</section>

<!-- ===== BRIEFING DESCRIPTION: WHO WE ARE ===== -->
<section id="briefing" class="section-padding" style="background: #FFFFFF;">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Where Asia Pacific's Marketing Ecosystem Connects</h2>
            <p class="section-desc">
                From Southeast Asia's fastest-growing startups to the region's biggest enterprises, MARKETECH APAC gives marketers the insights, platforms, and connections to lead through digital transformation.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;" class="reveal">
            <div style="background: var(--surface-alt); border: 1px solid var(--border); border-radius: 20px; padding: 2.25rem;">
                <div class="briefing-card-header">
                    <h3 class="briefing-card-title">Our Mission</h3>
                </div>
                <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.7; margin-top: 0.85rem;">
                    To make marketing knowledge accessible to everyone who shapes the industry. Boutique agencies, growing SMEs, and Fortune 500 CMOs get the same access to the ideas, people, and tools changing how brands grow in Asia Pacific.
                </p>
            </div>

            <div style="background: var(--surface-alt); border: 1px solid var(--border); border-radius: 20px; padding: 2.25rem;">
                <div class="briefing-card-header">
                    <h3 class="briefing-card-title">Regional Reach</h3>
                </div>
                <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.7; margin-top: 0.85rem;">
                    Local insight with regional scale. Our editorial team covers consumer behaviour, retail and e-commerce, data privacy, and marketing technology across 14 markets, and reaches 55,000+ newsletter subscribers and 123,000 monthly readers.
                </p>
            </div>

            <div style="background: var(--surface-alt); border: 1px solid var(--border); border-radius: 20px; padding: 2.25rem;">
                <div class="briefing-card-header">
                    <h3 class="briefing-card-title">Where the Industry Meets</h3>
                </div>
                <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.7; margin-top: 0.85rem;">
                    We bring brand leaders, agencies, and technology partners together through the What's NEXT in Marketing conference series, awards like the NEXT Awards and Content Marketing Asia Awards, original video series, and research like the Brand Admiration Index.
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
            <h2 class="section-title">Four Foundational Content Pillars</h2>
            <p class="section-desc">
                MARKETECH APAC centres on delivering quality content such as the latest news, reports, trends, conversations, and insights classified under four main pillars.
            </p>
        </div>

        <div class="pillars-grid reveal">
            <!-- Pillar 1: Marketing -->
            <div class="pillar-card" id="marketing">
                <div class="pillar-header">
                    <h3 class="pillar-title">Marketing</h3>
                </div>
                <p class="pillar-desc">
                    Where you can find perspectives on the latest happenings in the marketing and advertising scene from brands and agencies.
                </p>
                <ul class="pillar-bullets">
                    <li>Brand Campaigns & Creative Effectiveness</li>
                    <li>Exclusive CMO & Brand Leader Interviews</li>
                    <li>Agency Perspectives & Industry Strategy</li>
                </ul>
            </div>

            <!-- Pillar 2: Technology -->
            <div class="pillar-card" id="technology">
                <div class="pillar-header">
                    <h3 class="pillar-title">Technology</h3>
                </div>
                <p class="pillar-desc">
                    Sheds light on the different technological news & innovations, particularly in the marketing and advertising technology space.
                </p>
                <ul class="pillar-bullets">
                    <li>MarTech & AdTech Innovation Updates</li>
                    <li>Generative AI, Automation & CDPs</li>
                    <li>First-Party Data & Programmatic Ecosystems</li>
                </ul>
            </div>

            <!-- Pillar 3: Platforms -->
            <div class="pillar-card" id="platforms">
                <div class="pillar-header">
                    <h3 class="pillar-title">Platforms</h3>
                </div>
                <p class="pillar-desc">
                    Focuses on delivering updates on the channels where people consume or interact, such as media, apps, e-commerce, e-sports, and more.
                </p>
                <ul class="pillar-bullets">
                    <li>Media, Apps & Consumer Touchpoints</li>
                    <li>E-Commerce & Social Commerce Updates</li>
                    <li>E-Sports, Gaming & Streaming Channels</li>
                </ul>
            </div>

            <!-- Pillar 4: SME -->
            <div class="pillar-card" id="sme">
                <div class="pillar-header">
                    <h3 class="pillar-title">SME</h3>
                </div>
                <p class="pillar-desc">
                    Spotlights the unique marketing and digital transformation journey of small businesses across the Asia-Pacific region.
                </p>
                <ul class="pillar-bullets">
                    <li>Small Business Marketing Spotlights</li>
                    <li>SME Digital Transformation Journeys</li>
                    <li>Scale-Up Growth & Emerging Agencies</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHAT THEY OFFER: COMPREHENSIVE OFFERINGS ===== -->
<section id="what-they-offer" class="section-padding offerings-section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-tag">What MARKETECH APAC Offers</span>
            <h2 class="section-title">Programs, Platforms & Solutions</h2>
            <p class="section-desc">
                From high-level executive summits and industry-standard awards to proprietary whitepapers, explore the complete portfolio offered by MARKETECH APAC.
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
            <div class="offering-card" id="conferences">
                <span class="offering-tag">Conferences</span>
                <h3 class="offering-title">Summits &amp; Conferences</h3>
                <p class="offering-desc">
                    Join marketing leaders, brand builders, and innovators across APAC for energizing keynotes, practical case studies, and meaningful connections you can put straight into action.
                </p>
                <a href="https://marketech-apac.com/conferences-events/" target="_blank" rel="noopener noreferrer" class="offering-cta">
                    View Conference Event &rarr;
                </a>
            </div>

            <!-- Offering 2: Awards Series -->
            <div class="offering-card" id="awards">
                <span class="offering-tag">Awards</span>
                <h3 class="offering-title">Industry Awards</h3>
                <p class="offering-desc">
                    Celebrate the bold campaigns, standout teams, and inspiring leaders shaping marketing across Asia-Pacific—and put your own team's achievements in the spotlight.
                </p>
                <a href="https://marketech-apac.com/awards-events/" target="_blank" rel="noopener noreferrer" class="offering-cta">
                    Explore Awards Line Up &rarr;
                </a>
            </div>

            <!-- Offering 3: Executive Roundtables -->
            <div class="offering-card">
                <span class="offering-tag">Roundtables</span>
                <h3 class="offering-title">Executive Roundtables</h3>
                <p class="offering-desc">
                    Pull up a seat at candid, invitation-only conversations where senior leaders swap real experiences, tackle shared challenges, and build trusted peer relationships.
                </p>
                <a href="#modal-interest" class="offering-cta open-interest-modal" data-brand="MARKETECH APAC">
                    Register Your Interest &rarr;
                </a>
            </div>

            <!-- Offering 4: Research & Whitepapers -->
            <div class="offering-card">
                <span class="offering-tag">Reports</span>
                <h3 class="offering-title">Research &amp; Reports</h3>
                <p class="offering-desc">
                    Get clear, practical benchmarks on consumer behavior and tech adoption through research reports co-created with global industry partners to guide your next move.
                </p>
                <a href="https://marketech-apac.com/reports/" target="_blank" rel="noopener noreferrer" class="offering-cta">
                    Visit Latest Report &rarr;
                </a>
            </div>

            <!-- Offering 5: Editorial & Sponsored Content -->
            <div class="offering-card">
                <span class="offering-tag">Editorial</span>
                <h3 class="offering-title">Media &amp; Thought Leadership</h3>
                <p class="offering-desc">
                    Share your brand's story with over 180,000 monthly marketing leaders through engaging interviews, spotlight features, and newsletters that spark real conversations.
                </p>
                <a href="#modal-storytelling-kit" class="offering-cta open-storytelling-modal" data-brand="MARKETECH APAC">
                    Request Media Kit &rarr;
                </a>
            </div>

            <!-- Offering 6: Sponsorship -->
            <div class="offering-card">
                <span class="offering-tag">Sponsorship</span>
                <h3 class="offering-title">Event Sponsorship</h3>
                <p class="offering-desc">
                    Put your brand front and center at our flagship summits and digital experiences—connect directly with decision-makers, showcase your solutions, and grow your regional presence.
                </p>
                <a href="#modal-sponsor" class="offering-cta open-sponsor-modal" data-brand="MARKETECH APAC">
                    Become a Sponsor &rarr;
                </a>
            </div>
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
    // Live WordPress REST API fetch for MARKETECH APAC
    async function loadLiveMarketechPosts() {
        try {
            const res = await fetch('https://marketech-apac.com/wp-json/wp/v2/posts?_embed=1&per_page=3');
            if (!res.ok) return;
            const posts = await res.json();
            if (!posts || !posts.length) return;

            const container = document.getElementById('marketech-live-articles');
            if (!container) return;

            let html = '';
            posts.forEach(post => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = post.title?.rendered || 'MARKETECH APAC Article';
                const title = tempDiv.textContent;

                const excerptDiv = document.createElement('div');
                excerptDiv.innerHTML = post.excerpt?.rendered || '';
                const excerpt = excerptDiv.textContent.substring(0, 150) + '...';

                const link = post.link || 'https://marketech-apac.com';
                const date = post.date ? new Date(post.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'Recent';
                const img = post._embedded?.['wp:featuredmedia']?.[0]?.source_url || '{{ asset('images/events/marketech/1-whats-next-in-marketing.png') }}';

                html += `
                    <div class="article-card">
                        <div class="article-img-wrap">
                            <img src="${img}" alt="${title}" class="article-img" onerror="this.src='{{ asset('images/events/marketech/1-whats-next-in-marketing.png') }}';">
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
            console.log('Using static fallback for Marketech live articles');
        }
    }
    loadLiveMarketechPosts();
</script>
@endsection
