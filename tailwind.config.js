import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/View/Components/**/*.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Montserrat', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms, typography],
    
    // Production optimizations
    corePlugins: {
        preflight: true,
    },
    
    // Safelist critical classes that might be dynamically generated
    safelist: [
        'bg-red-500',
        'bg-green-500', 
        'bg-blue-500',
        'text-red-500',
        'text-green-500',
        'text-blue-500',
    ]
};
