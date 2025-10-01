<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Delete Account – SpeedyAutoKeys</title>

    <!-- TailwindCSS (v2 CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />

    <!-- Google Fonts (Fallbacks provided in utility classes) -->
    <link href="https://fonts.googleapis.com/css2?family=Bauhaus+93&display=swap" rel="stylesheet" />

    <!-- Project Custom Styles -->
    <link href="{{ asset('assets/css/comingsoon.css') }}" rel="stylesheet" />

    <link rel="shortcut icon" href="{{ asset('assets/images/Favicon/Favicon Original.ico') }}" type="image/x-icon" />

    <!-- Recommended: force smooth scaling of instructional images -->
    <style>
        /* Optional: better image rendering */
        .step-image {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }
        /* Dark overlay background helper (if you keep the background-overlay div) */
        .background-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            background: rgba(0,0,0,0.35);
        }
    </style>
</head>

<body class="bg-gray-900 text-white font-sans antialiased min-h-screen flex flex-col">
    <div class="background-overlay"></div>

    <!-- ========================================================= -->
    <!-- Header (Logo Centered)                                   -->
    <!-- ========================================================= -->
    <header class="w-full py-4 px-4">
        <div class="container mx-auto flex justify-center items-center">
            <a href="{{ url('/') }}" class="inline-flex items-center" aria-label="SpeedyAutoKeys Home">
                <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="SpeedyAutoKeys Logo" class="h-24 w-auto" />
            </a>
        </div>
    </header>

    <!-- ========================================================= -->
    <!-- Main Content                                              -->
    <!-- ========================================================= -->
    <main class="flex-grow w-full px-4 py-12">
        <div class="max-w-3xl mx-auto text-center space-y-10">
            <!-- Intro Copy -->
            <div class="space-y-4">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Delete Your Account</h1>
                <p class="text-base sm:text-lg text-gray-300 max-w-2xl mx-auto">Follow the steps below to permanently delete your SpeedyAutoKeys account. If you change your mind, you can always re‑register later.</p>
            </div>

            <!-- Instructional Steps -->
            <ol class="space-y-12 sm:space-y-16 text-left list-none counter-reset-step">
                <!-- Step 1 -->
                <li class="group">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:space-x-6">
                        <div class="flex-shrink-0 mb-4 sm:mb-0">
                            <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-red-600 text-white text-lg font-bold counter-increment-step">1</span>
                        </div>
                        <div class="flex-1 space-y-4">
                            <p class="text-lg font-semibold">Open your <span class="text-red-400">Profile</span> page.</p>
                            <figure class="w-full overflow-hidden rounded-lg border border-gray-700 bg-black p-2">
                                <img src="{{ asset('assets/images/1000054557.jpeg') }}" alt="Profile button highlighted in the app" class="mx-auto max-h-64 object-contain step-image" />
                            </figure>
                            <p class="text-sm text-gray-400">Tap the profile icon or menu to access your account settings.</p>
                        </div>
                    </div>
                </li>

                <!-- Step 2 -->
                <li class="group">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:space-x-6">
                        <div class="flex-shrink-0 mb-4 sm:mb-0">
                            <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-red-600 text-white text-lg font-bold">2</span>
                        </div>
                        <div class="flex-1 space-y-4">
                            <p class="text-lg font-semibold">Select the <span class="text-red-400">Delete Account</span> tab.</p>
                            <figure class="w-full overflow-hidden rounded-lg border border-gray-700 bg-black p-2">
                                <img src="{{ asset('assets/images/1000054559.jpeg') }}" alt="Delete Account tab in settings" class="mx-auto max-h-64 object-contain step-image" />
                            </figure>
                            <p class="text-sm text-gray-400">Scroll if needed. The option is under <em>Privacy &amp; Policy</em> </p>
                        </div>
                    </div>
                </li>

                <!-- Step 3 -->
                <li class="group">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:space-x-6">
                        <div class="flex-shrink-0 mb-4 sm:mb-0">
                            <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-red-600 text-white text-lg font-bold">3</span>
                        </div>
                        <div class="flex-1 space-y-4">
                            <p class="text-lg font-semibold">Confirm deletion. Type <code class="px-1 py-0.5 bg-gray-800 rounded text-red-300">Delete</code> to continue.</p>
                            <figure class="w-full overflow-hidden rounded-lg border border-gray-700 bg-black p-2">
                                <img src="{{ asset('assets/images/1000054560.jpeg') }}" alt="Confirmation screen for permanent account deletion" class="mx-auto max-h-64 object-contain step-image" />
                            </figure>
                            <p class="text-sm text-gray-400">Then click <span class="font-semibold text-red-400">Permanently Delete Account</span>. This action cannot be undone.</p>
                        </div>
                    </div>
                </li>
            </ol>

            <!-- Re‑register Note -->
            <div class="pt-4">
                <p class="text-base sm:text-lg text-yellow-300 font-medium">If you wish to continue using the app after deletion, you'll need to re‑register a new account.</p>
            </div>

            <!-- CTA Buttons -->
           

            <!-- Extra supporting paragraph under buttons ("add more in button p") -->
          
        </div>
    </main>

    <!-- ========================================================= -->
    <!-- Footer                                                    -->
    <!-- ========================================================= -->
    <footer class="w-full bg-gray-900 py-8 mt-12 border-t border-gray-800">
        <div class="container mx-auto px-4 text-center space-y-3">
            <p class="text-gray-400">© 2025 SpeedyAutoKeys. All rights reserved.</p>
            <p class="text-gray-500 max-w-xl mx-auto text-sm">The simple, easy way to get a second key or remote for your car delivered at discount prices.</p>
        </div>
    </footer>

   
</body>
</html>
