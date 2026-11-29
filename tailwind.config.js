// Skala warna dipetakan eksplisit (brand = blue, gold = amber) agar tidak
// bergantung pada interop import tailwindcss/colors di loader jiti.
const blue = {
    50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa',
    500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a', 950: '#172554',
};

const amber = {
    50: '#fffbeb', 100: '#fef3c7', 200: '#fde68a', 300: '#fcd34d', 400: '#fbbf24',
    500: '#f59e0b', 600: '#d97706', 700: '#b45309', 800: '#92400e', 900: '#78350f', 950: '#451a03',
};

// Palet kustom mint/teal (dipakai .mint-chip & tema dashboard sekolah)
const mint = {
    50: '#f0fdf9', 100: '#d9f7ec', 200: '#b3ecd9', 300: '#7fdfc0', 400: '#43c79f',
    500: '#1cab8b', 600: '#128a71', 700: '#0e6f5b', 800: '#0d574a', 900: '#0b4a3f', 950: '#03322a',
};

export default {
    darkMode: 'class',
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            maxWidth: {
                site: '72rem',
            },
            colors: {
                brand: blue,
                gold: amber,
                mint,
                ink: '#0f172a',
                muted: '#64748b',
                surface: '#f7f9fc',
                'surface-raised': '#ffffff',
                'surface-sunken': '#eef2f7',
                slate: {
                    750: '#24303f',  /* quarter-shade between 700 (#334155) & 800 (#1e293b) */
                    850: '#020617',  /* deep surface - matches --color-surface */
                    900: '#0f172a',  /* raised surface - matches --color-surface-raised */
                    950: '#020617',  /* sunken surface - matches --color-surface-sunken */
                },
            },
            boxShadow: {
                card: '0 0 0 1px rgba(148,163,184,0.1), 0 1px 2px rgba(15,23,42,0.04), 0 8px 24px -8px rgba(15,23,42,0.08)',
                'card-hover': '0 0 0 1px rgba(148,163,184,0.16), 0 4px 8px -2px rgba(15,23,42,0.06), 0 20px 44px -12px rgba(15,23,42,0.16)',
                soft: '0 2px 8px -2px rgba(15,23,42,0.06), 0 12px 32px -16px rgba(15,23,42,0.12)',
                'soft-dark': '0 2px 8px -2px rgba(0,0,0,0.4), 0 12px 32px -16px rgba(0,0,0,0.6)',
                'card-dark': '0 0 0 1px rgba(255,255,255,0.08), 0 1px 2px rgba(0,0,0,0.35), 0 8px 24px -8px rgba(0,0,0,0.5)',
                'card-dark-hover': '0 0 0 1px rgba(255,255,255,0.12), 0 4px 8px -2px rgba(0,0,0,0.4), 0 20px 44px -12px rgba(0,0,0,0.6)',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-6px)' },
                },
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-30px)' },
                },
                'float-slower': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-18px)' },
                },
                drift: {
                    '0%, 100%': { opacity: '0.35', transform: 'translate(0, 0)' },
                    '33%': { opacity: '1', transform: 'translate(10px, -16px)' },
                    '66%': { opacity: '0.6', transform: 'translate(-8px, -6px)' },
                },
                aurora: {
                    '0%, 100%': { opacity: '0.65', transform: 'scale(1) translateY(0)' },
                    '50%': { opacity: '1', transform: 'scale(1.12) translateY(-26px)' },
                },
                shimmer: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(100%)' },
                },
                glint: {
                    '0%, 15%': { transform: 'translateX(0)' },
                    '60%, 100%': { transform: 'translateX(220%)' },
                },
                sweep: {
                    '0%': { transform: 'translateX(-130%)' },
                    '100%': { transform: 'translateX(460%)' },
                },
                'slide-in-left': {
                    '0%': { opacity: '0', transform: 'translateX(-30px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
            },
            animation: {
                float: 'float 3s ease-in-out infinite',
                'float-slow': 'float-slow 6s ease-in-out infinite',
                'float-slower': 'float-slower 9s ease-in-out infinite',
                drift: 'drift 7s ease-in-out infinite',
                aurora: 'aurora 12s ease-in-out infinite',
                shimmer: 'shimmer 3s linear infinite',
                glint: 'glint 3s cubic-bezier(0.4, 0, 0.2, 1) infinite',
                sweep: 'sweep 6.5s cubic-bezier(0.4, 0, 0.2, 1) infinite',
                'slide-in-left': 'slide-in-left 0.7s cubic-bezier(0.22, 1, 0.36, 1) both',
                'fade-in': 'fade-in 0.4s ease-out both',
            },
        },
    },
    plugins: [],
};
