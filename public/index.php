<?php
declare(strict_types=1);

$projects = [
    [
        'slug' => 'visionary-saas',
        'title' => 'Visionary SaaS Platform',
        'role' => 'Full-stack build',
        'summary' => 'Scaled product marketing site with conversion-focused storytelling and animation layers.',
        'tags' => ['PHP 8', 'Motion Systems', 'Accessibility QA'],
        'kpis' => [
            ['label' => 'Launch time', 'value' => '4 weeks'],
            ['label' => 'Lead growth', 'value' => '+62%'],
        ],
        'variant' => 'alpha',
        'details' => [
            'Partnered with founding team to ship a modular landing system supporting weekly experiment cycles.',
            'Implemented a performance-first animation pipeline (lazy hydration + scroll synched layers).',
            'Uplifted Core Web Vitals to 95+ Lighthouse across EU, US, and APAC regions.',
        ],
    ],
    [
        'slug' => 'wellness-collective',
        'title' => 'Wellness Collective',
        'role' => 'Product design & build',
        'summary' => 'Premium fitness community hub blending editorial and membership flows.',
        'tags' => ['UI Systems', 'GSAP', 'PHP Forms'],
        'kpis' => [
            ['label' => 'Session time', 'value' => '+38%'],
            ['label' => 'Bounce rate', 'value' => '-27%'],
        ],
        'variant' => 'beta',
        'details' => [
            'Crafted a holistic brand language with glassmorphism accents and responsive typography.',
            'Delivered custom CMS blocks with drag-and-drop hero & testimonial modules.',
            'Optimised imagery stack with AVIF/WebP automations and DPR-aware loading.',
        ],
    ],
    [
        'slug' => 'defi-dash',
        'title' => 'DeFi Metrics Dashboard',
        'role' => 'Interaction engineering',
        'summary' => 'Real-time analytics cockpit with dark neon aesthetic and motion cues.',
        'tags' => ['Realtime APIs', 'Three.js Particles', 'Design Systems'],
        'kpis' => [
            ['label' => 'Render time', 'value' => '120ms'],
            ['label' => 'Retention', 'value' => '+44%'],
        ],
        'variant' => 'gamma',
        'details' => [
            'Implemented secure data visualisation widgets with WCAG-compliant colour ramps.',
            'Devised scroll-synced storytelling flow for investor narrative.',
            'Established shared token library bridging design (Figma) and engineering (CSS vars).',
        ],
    ],
    [
        'slug' => 'atelier-studio',
        'title' => 'Atelier Interior Studio',
        'role' => 'Creative direction & build',
        'summary' => 'Boutique studio showcase with immersive galleries and microcopy polish.',
        'tags' => ['Art Direction', 'Lazy Loading', 'Storytelling'],
        'kpis' => [
            ['label' => 'Inquiry uplift', 'value' => '+51%'],
            ['label' => 'Page weight', 'value' => '320KB'],
        ],
        'variant' => 'delta',
        'details' => [
            'Curated case-study lightbox experience with focus management and keyboard support.',
            'Built content editing toolkit enabling client-managed updates with guardrails.',
            'Delivered immersive hero with depth-mapped imagery optimised for retina displays.',
        ],
    ],
    [
        'slug' => 'ai-lab',
        'title' => 'AI Lab Initiative',
        'role' => 'Landing system',
        'summary' => 'High-impact campaign site highlighting machine-learning accelerators.',
        'tags' => ['Storytelling', 'SEO 98', 'Automation'],
        'kpis' => [
            ['label' => 'Qualified leads', 'value' => '+73%'],
            ['label' => 'Build time', 'value' => '2.5 weeks'],
        ],
        'variant' => 'epsilon',
        'details' => [
            'Designed narrative arcs with pinned storytelling sequences and responsive parallax.',
            'Integrated secure contact workflows with honeypot and session-based throttling.',
            'Established analytics-ready markup with schema.org enhancements.',
        ],
    ],
    [
        'slug' => 'craft-brew',
        'title' => 'Craft Brew Collective',
        'role' => 'Experience design',
        'summary' => 'Flavor-forward DTC experience with atmospheric visuals and conversions in mind.',
        'tags' => ['Brand Refresh', 'PHP 8.2', 'Micro-animations'],
        'kpis' => [
            ['label' => 'Cart value', 'value' => '+29%'],
            ['label' => 'Accessibility', 'value' => 'WCAG 2.1 AA'],
        ],
        'variant' => 'zeta',
        'details' => [
            'Orchestrated sensory-driven animation states with prefers-reduced-motion respect.',
            'Developed composable PHP component library for long-term maintainability.',
            'Aligned brand, copy, and engineering with collaborative design reviews.',
        ],
    ],
];

$services = [
    [
        'name' => 'Landing page',
        'price' => 2400,
        'description' => 'High-converting single page crafted for launch or campaign moments.',
        'deliverables' => ['UX strategy & wireframes', 'Responsive build with animations', 'Analytics-ready markup'],
    ],
    [
        'name' => 'Full website',
        'price' => 5400,
        'description' => 'Multi-page experience with CMS integration, performance budgets, and QA.',
        'deliverables' => ['Information architecture', 'Design system tokens', 'Component-driven PHP build'],
    ],
    [
        'name' => 'Website design (UI/UX)',
        'price' => 3200,
        'description' => 'End-to-end visual identity and interface design delivered in Figma.',
        'deliverables' => ['Brand extension', 'Interactive prototypes', 'Developer-ready specs'],
    ],
];

$addons = [
    ['name' => 'Speed & accessibility audit', 'price' => 450],
    ['name' => 'Micro-copy polish', 'price' => 320],
    ['name' => 'Logo refresh kit', 'price' => 580],
];

$process = [
    [
        'step' => '01',
        'title' => 'Discover & brief',
        'description' => 'We align on goals, audiences, and the outcomes that matter. Expect workshops, moodboards, and a roadmap you can trust.',
    ],
    [
        'step' => '02',
        'title' => 'Design & prototype',
        'description' => 'Rapid iterations in Figma with interactive previews. Visual direction, content choreography, and interaction specs come together.',
    ],
    [
        'step' => '03',
        'title' => 'Build & ship',
        'description' => 'I translate the system into production-grade PHP + JS, bake in performance guardrails, and support deployment handover.',
    ],
];

$stack = [
    [
        'id' => 'javascript',
        'label' => 'JavaScript',
        'abbr' => 'JS',
        'experience' => '8 years crafting immersive front-end systems and animation tooling.',
        'demo' => "<pre class=\"stack-demo\"><code>const flow = ['ideate', 'prototype', 'ship'];\nflow.map(step => step.toUpperCase());</code></pre>",
        'accent' => 'amber',
    ],
    [
        'id' => 'php',
        'label' => 'PHP',
        'abbr' => 'PHP',
        'experience' => '10+ years engineering maintainable backends and microservices.',
        'demo' => "<pre class=\"stack-demo\"><code>\$response = ['status' => 'ok', 'eta' => '2 weeks'];</code></pre>",
        'accent' => 'violet',
    ],
    [
        'id' => 'python',
        'label' => 'Python',
        'abbr' => 'Py',
        'experience' => 'Automation scripts, data pipelines, and ML prototypes for product teams.',
        'demo' => "<pre class=\"stack-demo\"><code>scores = [0.92, 0.97, 0.95]\nmax(scores)</code></pre>",
        'accent' => 'green',
    ],
    [
        'id' => 'figma',
        'label' => 'Figma',
        'abbr' => 'Fg',
        'experience' => 'Design systems, collaborative workshops, and developer specs.',
        'demo' => '<div class="stack-demo chip">Frame · Auto layout · Tokens</div>',
        'accent' => 'pink',
    ],
    [
        'id' => 'photoshop',
        'label' => 'Photoshop',
        'abbr' => 'Ps',
        'experience' => 'High-fidelity retouching and atmospheric hero imagery.',
        'demo' => '<div class="stack-demo chip">Gradient blend · Smart filters</div>',
        'accent' => 'blue',
    ],
    [
        'id' => 'git',
        'label' => 'Git',
        'abbr' => 'Git',
        'experience' => 'Disciplined branching strategies, CI workflows, and code reviews.',
        'demo' => "<pre class=\"stack-demo\"><code>git commit -m 'Polish motion system'</code></pre>",
        'accent' => 'orange',
    ],
    [
        'id' => 'cpp',
        'label' => 'C++',
        'abbr' => 'C++',
        'experience' => 'Performance-critical modules and creative coding experiments.',
        'demo' => "<pre class=\"stack-demo\"><code>std::vector<int> pixels{128, 255};</code></pre>",
        'accent' => 'teal',
    ],
    [
        'id' => 'html',
        'label' => 'HTML',
        'abbr' => 'HTML',
        'experience' => 'Semantic, accessible markup with SEO baked in from day one.',
        'demo' => '&lt;section aria-label=&quot;Project highlight&quot;&gt;...&lt;/section&gt;',
        'accent' => 'gold',
    ],
    [
        'id' => 'css',
        'label' => 'CSS',
        'abbr' => 'CSS',
        'experience' => 'Fluid layouts, glassmorphism, and token-driven themes.',
        'demo' => "<pre class=\"stack-demo\"><code>:root { --accent: #7a5cff; }</code></pre>",
        'accent' => 'cyan',
    ],
];

$testimonials = [
    [
        'initials' => 'AR',
        'quote' => 'Mykhailo brings rare blend of design taste and engineering discipline. Our launch hit every KPI.',
        'role' => 'COO · SaaS startup',
    ],
    [
        'initials' => 'LM',
        'quote' => 'The attention to motion and performance transformed our brand presence. Collaborating felt effortless.',
        'role' => 'Founder · Wellness collective',
    ],
    [
        'initials' => 'GS',
        'quote' => 'He engineered a resilient platform that our team can iterate on confidently. A11y and SEO baked in.',
        'role' => 'Head of Marketing · AI initiative',
    ],
];

$year = (new DateTimeImmutable())->format('Y');
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mykhailo (deisgn07) — Product Designer & Engineer</title>
    <meta name="description" content="Designing & coding high-impact sites. Mykhailo (deisgn07) builds immersive, fast, and accessible web experiences with PHP & JavaScript.">
    <meta property="og:title" content="Mykhailo (deisgn07) — Product Designer & Engineer">
    <meta property="og:description" content="Designing & coding high-impact sites. Mykhailo blends design craft with PHP + JavaScript engineering.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://deisgn07.dev">
    <meta property="og:image" content="assets/images/og-preview.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Mykhailo (deisgn07)">
    <meta name="twitter:description" content="Product & platform architect crafting high-impact web experiences.">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' data:; script-src 'self'; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'; frame-ancestors 'self';">
    <link rel="preload" href="assets/css/main.css" as="style">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <script type="application/ld+json" src="assets/js/schema.json"></script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="page-loader" aria-hidden="true">
        <div class="page-loader__orb"></div>
        <span class="page-loader__label">Preparing the experience…</span>
    </div>

    <noscript>
        <div class="noscript-banner">This site works best with JavaScript enabled for animations and the contact form.</div>
    </noscript>

    <header class="site-header" data-glass>
        <div class="shell">
            <div class="site-header__brand">
                <span class="brand-mark" aria-hidden="true">d7</span>
                <span class="brand-name">deisgn07</span>
            </div>
            <nav class="site-nav" aria-label="Primary">
                <ul>
                    <li><a href="#about">About</a></li>
                    <li><a href="#stack">Stack</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#process">Process</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="site-header__cta">
                <a class="btn btn--ghost" href="https://t.me/Michael7_P" target="_blank" rel="noopener">Telegram</a>
            </div>
        </div>
    </header>

    <main id="main" class="page">
        <section class="hero" id="hero">
            <canvas id="hero-canvas" class="hero__canvas" aria-hidden="true"></canvas>
            <div class="hero__gradient" aria-hidden="true"></div>
            <div class="shell hero__content">
                <div class="hero__eyebrow">Product & platform architect</div>
                <h1 class="hero__title">Designing &amp; coding high-impact sites — I’m Mykhailo <span>(deisgn07)</span>.</h1>
                <p class="hero__subtitle">PHP + JS engineer with a sharp design sense. I build fast, elegant, and expressive web experiences.</p>
                <div class="hero__actions" data-glass>
                    <div class="cta-group">
                        <a class="btn btn--primary" href="tg://resolve?domain=Michael7_P">Hire me on Telegram</a>
                        <a class="btn btn--secondary" href="https://github.com/MykhailoOS" target="_blank" rel="noopener">View GitHub</a>
                    </div>
                    <ul class="hero__metrics" role="list">
                        <li><span class="metric">10<small>yrs</small></span> <span>Ship digital products</span></li>
                        <li><span class="metric">90+<small>score</small></span> <span>Lighthouse perf/SEO</span></li>
                        <li><span class="metric">40+<small>brands</small></span> <span>Served across EU/US</span></li>
                    </ul>
                </div>
            </div>
            <div class="hero__fallback" role="status" aria-live="polite">
                <p>Interactive hero running in lightweight canvas. If your device prefers calm visuals, we share a static gradient instead.</p>
            </div>
        </section>

        <section class="section about" id="about">
            <div class="shell section__inner">
                <div class="section__header">
                    <p class="eyebrow">About</p>
                    <h2>Engineering with taste, designing with rigor.</h2>
                </div>
                <div class="about__body">
                    <p class="lead">I help ambitious founders and product teams craft immersive, conversion-ready experiences. From discovery to deployment, I run strategic design, write resilient PHP + JavaScript, and obsess over performance budgets.</p>
                    <div class="about__highlights">
                        <article data-glass data-animate>
                            <h3>What sets me apart</h3>
                            <ul>
                                <li>Performance-first: 95+ Lighthouse and Core Web Vitals as baseline.</li>
                                <li>Accessible by default: semantic markup, focus flows, and motion controls.</li>
                                <li>Maintainable systems: design tokens mapped to PHP components.</li>
                                <li>Collaborative workflow: async-friendly updates, Loom walkthroughs, Notion docs.</li>
                            </ul>
                        </article>
                        <article data-glass data-animate>
                            <h3>Expertise snapshots</h3>
                            <ul>
                                <li>Product strategy & UX architecture</li>
                                <li>Animation choreography & storytelling</li>
                                <li>Modular PHP backends & headless delivery</li>
                                <li>Design system creation & governance</li>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section stack" id="stack">
            <div class="shell section__inner">
                <div class="section__header">
                    <p class="eyebrow">Stack</p>
                    <h2>Tools I wield with precision.</h2>
                </div>
                <div class="stack__grid" role="list">
                    <?php foreach ($stack as $tech): ?>
                        <button type="button" class="stack-card" role="listitem" data-tech="<?= htmlspecialchars($tech['id']); ?>" data-accent="<?= htmlspecialchars($tech['accent']); ?>" aria-expanded="false" aria-describedby="tooltip-<?= htmlspecialchars($tech['id']); ?>">
                            <span class="stack-card__icon" aria-hidden="true">
                                <span><?= htmlspecialchars($tech['abbr']); ?></span>
                            </span>
                            <span class="stack-card__label"><?= htmlspecialchars($tech['label']); ?></span>
                            <span class="stack-card__tooltip" role="tooltip" id="tooltip-<?= htmlspecialchars($tech['id']); ?>">
                                <strong><?= htmlspecialchars($tech['label']); ?></strong>
                                <span class="stack-card__experience"><?= htmlspecialchars($tech['experience']); ?></span>
                                <span class="stack-card__demo" aria-hidden="true"><?= $tech['demo']; ?></span>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section projects" id="projects">
            <div class="shell section__inner">
                <div class="section__header">
                    <p class="eyebrow">Projects</p>
                    <h2>Selected work shaping products & launches.</h2>
                </div>
                <div class="projects__grid">
                    <?php foreach ($projects as $project): ?>
                        <article class="project-card" data-variant="<?= htmlspecialchars($project['variant']); ?>" data-animate>
                            <div class="project-card__media" aria-hidden="true">
                                <span class="project-card__tag"><?= htmlspecialchars($project['role']); ?></span>
                            </div>
                            <div class="project-card__content">
                                <h3><?= htmlspecialchars($project['title']); ?></h3>
                                <p><?= htmlspecialchars($project['summary']); ?></p>
                                <ul class="project-card__tags" role="list">
                                    <?php foreach ($project['tags'] as $tag): ?>
                                        <li><?= htmlspecialchars($tag); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <dl class="project-card__kpis">
                                    <?php foreach ($project['kpis'] as $kpi): ?>
                                        <div>
                                            <dt><?= htmlspecialchars($kpi['label']); ?></dt>
                                            <dd><?= htmlspecialchars($kpi['value']); ?></dd>
                                        </div>
                                    <?php endforeach; ?>
                                </dl>
                                <button type="button" class="btn btn--ghost project-card__cta" data-project="<?= htmlspecialchars($project['slug']); ?>">View case</button>
                            </div>
                            <div class="project-card__details" data-project-details="<?= htmlspecialchars($project['slug']); ?>" hidden>
                                <ul>
                                    <?php foreach ($project['details'] as $detail): ?>
                                        <li><?= htmlspecialchars($detail); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section services" id="services">
            <div class="shell section__inner">
                <div class="section__header">
                    <p class="eyebrow">Services &amp; pricing</p>
                    <h2>Engagements built for velocity.</h2>
                </div>
                <div class="services__grid">
                    <?php foreach ($services as $service): ?>
                        <article class="service-card" data-glass data-animate>
                            <header>
                                <h3><?= htmlspecialchars($service['name']); ?></h3>
                                <p class="service-card__price">$<?= number_format((float) $service['price']); ?></p>
                            </header>
                            <p><?= htmlspecialchars($service['description']); ?></p>
                            <ul>
                                <?php foreach ($service['deliverables'] as $deliverable): ?>
                                    <li><?= htmlspecialchars($deliverable); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="addons" data-glass data-animate>
                    <h3>Add-ons</h3>
                    <ul>
                        <?php foreach ($addons as $addon): ?>
                            <li>
                                <span><?= htmlspecialchars($addon['name']); ?></span>
                                <span>$<?= number_format((float) $addon['price']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>

        <section class="section process" id="process">
            <div class="shell section__inner">
                <div class="section__header">
                    <p class="eyebrow">Process</p>
                    <h2>Clear steps, transparent outcomes.</h2>
                </div>
                <div class="process__timeline" aria-label="Project delivery process">
                    <?php foreach ($process as $item): ?>
                        <article class="process-step" data-step="<?= htmlspecialchars($item['step']); ?>" data-animate>
                            <header>
                                <span class="process-step__index" aria-hidden="true"><?= htmlspecialchars($item['step']); ?></span>
                                <h3><?= htmlspecialchars($item['title']); ?></h3>
                            </header>
                            <p><?= htmlspecialchars($item['description']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section testimonials" id="testimonials">
            <div class="shell section__inner">
                <div class="section__header">
                    <p class="eyebrow">Testimonials</p>
                    <h2>Signals from teams I’ve partnered with.</h2>
                </div>
                <div class="testimonials__grid" role="list">
                    <?php foreach ($testimonials as $note): ?>
                        <article class="testimonial" role="listitem" data-glass data-animate>
                            <div class="testimonial__initials" aria-hidden="true"><?= htmlspecialchars($note['initials']); ?></div>
                            <blockquote>
                                <p>“<?= htmlspecialchars($note['quote']); ?>”</p>
                            </blockquote>
                            <footer><?= htmlspecialchars($note['role']); ?></footer>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section contact" id="contact">
            <div class="shell section__inner contact__inner" data-glass data-animate>
                <div class="contact__content">
                    <p class="eyebrow">Let’s build your site</p>
                    <h2>Ready for a high-impact launch?</h2>
                    <p>I collaborate with founders, marketers, and product teams who value clarity, craft, and velocity.</p>
                    <div class="contact__actions">
                        <a class="btn btn--primary" href="https://t.me/Michael7_P" target="_blank" rel="noopener">Message on Telegram</a>
                        <a class="btn btn--secondary" href="mailto:hello@deisgn07.com">Email me</a>
                    </div>
                </div>
                <div class="contact__form">
                    <form id="contact-form" action="contact.php" method="post" novalidate>
                        <input type="hidden" name="token" value="">
                        <label class="sr-only" for="contact-company">Company</label>
                        <input id="contact-company" name="company" type="text" tabindex="-1" autocomplete="off" class="hp-field" aria-hidden="true">
                        <div class="form-field">
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" autocomplete="name" required>
                        </div>
                        <div class="form-field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" required>
                        </div>
                        <div class="form-field">
                            <label for="message">Project details</label>
                            <textarea id="message" name="message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn--primary">
                            <span>Send message</span>
                        </button>
                        <p class="form-response" role="status" aria-live="polite" hidden></p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="shell">
            <div class="site-footer__brand">
                <span class="brand-mark" aria-hidden="true">d7</span>
                <span>deisgn07</span>
            </div>
            <nav class="site-footer__nav" aria-label="Footer">
                <ul>
                    <li><a href="#hero">Top</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="site-footer__meta">
                <a href="https://t.me/Michael7_P" target="_blank" rel="noopener">Telegram</a>
                <a href="https://github.com/MykhailoOS" target="_blank" rel="noopener">GitHub</a>
                <span>© <?= htmlspecialchars($year); ?> Mykhailo (deisgn07)</span>
            </div>
        </div>
    </footer>

    <div class="lightbox" id="project-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" hidden>
        <div class="lightbox__backdrop" data-lightbox-close></div>
        <article class="lightbox__content" data-glass>
            <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close project details">×</button>
            <h3 id="lightbox-title"></h3>
            <p class="lightbox__summary"></p>
            <ul class="lightbox__list"></ul>
        </article>
    </div>

    <script type="module" src="assets/js/app.js"></script>
</body>
</html>
