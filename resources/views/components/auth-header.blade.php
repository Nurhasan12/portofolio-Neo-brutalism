@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center space-y-1.5">
    <h1 class="font-[family-name:var(--font-display)] text-2xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
        {{ $title }}
    </h1>
    <p class="text-xs sm:text-sm text-[#475569] dark:text-[#94A3B8]">
        {{ $description }}
    </p>
</div>
