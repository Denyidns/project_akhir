{{-- Custom KuliahKu Logo for Filament Admin Panel --}}
<div {{ $attributes->class(['fi-logo flex items-center gap-3']) }}>
    <span style="padding: 0.5rem; background: linear-gradient(135deg, #4f46e5, #8b5cf6); border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.2); display: flex; align-items: center; justify-content: center;">
        <svg style="width: 1.25rem; height: 1.25rem; color: white;" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Book Pages on the Left -->
            <path d="M15 35C25 30 40 32 50 38V88C40 82 25 80 15 85V35Z" fill="white" opacity="0.3" />
            <path d="M20 32C30 27 45 29 55 35V85C45 79 30 77 20 82V32Z" fill="white" opacity="0.6" />
            <path d="M25 29C35 24 50 26 60 32V82C50 76 35 74 25 79V29Z" fill="white" />
            <!-- Spine Line -->
            <path d="M60 32V82" stroke="white" stroke-width="6" stroke-linecap="round" />
            <!-- K-Checkmark on the Right -->
            <path d="M60 55L75 75L95 35" stroke="white" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M78 68L95 82" stroke="white" stroke-width="8" stroke-linecap="round" />
        </svg>
    </span>
    <span style="font-weight: 700; font-size: 1.125rem; background: linear-gradient(to right, #fafafa, #d4d4d8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
        KuliahKu<span style="-webkit-text-fill-color: #818cf8; font-weight: 300; margin-left: 0.25rem; font-size: 0.875rem;">Admin</span>
    </span>
</div>
