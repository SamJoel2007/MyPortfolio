<?php
require_once __DIR__ . '/content_store.php';
initialize_content_store();
$portfolioExperience = content_rows('experience');
$portfolioProjects = content_rows('projects');
$portfolioSkills = content_rows('skills');
$portfolioEducation = content_rows('education');
$projectCategories = [];
foreach ($portfolioProjects as $project) {
    $projectCategories[$project['category']] = $project['category_label'];
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samraj V | DevWithSam — Full Stack & Security Engineer</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canvas: '#FAFAFA',
                        surface: '#FFFFFF',
                        subtle: '#F4F4F5',
                        ink: '#09090B',
                        slate: '#52525B',
                        muted: '#71717A',
                        line: '#E4E4E7',
                        accent: '#0F172A',
                        cobalt: '#1D4ED8'
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    }
                }
            }
        };
    </script>

    <style>
        html, body {
            background-color: #FAFAFA;
            color: #09090B;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            max-width: 100%;
        }

        .panel-card {
            background-color: #FFFFFF;
            border: 1px solid #E4E4E7;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .panel-card:hover {
            border-color: #A1A1AA;
            box-shadow: 0 12px 28px -12px rgba(9, 9, 11, 0.08);
        }

        .nav-bar {
            background: rgba(250, 250, 250, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #E4E4E7;
        }

        .reveal {
            opacity: 0;
            will-change: opacity, transform;
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.25s ease;
            transition-delay: var(--reveal-delay, 0ms);
        }

        .reveal-up {
            transform: translate3d(0, 28px, 0);
        }

        .reveal-left {
            transform: translate3d(-28px, 0, 0);
        }

        .reveal-right {
            transform: translate3d(28px, 0, 0);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        /* Role Transition */
        .role-fade {
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .role-hidden {
            opacity: 0;
            transform: translateY(4px);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F4F4F5;
        }
        ::-webkit-scrollbar-thumb {
            background: #D4D4D8;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #71717A;
        }
    </style>
</head>
<body class="antialiased selection:bg-ink selection:text-white">

    <!-- Toast Notification (No alert()) -->
    <div id="toast-box" role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-ink text-white px-5 py-3.5 rounded-lg shadow-xl border border-zinc-800 flex items-center gap-3.5">
            <span id="toast-badge" class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
            <div>
                <p id="toast-title" class="text-sm font-semibold text-white">Copied to Clipboard</p>
                <p id="toast-message" class="text-xs text-zinc-400 font-mono">samgladson07@gmail.com</p>
            </div>
        </div>
    </div>

    <div class="min-h-screen flex flex-col overflow-x-clip">

        <!-- 1. NAVIGATION BAR -->
        <header class="sticky top-0 z-40 nav-bar">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Brand -->
                    <a href="#about" class="flex items-baseline gap-2.5 focus:outline-none">
                        <span class="font-bold text-lg tracking-tight text-ink">DevWithSam</span>
                        <span class="font-mono text-xs text-muted">/ Samraj V</span>
                    </a>

                    <!-- Desktop Navigation Links -->
                    <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate">
                        <a href="#about" class="hover:text-ink transition-colors">About</a>
                        <a href="#experience" class="hover:text-ink transition-colors">Experience</a>
                        <a href="#projects" class="hover:text-ink transition-colors">Projects</a>
                        <a href="#skills" class="hover:text-ink transition-colors">Skills</a>
                        <a href="#education" class="hover:text-ink transition-colors">Education</a>
                        <a href="#contact" class="hover:text-ink transition-colors">Contact</a>
                    </nav>

                    <!-- Desktop CTA & Mobile Menu Button -->
                    <div class="flex items-center gap-3">
                        <a href="#contact" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-md bg-ink text-white text-sm font-medium hover:bg-zinc-800 transition-colors">
                            <span>Get in Touch</span>
                            <span aria-hidden="true">→</span>
                        </a>
                        <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu" class="md:hidden px-3 py-2 rounded-md border border-line bg-surface text-ink text-xs font-mono hover:bg-subtle transition-colors">
                            <span id="mobile-menu-label">MENU</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Drawer Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-surface border-b border-line px-4 pt-2 pb-5 space-y-1">
                <a href="#about" class="mobile-nav-link block px-3 py-2.5 rounded-md text-sm font-medium text-ink hover:bg-subtle">About</a>
                <a href="#experience" class="mobile-nav-link block px-3 py-2.5 rounded-md text-sm font-medium text-ink hover:bg-subtle">Experience</a>
                <a href="#projects" class="mobile-nav-link block px-3 py-2.5 rounded-md text-sm font-medium text-ink hover:bg-subtle">Projects</a>
                <a href="#skills" class="mobile-nav-link block px-3 py-2.5 rounded-md text-sm font-medium text-ink hover:bg-subtle">Skills</a>
                <a href="#education" class="mobile-nav-link block px-3 py-2.5 rounded-md text-sm font-medium text-ink hover:bg-subtle">Education</a>
                <a href="#contact" class="mobile-nav-link block px-3 py-2.5 rounded-md text-sm font-medium text-ink hover:bg-subtle">Contact</a>
                <div class="pt-2">
                    <a href="#contact" class="mobile-nav-link flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-md bg-ink text-white text-sm font-medium">
                        <span>Get in Touch</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="flex-grow">

            <!-- 2. HERO SECTION -->
            <section id="about" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-b border-line bg-surface">
                <div class="max-w-6xl mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                        <!-- Left Column: Slides in from Left -->
                        <div class="lg:col-span-7 space-y-6 reveal reveal-left" style="--reveal-delay: 0ms;">
                            <!-- Availability Status -->
                            <div class="inline-flex items-center gap-2.5 px-3 py-1 rounded-md bg-subtle border border-line">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span class="font-mono text-xs text-slate">Available for Freelance • Lapiz Digital Services</span>
                            </div>

                            <!-- Headline -->
                            <div class="space-y-3">
                                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-ink tracking-tight leading-[1.08]">
                                    Samraj V
                                </h1>
                                <div class="flex flex-wrap items-center gap-2 text-sm sm:text-base font-mono text-slate">
                                    <span>Primary Focus:</span>
                                    <span id="dynamic-role-text" class="role-fade font-semibold text-ink underline decoration-zinc-300 underline-offset-4">Full Stack Web Developer</span>
                                </div>
                            </div>

                            <!-- Role Selector Tabs -->
                            <div class="flex flex-wrap gap-2">
                                <button type="button" data-role-index="0" class="role-badge-btn px-3 py-1.5 rounded-md text-xs font-mono bg-ink text-white border border-ink transition-colors">
                                    Full Stack Web Developer
                                </button>
                                <button type="button" data-role-index="1" class="role-badge-btn px-3 py-1.5 rounded-md text-xs font-mono bg-subtle text-slate border border-line hover:border-zinc-400 transition-colors">
                                    Penetration Tester
                                </button>
                                <button type="button" data-role-index="2" class="role-badge-btn px-3 py-1.5 rounded-md text-xs font-mono bg-subtle text-slate border border-line hover:border-zinc-400 transition-colors">
                                    Content Creator
                                </button>
                                <button type="button" data-role-index="3" class="role-badge-btn px-3 py-1.5 rounded-md text-xs font-mono bg-subtle text-slate border border-line hover:border-zinc-400 transition-colors">
                                    Roblox Game Developer
                                </button>
                            </div>

                            <!-- Bio -->
                            <p class="text-base sm:text-lg text-slate leading-relaxed max-w-2xl">
                                Second-year Computer Science student at <strong class="font-semibold text-ink">SRM Easwari Engineering College</strong> specializing in full-stack web engineering, local LLM tooling, offensive security testing, and Roblox game development.
                            </p>

                            <!-- Primary CTAs -->
                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <a href="#projects" class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-ink text-white font-medium text-sm hover:bg-zinc-800 transition-colors">
                                    <span>View Selected Work</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                                <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-surface text-ink border border-line font-medium text-sm hover:border-ink transition-colors">
                                    <span>GitHub</span>
                                    <span aria-hidden="true" class="text-xs text-muted">↗</span>
                                </a>
                                <a href="mailto:samgladson07@gmail.com" class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-subtle text-ink border border-line font-medium text-sm hover:border-zinc-400 transition-colors">
                                    <span>samgladson07@gmail.com</span>
                                </a>
                            </div>
                        </div>

                        <!-- Right Column: Slides in from Right -->
                        <div class="lg:col-span-5 reveal reveal-right" style="--reveal-delay: 140ms;">
                            <div class="rounded-xl overflow-hidden border border-line bg-subtle">
                                <img
                                    src="me.jpg"
                                    alt="Samraj V — Full Stack Web Developer and Security Researcher"
                                    class="w-full aspect-[5/4] object-cover block"
                                >
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- 3. EXPERIENCE SECTION -->
            <section id="experience" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-b border-line">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 reveal reveal-up">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-widest text-muted">01 / Career History</p>
                            <h2 class="text-3xl sm:text-4xl font-bold text-ink tracking-tight mt-1">Work Experience</h2>
                        </div>
                        <p class="text-sm text-slate max-w-md">
                            Industry track record spanning two onsite full-stack internships and ongoing freelance engineering delivery.
                        </p>
                    </div>

                    <div class="space-y-4">

                        <?php foreach ($portfolioExperience as $index => $experience): ?>
                            <article class="panel-card rounded-xl p-6 sm:p-8 reveal reveal-left" style="--reveal-delay: <?= (int) $index * 100 ?>ms;">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h3 class="text-xl font-bold text-ink"><?= content_escape($experience['title']) ?></h3>
                                            <span class="px-2.5 py-0.5 rounded bg-subtle text-slate border border-line font-mono text-xs"><?= content_escape($experience['employment_type']) ?></span>
                                        </div>
                                        <p class="text-sm font-semibold text-slate mt-1"><?= content_escape($experience['company']) ?></p>
                                    </div>
                                    <span class="font-mono text-xs px-3 py-1.5 rounded-md bg-subtle text-slate border border-line self-start sm:self-center"><?= content_escape($experience['period']) ?></span>
                                </div>
                                <p class="text-sm sm:text-base text-slate leading-relaxed"><?= nl2br(content_escape($experience['description'])) ?></p>
                            </article>
                        <?php endforeach; ?>

                        <?php if (false): ?>
                        <!-- Role 1: Freelancer — Lapiz Digital Services -->
                        <div class="panel-card rounded-xl p-6 sm:p-8 reveal reveal-left" style="--reveal-delay: 0ms;">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h3 class="text-xl font-bold text-ink">Freelancer</h3>
                                        <span class="px-2.5 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-mono text-xs font-medium">
                                            Current
                                        </span>
                                    </div>
                                    <p class="text-sm font-semibold text-slate mt-1">Lapiz Digital Services</p>
                                </div>
                                <span class="font-mono text-xs px-3 py-1.5 rounded-md bg-subtle text-slate border border-line self-start sm:self-center">
                                    Active Engagement
                                </span>
                            </div>
                            <p class="text-sm sm:text-base text-slate leading-relaxed">
                                Continuing collaboration with Lapiz Digital Services as an independent freelancer—architecting full-stack web features, optimizing backend workflows, and delivering production solutions.
                            </p>
                        </div>

                        <!-- Role 2: Full Stack Developer (Onsite Internship) — Lapiz Digital Services -->
                        <div class="panel-card rounded-xl p-6 sm:p-8 reveal reveal-left" style="--reveal-delay: 110ms;">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h3 class="text-xl font-bold text-ink">Full Stack Developer</h3>
                                        <span class="px-2.5 py-0.5 rounded bg-subtle text-slate border border-line font-mono text-xs">
                                            Onsite Internship
                                        </span>
                                    </div>
                                    <p class="text-sm font-semibold text-slate mt-1">Lapiz Digital Services</p>
                                </div>
                                <span class="font-mono text-xs px-3 py-1.5 rounded-md bg-subtle text-muted border border-line self-start sm:self-center">
                                    Second Internship
                                </span>
                            </div>
                            <p class="text-sm sm:text-base text-slate leading-relaxed">
                                Completed an onsite full-stack development internship focused on end-to-end web application engineering, database integration, responsive UI design, and production deployment workflows.
                            </p>
                        </div>

                        <!-- Role 3: Full Stack Web Developer (Onsite Internship) — Victory Visions -->
                        <div class="panel-card rounded-xl p-6 sm:p-8 reveal reveal-left" style="--reveal-delay: 220ms;">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h3 class="text-xl font-bold text-ink">Full Stack Web Developer</h3>
                                        <span class="px-2.5 py-0.5 rounded bg-subtle text-slate border border-line font-mono text-xs">
                                            Onsite Internship
                                        </span>
                                    </div>
                                    <p class="text-sm font-semibold text-slate mt-1">Victory Visions Software Development Company</p>
                                </div>
                                <span class="font-mono text-xs px-3 py-1.5 rounded-md bg-subtle text-muted border border-line self-start sm:self-center">
                                    First Internship
                                </span>
                            </div>
                            <p class="text-sm sm:text-base text-slate leading-relaxed">
                                Built and maintained full-stack web solutions onsite, translating client requirements into clean frontend interfaces and reliable PHP/MySQL and JavaScript backend logic.
                            </p>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

            <!-- 4. FEATURED PROJECTS SECTION -->
            <section id="projects" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-b border-line bg-surface">
                <div class="max-w-6xl mx-auto">
                    <!-- Header & Category Filter Controls -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal reveal-up">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-widest text-muted">02 / Selected Works</p>
                            <h2 class="text-3xl sm:text-4xl font-bold text-ink tracking-tight mt-1">Featured Projects</h2>
                        </div>

                        <!-- Filter Pills -->
                        <div id="project-filters" class="flex flex-wrap gap-2" role="tablist" aria-label="Filter projects by category">
                            <button type="button" data-filter="all" class="filter-btn active px-3.5 py-2 rounded-md text-xs font-mono font-medium bg-ink text-white border border-ink transition-colors">
                                All (<?= count($portfolioProjects) ?>)
                            </button>
                            <?php foreach ($projectCategories as $category => $categoryLabel): ?>
                                <button type="button" data-filter="<?= content_escape($category) ?>" class="filter-btn px-3.5 py-2 rounded-md text-xs font-mono font-medium bg-surface text-slate border border-line hover:border-ink transition-colors">
                                    <?= content_escape($categoryLabel) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($portfolioProjects as $index => $project): ?>
                            <?php
                            $projectImage = content_safe_url($project['image_url']);
                            $projectLink = content_safe_url($project['link_url']);
                            $technologies = array_filter(array_map('trim', explode(',', $project['technologies'])));
                            ?>
                            <article data-category="<?= content_escape($project['category']) ?>" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: <?= (int) $index * 80 ?>ms;">
                                <div>
                                    <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                        <?php if ($projectImage !== ''): ?>
                                            <img src="<?= content_escape($projectImage) ?>" alt="<?= content_escape($project['title']) ?> preview" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center px-6 text-center font-mono text-xs text-muted"><?= content_escape($project['title']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-6 pb-4">
                                        <div class="flex items-center justify-between gap-2 mb-2.5">
                                            <span class="font-mono text-[11px] uppercase tracking-wider text-muted"><?= content_escape($project['category_label']) ?></span>
                                            <span class="font-mono text-xs text-muted"><?= sprintf('%02d', $index + 1) ?></span>
                                        </div>
                                        <h3 class="text-lg font-bold text-ink mb-2"><?= content_escape($project['title']) ?></h3>
                                        <p class="text-sm text-slate leading-relaxed"><?= nl2br(content_escape($project['description'])) ?></p>
                                    </div>
                                </div>
                                <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between gap-3">
                                    <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                        <?php foreach ($technologies as $technology): ?>
                                            <span class="px-2 py-0.5 rounded bg-surface border border-line"><?= content_escape($technology) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if ($projectLink !== '' && $project['link_label'] !== ''): ?>
                                        <a href="<?= content_escape($projectLink) ?>" <?= preg_match('/^https?:/i', $projectLink) ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="font-mono text-xs font-medium text-ink hover:underline shrink-0"><?= content_escape($project['link_label']) ?> ↗</a>
                                    <?php elseif ($project['link_label'] !== ''): ?>
                                        <span class="font-mono text-xs text-muted shrink-0"><?= content_escape($project['link_label']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if (false): ?>
                    <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        <!-- Project 1: AI Chatbot Assistant -->
                        <article data-category="ai-apps" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: 0ms;">
                            <div>
                                <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                    <!-- Replace src with your project screenshot (e.g., src="images/ai-chatbot.png") -->
                                    <img
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1280' height='720' viewBox='0 0 1280 720'%3E%3Crect width='1280' height='720' fill='%23F4F4F5'/%3E%3Cpath d='M0 180H1280M0 360H1280M0 540H1280M320 0V720M640 0V720M960 0V720' stroke='%23E4E4E7' stroke-width='1.5'/%3E%3Ctext x='640' y='345' font-family='monospace' font-size='24' fill='%2352525B' text-anchor='middle'%3E01 / AI CHATBOT ASSISTANT%3C/text%3E%3Ctext x='640' y='385' font-family='monospace' font-size='18' fill='%2371717A' text-anchor='middle'%3EProject Screenshot Slot (1280 x 720)%3C/text%3E%3C/svg%3E"
                                        alt="AI Chatbot Assistant preview"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                    >
                                </div>
                                <div class="p-6 pb-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">AI &amp; Apps</span>
                                        <span class="font-mono text-xs text-muted">01</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-ink mb-2">
                                        AI Chatbot Assistant
                                    </h3>
                                    <p class="text-sm text-slate leading-relaxed">
                                        Conversational AI assistant engineered for intelligent, context-aware, and responsive user interactions across everyday queries and productivity tasks.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between">
                                <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Python</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">NLP / AI</span>
                                </div>
                                <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="font-mono text-xs font-medium text-ink hover:underline">
                                    GitHub ↗
                                </a>
                            </div>
                        </article>

                        <!-- Project 2: AI Code Generating Bot using LLM (Ollama) -->
                        <article data-category="ai-apps" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: 80ms;">
                            <div>
                                <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                    <!-- Replace src with your project screenshot (e.g., src="images/ollama-code-bot.png") -->
                                    <img
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1280' height='720' viewBox='0 0 1280 720'%3E%3Crect width='1280' height='720' fill='%23F4F4F5'/%3E%3Cpath d='M0 180H1280M0 360H1280M0 540H1280M320 0V720M640 0V720M960 0V720' stroke='%23E4E4E7' stroke-width='1.5'/%3E%3Ctext x='640' y='345' font-family='monospace' font-size='24' fill='%2352525B' text-anchor='middle'%3E02 / AI CODE GENERATING BOT (OLLAMA)%3C/text%3E%3Ctext x='640' y='385' font-family='monospace' font-size='18' fill='%2371717A' text-anchor='middle'%3EProject Screenshot Slot (1280 x 720)%3C/text%3E%3C/svg%3E"
                                        alt="AI Code Generating Bot using LLM (Ollama) preview"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                    >
                                </div>
                                <div class="p-6 pb-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">AI &amp; Apps</span>
                                        <span class="font-mono text-xs text-muted">02</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-ink mb-2">
                                        AI Code Generating Bot using LLM (Ollama)
                                    </h3>
                                    <p class="text-sm text-slate leading-relaxed">
                                        Local LLM-powered code generation tool running on Ollama for fast, offline-capable, and privacy-first developer coding workflows.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between">
                                <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Ollama</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Local LLM</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Python</span>
                                </div>
                                <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="font-mono text-xs font-medium text-ink hover:underline">
                                    GitHub ↗
                                </a>
                            </div>
                        </article>

                        <!-- Project 3: Revelation — Roblox Horror Game -->
                        <article data-category="game-dev" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: 160ms;">
                            <div>
                                <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                    <!-- Replace src with your project screenshot (e.g., src="images/revelation-roblox.png") -->
                                    <img
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1280' height='720' viewBox='0 0 1280 720'%3E%3Crect width='1280' height='720' fill='%23F4F4F5'/%3E%3Cpath d='M0 180H1280M0 360H1280M0 540H1280M320 0V720M640 0V720M960 0V720' stroke='%23E4E4E7' stroke-width='1.5'/%3E%3Ctext x='640' y='345' font-family='monospace' font-size='24' fill='%2352525B' text-anchor='middle'%3E03 / REVELATION (ROBLOX HORROR)%3C/text%3E%3Ctext x='640' y='385' font-family='monospace' font-size='18' fill='%2371717A' text-anchor='middle'%3EProject Screenshot Slot (1280 x 720)%3C/text%3E%3C/svg%3E"
                                        alt="Revelation Roblox Horror Game preview"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                    >
                                </div>
                                <div class="p-6 pb-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">Game Dev</span>
                                        <span class="font-mono text-xs text-muted">03</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-ink mb-2">
                                        Revelation
                                    </h3>
                                    <p class="text-sm text-slate leading-relaxed">
                                        Original Roblox Horror Game featuring atmospheric suspense, custom gameplay scripting, dynamic lighting, and immersive interactive environments.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between">
                                <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Roblox Studio</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Lua</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Horror</span>
                                </div>
                                <span class="font-mono text-xs text-muted">Roblox</span>
                            </div>
                        </article>

                        <!-- Project 4: DevWithSam — Portfolio -->
                        <article data-category="web" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: 240ms;">
                            <div>
                                <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                    <!-- Replace src with your project screenshot (e.g., src="images/devwithsam-portfolio.png") -->
                                    <img
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1280' height='720' viewBox='0 0 1280 720'%3E%3Crect width='1280' height='720' fill='%23F4F4F5'/%3E%3Cpath d='M0 180H1280M0 360H1280M0 540H1280M320 0V720M640 0V720M960 0V720' stroke='%23E4E4E7' stroke-width='1.5'/%3E%3Ctext x='640' y='345' font-family='monospace' font-size='24' fill='%2352525B' text-anchor='middle'%3E04 / DEVWITHSAM PORTFOLIO%3C/text%3E%3Ctext x='640' y='385' font-family='monospace' font-size='18' fill='%2371717A' text-anchor='middle'%3EProject Screenshot Slot (1280 x 720)%3C/text%3E%3C/svg%3E"
                                        alt="DevWithSam Portfolio preview"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                    >
                                </div>
                                <div class="p-6 pb-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">Web</span>
                                        <span class="font-mono text-xs text-muted">04</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-ink mb-2">
                                        DevWithSam
                                    </h3>
                                    <p class="text-sm text-slate leading-relaxed">
                                        Personal engineering and cybersecurity portfolio built with clean responsive architecture, category filtering, and PHP backend contact handling.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between">
                                <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">HTML/CSS/JS</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">PHP</span>
                                </div>
                                <a href="#about" class="font-mono text-xs font-medium text-ink hover:underline">
                                    Live ↗
                                </a>
                            </div>
                        </article>

                        <!-- Project 5: Wallibear -->
                        <article data-category="web" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: 320ms;">
                            <div>
                                <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                    <!-- Replace src with your project screenshot (e.g., src="images/wallibear.png") -->
                                    <img
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1280' height='720' viewBox='0 0 1280 720'%3E%3Crect width='1280' height='720' fill='%23F4F4F5'/%3E%3Cpath d='M0 180H1280M0 360H1280M0 540H1280M320 0V720M640 0V720M960 0V720' stroke='%23E4E4E7' stroke-width='1.5'/%3E%3Ctext x='640' y='345' font-family='monospace' font-size='24' fill='%2352525B' text-anchor='middle'%3E05 / WALLIBEAR WALLPAPERS%3C/text%3E%3Ctext x='640' y='385' font-family='monospace' font-size='18' fill='%2371717A' text-anchor='middle'%3EProject Screenshot Slot (1280 x 720)%3C/text%3E%3C/svg%3E"
                                        alt="Wallibear Free Wallpaper Website preview"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                    >
                                </div>
                                <div class="p-6 pb-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">Web</span>
                                        <span class="font-mono text-xs text-muted">05</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-ink mb-2">
                                        Wallibear
                                    </h3>
                                    <p class="text-sm text-slate leading-relaxed">
                                        Free wallpaper web platform offering curated high-resolution wallpapers with clean visual browsing, fast search, and instant downloads.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between">
                                <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">HTML/CSS/JS</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">PHP/MySQL</span>
                                </div>
                                <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="font-mono text-xs font-medium text-ink hover:underline">
                                    GitHub ↗
                                </a>
                            </div>
                        </article>

                        <!-- Project 6: AceBeats -->
                        <article data-category="ai-apps" class="project-card panel-card rounded-xl overflow-hidden flex flex-col justify-between group reveal reveal-up" style="--reveal-delay: 400ms;">
                            <div>
                                <div class="aspect-video w-full bg-subtle border-b border-line overflow-hidden relative">
                                    <!-- Replace src with your project screenshot (e.g., src="images/acebeats-app.png") -->
                                    <img
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1280' height='720' viewBox='0 0 1280 720'%3E%3Crect width='1280' height='720' fill='%23F4F4F5'/%3E%3Cpath d='M0 180H1280M0 360H1280M0 540H1280M320 0V720M640 0V720M960 0V720' stroke='%23E4E4E7' stroke-width='1.5'/%3E%3Ctext x='640' y='345' font-family='monospace' font-size='24' fill='%2352525B' text-anchor='middle'%3E06 / ACEBEATS ANDROID APP%3C/text%3E%3Ctext x='640' y='385' font-family='monospace' font-size='18' fill='%2371717A' text-anchor='middle'%3EProject Screenshot Slot (1280 x 720)%3C/text%3E%3C/svg%3E"
                                        alt="AceBeats Android Binaural Beats App preview"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                    >
                                </div>
                                <div class="p-6 pb-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">AI &amp; Apps</span>
                                        <span class="font-mono text-xs text-muted">06</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-ink mb-2">
                                        AceBeats
                                    </h3>
                                    <p class="text-sm text-slate leading-relaxed">
                                        Android application designed for streaming and listening to focus-enhancing binaural beats for deep study, relaxation, and productivity.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-line bg-canvas/60 flex items-center justify-between">
                                <div class="flex flex-wrap gap-1.5 font-mono text-[11px] text-slate">
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Android</span>
                                    <span class="px-2 py-0.5 rounded bg-surface border border-line">Java / .NET MAUI</span>
                                </div>
                                <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="font-mono text-xs font-medium text-ink hover:underline">
                                    GitHub ↗
                                </a>
                            </div>
                        </article>

                    </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- 5. TECHNICAL SKILLS MATRIX -->
            <section id="skills" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-b border-line">
                <div class="max-w-6xl mx-auto">
                    <div class="mb-12 reveal reveal-up">
                        <p class="font-mono text-xs uppercase tracking-widest text-muted">03 / Capabilities</p>
                        <h2 class="text-3xl sm:text-4xl font-bold text-ink tracking-tight mt-1">Technical Skills</h2>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <?php foreach ($portfolioSkills as $index => $skillGroup): ?>
                            <article class="panel-card rounded-xl p-6 sm:p-7 reveal reveal-up" style="--reveal-delay: <?= (int) $index * 110 ?>ms;">
                                <div class="border-b border-line pb-4 mb-5">
                                    <p class="font-mono text-xs text-muted mb-1"><?= content_escape($skillGroup['subtitle']) ?></p>
                                    <h3 class="text-lg font-bold text-ink"><?= content_escape($skillGroup['title']) ?></h3>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach (preg_split('/\r\n|\r|\n/', $skillGroup['items']) as $skill): ?>
                                        <?php if (trim($skill) !== ''): ?><span class="px-3 py-1.5 rounded-md bg-subtle text-ink font-mono text-xs border border-line"><?= content_escape(trim($skill)) ?></span><?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- 6. EDUCATION & ACADEMIC CREDENTIALS -->
            <section id="education" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-b border-line bg-surface">
                <div class="max-w-6xl mx-auto">
                    <div class="mb-12 reveal reveal-up">
                        <p class="font-mono text-xs uppercase tracking-widest text-muted">04 / Academic Record</p>
                        <h2 class="text-3xl sm:text-4xl font-bold text-ink tracking-tight mt-1">Education</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($portfolioEducation as $index => $education): ?>
                            <article class="panel-card rounded-xl p-6 sm:p-8 flex flex-col justify-between reveal <?= $index % 2 === 0 ? 'reveal-left' : 'reveal-right' ?>" style="--reveal-delay: <?= (int) $index * 120 ?>ms;">
                                <div>
                                    <div class="flex items-start justify-between gap-4 mb-4">
                                        <span class="font-mono text-xs uppercase tracking-wider text-muted"><?= content_escape($education['level']) ?></span>
                                        <?php if ($education['score'] !== ''): ?><span class="px-3 py-1 rounded-md bg-ink text-white font-mono text-xs font-semibold"><?= content_escape($education['score']) ?></span><?php endif; ?>
                                    </div>
                                    <h3 class="text-xl font-bold text-ink"><?= content_escape($education['institution']) ?></h3>
                                    <p class="text-sm font-medium text-slate mt-1.5"><?= nl2br(content_escape($education['description'])) ?></p>
                                </div>
                                <div class="mt-6 pt-4 border-t border-line flex items-center justify-between gap-4 font-mono text-xs text-muted">
                                    <span><?= content_escape($education['detail_left']) ?></span>
                                    <span><?= content_escape($education['detail_right']) ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- 7. CONTACT & MESSAGE SECTION -->
            <section id="contact" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8">
                <div class="max-w-6xl mx-auto">
                    <div class="panel-card rounded-xl p-6 sm:p-10 lg:p-12 reveal reveal-up">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                            <!-- Left Column: Direct Contact (Slides in from Left) -->
                            <div class="lg:col-span-5 space-y-6 reveal reveal-left" style="--reveal-delay: 60ms;">
                                <div>
                                    <p class="font-mono text-xs uppercase tracking-widest text-muted">05 / Contact</p>
                                    <h2 class="text-3xl font-bold text-ink tracking-tight mt-1">Start a Conversation</h2>
                                </div>
                                <p class="text-sm sm:text-base text-slate leading-relaxed">
                                    Available for full-stack web engineering, freelance development, local LLM integrations, security assessments, and Roblox game development inquiries.
                                </p>

                                <!-- Email Copy Row -->
                                <div class="p-4 rounded-lg bg-subtle border border-line space-y-2.5">
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-muted">Direct Email</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <a href="mailto:samgladson07@gmail.com" class="font-mono text-sm font-semibold text-ink hover:underline truncate">
                                            samgladson07@gmail.com
                                        </a>
                                        <button id="copy-email-btn" type="button" class="px-3 py-1.5 rounded-md bg-ink text-white font-mono text-xs hover:bg-zinc-800 transition-colors shrink-0">
                                            Copy
                                        </button>
                                    </div>
                                </div>

                                <!-- GitHub Link Row -->
                                <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-4 rounded-lg bg-surface border border-line hover:border-ink transition-colors group">
                                    <div>
                                        <p class="font-semibold text-sm text-ink">GitHub Profile</p>
                                        <p class="font-mono text-xs text-slate mt-0.5">github.com/SamJoel2007</p>
                                    </div>
                                    <span class="font-mono text-sm text-slate group-hover:text-ink transition-colors" aria-hidden="true">↗</span>
                                </a>
                            </div>

                            <!-- Right Column: PHP Contact Form (Untouched Backend Integration, Slides in from Right) -->
                            <div class="lg:col-span-7 bg-subtle/60 rounded-xl p-6 sm:p-8 border border-line reveal reveal-right" style="--reveal-delay: 140ms;">
                                <h3 class="text-lg font-bold text-ink mb-1">Send a Direct Message</h3>
                                <p class="text-xs text-slate mb-6">Messages are routed directly to Samraj V.</p>

                                <form id="contact-form" action="manage.php" method="post" class="space-y-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="sender-name" class="block font-mono text-xs text-slate mb-1.5">Your Name</label>
                                            <input id="sender-name" name="name" type="text" maxlength="150" required placeholder="e.g., Alex Mercer" class="w-full px-3.5 py-2.5 rounded-md bg-surface border border-line text-sm text-ink placeholder:text-muted/60 focus:outline-none focus:border-ink transition-colors">
                                        </div>
                                        <div>
                                            <label for="sender-topic" class="block font-mono text-xs text-slate mb-1.5">Topic</label>
                                            <select id="sender-topic" name="topic" required class="w-full px-3.5 py-2.5 rounded-md bg-surface border border-line text-sm text-ink focus:outline-none focus:border-ink transition-colors">
                                                <option value="1">Full Stack Web Project</option>
                                                <option value="2">Freelance Inquiry</option>
                                                <option value="3">AI / LLM Tool Collaboration</option>
                                                <option value="4">Cybersecurity / OSINT</option>
                                                <option value="5">Roblox Game Dev</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="sender-message" class="block font-mono text-xs text-slate mb-1.5">Message</label>
                                        <textarea id="sender-message" name="message" rows="4" maxlength="5000" required placeholder="Describe your project scope, timeline, or inquiry..." class="w-full px-3.5 py-2.5 rounded-md bg-surface border border-line text-sm text-ink placeholder:text-muted/60 focus:outline-none focus:border-ink transition-colors resize-none"></textarea>
                                    </div>

                                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-ink text-white font-medium text-sm hover:bg-zinc-800 transition-colors">
                                        <span>Send Message</span>
                                        <span aria-hidden="true">→</span>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

        </main>

        <!-- FOOTER -->
        <footer class="border-t border-line bg-surface py-8 px-4 sm:px-6 lg:px-8 reveal reveal-up">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div class="flex items-center gap-2 text-sm">
                    <span class="font-bold text-ink">DevWithSam</span>
                    <span class="text-muted">•</span>
                    <span class="text-slate">Samraj V</span>
                </div>
                <div class="flex items-center gap-6 text-xs font-mono text-slate">
                    <a href="https://github.com/SamJoel2007" target="_blank" rel="noopener noreferrer" class="hover:text-ink transition-colors">GitHub</a>
                    <a href="mailto:samgladson07@gmail.com" class="hover:text-ink transition-colors">samgladson07@gmail.com</a>
                    <span>© <span id="current-year">2026</span></span>
                </div>
            </div>
        </footer>

    </div>

    <!-- JAVASCRIPT: Scroll Transitions, UI Interactions & Untouched PHP Contact Handler -->
    <script>
        // Set current footer year
        document.getElementById('current-year').textContent = new Date().getFullYear();

        // ==========================================
        // 1. SCROLL-TRIGGERED SLIDE TRANSITIONS
        // ==========================================
        const revealElements = document.querySelectorAll('.reveal');

        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -36px 0px'
            });

            revealElements.forEach(el => revealObserver.observe(el));
        } else {
            revealElements.forEach(el => el.classList.add('is-visible'));
        }

        // ==========================================
        // 2. TOAST NOTIFICATION HELPER
        // ==========================================
        let toastTimeout;
        function showToast(title, message, isError = false) {
            const toastBox = document.getElementById('toast-box');
            const toastTitle = document.getElementById('toast-title');
            const toastMsg = document.getElementById('toast-message');
            const toastBadge = document.getElementById('toast-badge');

            toastTitle.textContent = title;
            toastMsg.textContent = message;
            toastBadge.className = isError
                ? 'w-2 h-2 rounded-full bg-red-400 shrink-0'
                : 'w-2 h-2 rounded-full bg-emerald-400 shrink-0';

            toastBox.classList.remove('translate-y-24', 'opacity-0');
            toastBox.classList.add('translate-y-0', 'opacity-100');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toastBox.classList.add('translate-y-24', 'opacity-0');
                toastBox.classList.remove('translate-y-0', 'opacity-100');
            }, 3200);
        }

        // ==========================================
        // 3. CLIPBOARD COPY
        // ==========================================
        const copyEmailBtn = document.getElementById('copy-email-btn');
        if (copyEmailBtn) {
            copyEmailBtn.addEventListener('click', () => {
                const emailText = 'samgladson07@gmail.com';
                const tempInput = document.createElement('textarea');
                tempInput.value = emailText;
                tempInput.setAttribute('readonly', '');
                tempInput.style.position = 'absolute';
                tempInput.style.left = '-9999px';
                document.body.appendChild(tempInput);
                tempInput.select();
                try {
                    document.execCommand('copy');
                    showToast('Email Copied', emailText, false);
                } catch (err) {
                    showToast('Email Address', emailText, false);
                }
                document.body.removeChild(tempInput);
            });
        }

        // ==========================================
        // 4. CONTACT FORM SUBMISSION (manage.php)
        // ==========================================
        const contactForm = document.getElementById('contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitButton = contactForm.querySelector('button[type="submit"]');
                const submitLabel = submitButton.querySelector('span');
                submitButton.disabled = true;
                submitLabel.textContent = 'Sending...';

                try {
                    const response = await fetch(contactForm.action, {
                        method: 'POST',
                        body: new FormData(contactForm),
                        headers: { 'Accept': 'application/json' }
                    });
                    const result = await response.json();
                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Unable to send your message.');
                    }

                    contactForm.reset();
                    showToast('Message Sent', 'Thanks for reaching out to Samraj V.', false);
                } catch (error) {
                    showToast('Message Not Sent', error.message || 'Please try again later.', true);
                } finally {
                    submitButton.disabled = false;
                    submitLabel.textContent = 'Send Message';
                }
            });
        }

        // ==========================================
        // 5. MOBILE MENU TOGGLE
        // ==========================================
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuLabel = document.getElementById('mobile-menu-label');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden');
                mobileMenuLabel.textContent = isHidden ? 'CLOSE' : 'MENU';
            });

            mobileNavLinks.forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenuLabel.textContent = 'MENU';
                });
            });
        }

        // ==========================================
        // 6. DYNAMIC HERO ROLE SWITCHER
        // ==========================================
        const roles = [
            'Full Stack Web Developer',
            'Penetration Tester',
            'Content Creator',
            'Roblox Game Developer'
        ];
        let currentRoleIdx = 0;
        const roleTextEl = document.getElementById('dynamic-role-text');
        const roleBadgeBtns = document.querySelectorAll('.role-badge-btn');

        function setRole(index) {
            currentRoleIdx = index % roles.length;
            if (!roleTextEl) return;
            roleTextEl.classList.add('role-hidden');
            setTimeout(() => {
                roleTextEl.textContent = roles[currentRoleIdx];
                roleTextEl.classList.remove('role-hidden');
            }, 180);

            roleBadgeBtns.forEach((btn, idx) => {
                if (idx === currentRoleIdx) {
                    btn.classList.add('bg-ink', 'text-white', 'border-ink');
                    btn.classList.remove('bg-subtle', 'text-slate', 'border-line');
                } else {
                    btn.classList.remove('bg-ink', 'text-white', 'border-ink');
                    btn.classList.add('bg-subtle', 'text-slate', 'border-line');
                }
            });
        }

        roleBadgeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.getAttribute('data-role-index'), 10);
                setRole(idx);
            });
        });

        setRole(0);
        setInterval(() => {
            setRole(currentRoleIdx + 1);
        }, 3800);

        // ==========================================
        // 7. PROJECT CATEGORY FILTERING
        // ==========================================
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectCards = document.querySelectorAll('.project-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-filter');

                filterBtns.forEach(b => {
                    b.classList.remove('bg-ink', 'text-white', 'border-ink');
                    b.classList.add('bg-surface', 'text-slate', 'border-line');
                });
                btn.classList.add('bg-ink', 'text-white', 'border-ink');
                btn.classList.remove('bg-surface', 'text-slate', 'border-line');

                let visibleIndex = 0;
                projectCards.forEach(card => {
                    const category = card.getAttribute('data-category');
                    card.style.setProperty('--reveal-delay', '0ms');

                    if (filter === 'all' || category === filter) {
                        card.style.display = 'flex';
                        card.classList.remove('is-visible');
                        const delay = visibleIndex * 60;
                        visibleIndex++;
                        requestAnimationFrame(() => {
                            setTimeout(() => {
                                card.classList.add('is-visible');
                            }, delay);
                        });
                    } else {
                        card.classList.remove('is-visible');
                        setTimeout(() => {
                            if (btn.getAttribute('data-filter') !== 'all' && card.getAttribute('data-category') !== btn.getAttribute('data-filter')) {
                                card.style.display = 'none';
                            }
                        }, 180);
                    }
                });
            });
        });
    </script>
</body>
</html>