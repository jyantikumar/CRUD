<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Or 'media' for system preference
            theme: {
                extend: {
                    colors: {
                        'dark-bg': '#121212',
                        'dark-panel': '#1F1F1F',
                        'dark-text': '#E0E0E0',
                        'dark-subtext': '#A0A0A0',
                        'dark-border': '#333333',
                        'btn-bg-default': '#2A2A2A',
                        'btn-bg-users': '#3A3A3A',
                    },
                }
            }
        }
    </script>
    <title>Enhanced Dark Mode Panel (Tailwind)</title>
</head>
<body class="flex justify-center items-center min-h-screen bg-dark-bg text-dark-text p-5 font-sans">

    <svg class="hidden">
        <symbol id="icon-book-open" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21.75l-4.5-2.61v-4.63l4.5 2.61 4.5-2.61v4.63l-4.5 2.61zm0 0V2.25M6.75 6.75h-.75M17.25 6.75h.75M12 2.25v19.5" />
        </symbol>
        <symbol id="icon-chart-bar" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l4.5 4.5l4.5-4.5M12 3l-4.5 4.5l-4.5-4.5" />
        </symbol>
        <symbol id="icon-cog" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 12.579a.75.75 0 0 1-1.282-.871l2.5-4.331c.214-.37.761-.37 1.282 0l2.5 4.331a.75.75 0 0 1-1.282.871l-1.92-1.109-1.92 1.109zM12 3a.75.75 0 0 1 .75.75V7a.75.75 0 0 1-1.5 0V3.75A.75.75 0 0 1 12 3zM3.75 12a.75.75 0 0 1 0-1.5H7a.75.75 0 0 1 0 1.5H3.75zM17 12a.75.75 0 0 1 0-1.5h3.25a.75.75 0 0 1 0 1.5H17zM12 17a.75.75 0 0 1-.75.75v3.25a.75.75 0 0 1 1.5 0V17.75a.75.75 0 0 1-.75-.75zM5.56 5.56a.75.75 0 0 1 1.06 0L8 6.94a.75.75 0 0 1 0 1.06l-.53.53a.75.75 0 0 1-1.06 0L5.56 5.56zm10.88 10.88a.75.75 0 0 1-1.06 0L14 15.06a.75.75 0 0 1 0-1.06l.53-.53a.75.75 0 0 1 1.06 0l1.44 1.44zM5.56 18.44L6.94 17a.75.75 0 0 1 1.06 0l.53.53a.75.75 0 0 1 0 1.06l-1.44 1.44a.75.75 0 0 1-1.06 0zm10.88-10.88L15.06 6.94a.75.75 0 0 1 0-1.06l.53-.53a.75.75 0 0 1 1.06 0l1.44 1.44a.75.75 0 0 1 0 1.06z" />
        </symbol>
        <symbol id="icon-users" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-5.22 0-9.673 3.498-11.41 8.271a.75.75 0 0 0 0 .958C2.327 17.502 6.78 21 12 21s9.673-3.498 11.41-8.271a.75.75 0 0 0 0-.958C21.673 6.498 17.22 3 12 3z" />
        </symbol>
        <symbol id="icon-chart-pie" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5zM12 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.03 21.03a12.75 12.75 0 0 0 3.842-2.718a1.5 1.5 0 0 0-.102-1.921l-.75-.667a1.5 1.5 0 0 0-1.921-.102l-2.718 3.842zM12 3a.75.75 0 0 1 .75.75v5.5a.75.75 0 0 1-1.5 0v-5.5a.75.75 0 0 1 .75-.75z" />
        </symbol>
        <symbol id="icon-clipboard-document-check" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15L15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
        </symbol>
        <symbol id="icon-question-mark-circle" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 5.879a.75.75 0 0 1 1.06 0l.515.515a.75.75 0 0 0 1.06 0l.515-.515a.75.75 0 0 1 1.06 0l1.439 1.44a.75.75 0 0 1 0 1.06l-.515.515a.75.75 0 0 0 0 1.06l.515.515a.75.75 0 0 1 0 1.06l-1.44 1.44a.75.75 0 0 1-1.06 0l-.515-.515a.75.75 0 0 0-1.06 0l-.515.515a.75.75 0 0 1-1.06 0l-1.44-1.44a.75.75 0 0 1 0-1.06l.515-.515a.75.75 0 0 0 0-1.06l-.515-.515a.75.75 0 0 1 0-1.06zM12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z" />
        </symbol>
    </svg>

    <div class="flex flex-col gap-4 p-8 bg-dark-panel rounded-xl shadow-2xl min-w-[380px] max-w-lg w-full">
        
        <div class="text-center mb-2">
            <h1 class="text-2xl font-semibold mb-1 text-white">Control Panel</h1>
            <p class="text-sm text-dark-subtext mb-4">Quick access to essential features</p>
        </div>
        
        <div class="flex flex-col gap-3">
            
            <a href="/ReadingList" class="panel-button group flex items-center gap-3 p-4 bg-blue-600 hover:bg-blue-700 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden">
                <svg class="h-6 w-6 flex-shrink-0 text-white" aria-hidden="true"><use xlink:href="#icon-book-open"/></svg>
                <span class="flex-1 text-left text-base font-medium">Read</span>
                <span class="px-2 py-1 bg-white/20 text-xs font-medium rounded-full">New</span>
            </a>
            
            <button class="panel-button reports-btn group flex items-center gap-3 p-4 bg-btn-bg-default hover:bg-btn-bg-default/80 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden">
                <svg class="h-6 w-6 flex-shrink-0 text-white" aria-hidden="true"><use xlink:href="#icon-chart-bar"/></svg>
                <span class="flex-1 text-left text-base font-medium">Reports</span>
            </button>
            
            <button class="panel-button settings-btn group flex items-center gap-3 p-4 bg-red-600 hover:bg-red-700 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden">
                <svg class="h-6 w-6 flex-shrink-0 text-white" aria-hidden="true"><use xlink:href="#icon-cog"/></svg>
                <span class="flex-1 text-left text-base font-medium">Settings</span>
            </button>
            
            <button class="panel-button users-btn group flex items-center gap-3 p-4 bg-btn-bg-users hover:bg-btn-bg-users/80 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden">
                <svg class="h-6 w-6 flex-shrink-0 text-white" aria-hidden="true"><use xlink:href="#icon-users"/></svg>
                <span class="flex-1 text-left text-base font-medium">Users</span>
            </button>
            
            <button class="panel-button analytics-btn group flex items-center gap-3 p-4 bg-green-600 hover:bg-green-700 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden">
                <svg class="h-6 w-6 flex-shrink-0 text-white" aria-hidden="true"><use xlink:href="#icon-chart-pie"/></svg>
                <span class="flex-1 text-left text-base font-medium">Analytics</span>
            </button>
            
            <button class="panel-button tasks-btn group flex items-center gap-3 p-4 bg-amber-400 hover:bg-amber-500 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden text-dark-bg">
                <svg class="h-6 w-6 flex-shrink-0 text-dark-bg" aria-hidden="true"><use xlink:href="#icon-clipboard-document-check"/></svg>
                <span class="flex-1 text-left text-base font-medium">Tasks</span>
            </button>
            
            <button class="panel-button help-btn group flex items-center gap-3 p-4 bg-purple-600 hover:bg-purple-700 transition-all duration-300 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 relative overflow-hidden">
                <svg class="h-6 w-6 flex-shrink-0 text-white" aria-hidden="true"><use xlink:href="#icon-question-mark-circle"/></svg>
                <span class="flex-1 text-left text-base font-medium">Help & Support</span>
            </button>

        </div>
        
    </div>

    <style>
        /* CSS for the JS-driven ripple effect */
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
    
    <script>
        // JS for the shimmer effect on hover (Tailwind utility class for overflow-hidden is applied to the buttons)
        document.querySelectorAll('.panel-button').forEach(button => {
            // Add shimmer on hover
            button.addEventListener('mouseenter', function() {
                if (!this.querySelector('.shimmer')) {
                    const shimmer = document.createElement('span');
                    shimmer.classList.add('shimmer');
                    // Use a pseudo-class or simple div for the shimmer and rely on a dedicated CSS class for animation
                    shimmer.style.cssText = `
                        content: '';
                        position: absolute;
                        top: 0;
                        left: -100%;
                        width: 100%;
                        height: 100%;
                        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
                        transition: left 0.5s;
                    `;
                    this.appendChild(shimmer);
                    // Start the animation
                    setTimeout(() => {
                        shimmer.style.left = '100%';
                    }, 10);
                    // Remove after animation completes
                    setTimeout(() => {
                        shimmer.remove();
                    }, 500);
                }
            });

            // Add ripple effect on click
            button.addEventListener('click', function(event) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = event.clientX - rect.left - size/2;
                const y = event.clientY - rect.top - size/2;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.5);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    width: ${size}px;
                    height: ${size}px;
                    top: ${y}px;
                    left: ${x}px;
                `;
                
                // Remove existing ripples to avoid stacking issues
                this.querySelectorAll('.ripple-effect').forEach(r => r.remove());
                ripple.classList.add('ripple-effect');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    </script>
</body>
</html>