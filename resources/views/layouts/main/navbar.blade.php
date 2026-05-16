<!-- TopNavBar -->
<header
    class="sticky top-0 w-full border-b-4 border-black dark:border-white z-50 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] flex justify-between items-center px-8 py-4">
    <div
        class="text-4xl font-headline-xl text-black dark:text-white italic border-r-4 border-black dark:border-white pr-4 font-black uppercase tracking-tighter">
        THE PORTFOLIO TIMES
    </div>
    <nav class="hidden md:flex gap-4">
        <a class="text-black bg-primary-container border-2 border-black px-3 py-1 font-epilogue font-black uppercase tracking-tighter hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all active:scale-95"
            href="#">INDEX</a>
        <a class="text-black dark:text-white hover:text-primary-container font-epilogue font-black uppercase tracking-tighter px-3 py-1 hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all active:scale-95"
            href="#">WORKS</a>
        <a class="text-black dark:text-white hover:text-primary-container font-epilogue font-black uppercase tracking-tighter px-3 py-1 hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all active:scale-95"
            href="#">ARCHIVE</a>
        <a class="text-black dark:text-white hover:text-primary-container font-epilogue font-black uppercase tracking-tighter px-3 py-1 hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all active:scale-95"
            href="#">CONTACT</a>
    </nav>
    <a href="{{ route('dashboard') }}" class="inline-block">
        <button
            class="bg-primary-container text-black font-epilogue font-black uppercase tracking-tighter px-6 py-2 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
            HIRE ME
        </button>
    </a>
</header>
