<!-- TopNavBar -->
<header
    class="sticky top-0 w-full border-b-4 border-black dark:border-white z-50 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] flex justify-between items-center px-4 md:px-8 py-3 md:py-4">

    <!-- Brand Logo -->
    <div
        class="text-lg md:text-4xl font-headline-xl text-black dark:text-white italic border-r-4 border-black dark:border-white pr-4 font-black uppercase tracking-tighter leading-tight">
        THE PORTFOLIO<br class="md:hidden"> TIMES
    </div>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex gap-4">
        <a class="nav-link text-black font-epilogue font-black uppercase tracking-tighter px-3 py-1 border-2 transition-all duration-150 active:scale-95 active-nav"
            href="#home">INDEX</a>
        <a class="nav-link text-black dark:text-white font-epilogue font-black uppercase tracking-tighter px-3 py-1 border-2 border-transparent transition-all duration-150 active:scale-95"
            href="#experience">EXPERIENCE</a>
        <a class="nav-link text-black dark:text-white font-epilogue font-black uppercase tracking-tighter px-3 py-1 border-2 border-transparent transition-all duration-150 active:scale-95"
            href="#projects">PROJECTS</a>
        <a class="nav-link text-black dark:text-white font-epilogue font-black uppercase tracking-tighter px-3 py-1 border-2 border-transparent transition-all duration-150 active:scale-95"
            href="#skills">SKILLS</a>
        <a class="nav-link text-black dark:text-white font-epilogue font-black uppercase tracking-tighter px-3 py-1 border-2 border-transparent transition-all duration-150 active:scale-95"
            href="#education">EDUCATION</a>
        <a class="nav-link text-black dark:text-white font-epilogue font-black uppercase tracking-tighter px-3 py-1 border-2 border-transparent transition-all duration-150 active:scale-95"
            href="#contact">CONTACT</a>
    </nav>

    <!-- Right Side: Hire Me + Hamburger -->
    <div class="flex items-center gap-3">
        <a href="mailto:hello.nurhasansz@gmail.com" class="inline-block">
            <button
                class="bg-primary-container text-black font-epilogue font-black uppercase tracking-tighter px-3 py-1.5 md:px-6 md:py-2 text-xs md:text-sm border-2 md:border-4 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] md:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                HIRE ME
            </button>
        </a>

        <!-- Mobile Hamburger Button -->
        <button id="mobile-menu-btn"
            class="md:hidden flex flex-col justify-center items-center w-9 h-9 border-2 border-black bg-white relative"
            aria-label="Toggle menu" aria-expanded="false">
            <span class="hamburger-bar block w-5 h-0.5 bg-black transition-all duration-300"></span>
            <span class="hamburger-bar block w-5 h-0.5 bg-black mt-1 transition-all duration-300"></span>
            <span class="hamburger-bar block w-5 h-0.5 bg-black mt-1 transition-all duration-300"></span>
        </button>
    </div>
</header>

<!-- Mobile Menu Drawer -->
<div id="mobile-menu" class="md:hidden fixed top-0 left-0 w-full h-full z-40 pointer-events-none">
    <!-- Backdrop -->
    <div id="mobile-menu-backdrop"
        class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300 pointer-events-none">
    </div>
    <!-- Drawer Panel -->
    <div id="mobile-menu-panel"
        class="absolute top-0 right-0 h-full w-72 bg-white border-l-4 border-black shadow-[-8px_0px_0px_0px_rgba(0,0,0,1)] translate-x-full transition-transform duration-300 flex flex-col">

        <!-- Drawer Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b-4 border-black bg-primary-container">
            <span class="font-headline-md font-black uppercase text-black tracking-tighter">NAVIGATION</span>
            <button id="mobile-menu-close"
                class="w-8 h-8 border-2 border-black bg-white flex items-center justify-center hover:bg-black hover:text-white transition-colors">
                <span class="font-black text-lg leading-none">&times;</span>
            </button>
        </div>

        <!-- Drawer Nav Links -->
        <nav class="flex flex-col gap-0 flex-1 overflow-y-auto">
            <a href="#home"
                class="mobile-nav-link font-epilogue font-black uppercase tracking-tighter text-xl px-6 py-5 border-b-2 border-black/10 text-black hover:bg-primary-container hover:border-black transition-colors flex items-center gap-3">
                <span class="text-primary font-black text-sm">#01</span>
                INDEX
            </a>
            <a href="#experience"
                class="mobile-nav-link font-epilogue font-black uppercase tracking-tighter text-xl px-6 py-5 border-b-2 border-black/10 text-black hover:bg-primary-container hover:border-black transition-colors flex items-center gap-3">
                <span class="text-primary font-black text-sm">#02</span>
                EXPERIENCE
            </a>
            <a href="#projects"
                class="mobile-nav-link font-epilogue font-black uppercase tracking-tighter text-xl px-6 py-5 border-b-2 border-black/10 text-black hover:bg-primary-container hover:border-black transition-colors flex items-center gap-3">
                <span class="text-primary font-black text-sm">#03</span>
                PROJECTS
            </a>
            <a href="#SKILLS"
                class="mobile-nav-link font-epilogue font-black uppercase tracking-tighter text-xl px-6 py-5 border-b-2 border-black/10 text-black hover:bg-primary-container hover:border-black transition-colors flex items-center gap-3">
                <span class="text-primary font-black text-sm">#04</span>
                SKILLS
            </a>
            <a href="#education"
                class="mobile-nav-link font-epilogue font-black uppercase tracking-tighter text-xl px-6 py-5 border-b-2 border-black/10 text-black hover:bg-primary-container hover:border-black transition-colors flex items-center gap-3">
                <span class="text-primary font-black text-sm">#05</span>
                EDUCATION
            </a>
            <a href="#contact"
                class="mobile-nav-link font-epilogue font-black uppercase tracking-tighter text-xl px-6 py-5 border-b-2 border-black/10 text-black hover:bg-primary-container hover:border-black transition-colors flex items-center gap-3">
                <span class="text-primary font-black text-sm">#06</span>
                CONTACT
            </a>
        </nav>

        <!-- Drawer Footer -->
        <div class="px-6 py-6 border-t-4 border-black bg-zinc-100">
            <a href="mailto:hello.nurhasansz@gmail.com"
                class="block text-center bg-primary-container text-black font-epilogue font-black uppercase tracking-tighter py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                HIRE ME
            </a>
        </div>
    </div>
</div>

<script>
    (function() {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const panel = document.getElementById('mobile-menu-panel');
        const backdrop = document.getElementById('mobile-menu-backdrop');
        const closeBtn = document.getElementById('mobile-menu-close');
        const navLinks = document.querySelectorAll('.mobile-nav-link');

        function openMenu() {
            menu.classList.remove('pointer-events-none');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            panel.classList.remove('translate-x-full');
            btn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeMenu() {
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            panel.classList.add('translate-x-full');
            btn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
            setTimeout(() => {
                menu.classList.add('pointer-events-none');
            }, 300);
        }

        btn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);
        backdrop.addEventListener('click', closeMenu);

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                closeMenu();
                // smooth scroll polyfill for anchor
                const href = link.getAttribute('href');
                if (href && href.startsWith('#')) {
                    const target = document.querySelector(href);
                    if (target) {
                        setTimeout(() => {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }, 320);
                    }
                }
            });
        });

        // Smooth scroll for desktop nav links too
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    })();
</script>
