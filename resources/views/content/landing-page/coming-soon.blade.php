<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon - SpeedyAutoKeys</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bauhaus+93&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/comingsoon.css') }}" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('assets/images/Favicon/Favicon Original.ico') }}" type="image/x-icon">
</head>

<body class="bg-gray-900 text-white">
    <div class="background-overlay"></div>
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="container mx-auto py-2 px-4 flex flex-wrap md:flex-nowrap justify-between items-center">
            <div class="flex items-center space">
                <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="SpeedyAutoKeys Logo" class="h-24 w-auto" />
            </div>
            <a href="{{ route('locksmith.register') }}"
                class="btn-custom flex items-center px-4 py-2 bg-yellow-400 text-black font-semibold rounded-lg shadow-md hover:bg-yellow-500 transition duration-300 ease-in-out text-sm md:text-base mt-4 md:mt-0">
                Locksmiths Click Here
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="ml-2">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </header>


        <!-- Main Content -->
        <main class="container mx-auto px-4 py-12 flex-grow">
            @if (session('success'))
            <div class="p-3 mb-3 text-green-600 bg-green-100 border border-green-400 rounded">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="p-3 mb-3 text-red-600 bg-red-100 border border-red-400 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="flex flex-col items-center text-center">
                <!-- Coming Soon Section -->
                <div class="flex flex-col items-center text-center">
                    <h2 class="text-4xl font-bold text-yellow-400 top-20 bauhaus-title">COMING SOON</h2>

                    <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}"
                        alt="SpeedyAutoKeys Logo"
                        class="h-38 w-80 " />
                    <p class="text-xl text-yellow-300 mb-6">
                        Discount Auto Keys DELIVERED!
                    </p>
                </div>

                <!-- Key Details Card -->
                <div class="bg-red-600 p-8 rounded-lg mb-8 max-w-2xl w-full shadow-lg">
                    <h3 class="text-2xl font-bold mb-4 text-center">
                        Vehicle Keys at a Cost Far Below the Dealer
                    </h3>
                    <ul class="text-lg space-y-3">
                        <li class="flex items-center">
                            <div class="mr-3 flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-truck text-yellow-300">
                                    <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                                    <path d="M15 18H9" />
                                    <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                                    <circle cx="17" cy="18" r="2" />
                                    <circle cx="7" cy="18" r="2" />
                                </svg>
                            </div>
                            <span class="font-bold text-center w-full">CONVENIENT MOBILE SERVICE</span>
                        </li>
                        <li class="flex items-center">
                            <div class="mr-3 flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dollar-sign text-yellow-300">
                                    <line x1="12" x2="12" y1="2" y2="22" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                            <span class="font-bold text-center w-full">SAVE UP TO 70% COMPARED TO DEALER PRICES!</span>
                        </li>
                        <li class="flex items-center">
                            <div class="mr-3 flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock text-yellow-300">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <span class="font-bold text-center w-full">AT YOUR CONVENIENCE - NO WAITING AT THE DEALER</span>
                        </li>
                        <li class="flex items-center">
                            <div class="mr-3 flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-smartphone text-yellow-300">
                                    <rect width="14" height="20" x="5" y="2" rx="2" ry="2" />
                                    <path d="M12 18h.01" />
                                </svg>
                            </div>
                            <span class="font-bold text-center w-full">SIMPLE MOBILE APP - ORDER IN MINUTES</span>
                        </li>
                    </ul>
                </div>

                <!-- App Store Buttons -->
                <div class="mt-8 flex flex-col items-center">
                    <p class="text-xl font-semibold mb-4">Download Soon On:</p>
                    <div class="flex gap-4">
                        <div class="app-store-button">
                            <svg fill="#ffffff" width="20px" height="20px" viewBox="-52.01 0 560.035 560.035" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M380.844 297.529c.787 84.752 74.349 112.955 75.164 113.314-.622 1.988-11.754 40.191-38.756 79.652-23.343 34.117-47.568 68.107-85.731 68.811-37.499.691-49.557-22.236-92.429-22.236-42.859 0-56.256 21.533-91.753 22.928-36.837 1.395-64.889-36.891-88.424-70.883-48.093-69.53-84.846-196.475-35.496-282.165 24.516-42.554 68.328-69.501 115.882-70.192 36.173-.69 70.315 24.336 92.429 24.336 22.1 0 63.59-30.096 107.208-25.676 18.26.76 69.517 7.376 102.429 55.552-2.652 1.644-61.159 35.704-60.523 106.559M310.369 89.418C329.926 65.745 343.089 32.79 339.498 0 311.308 1.133 277.22 18.785 257 42.445c-18.121 20.952-33.991 54.487-29.709 86.628 31.421 2.431 63.52-15.967 83.078-39.655"></path>
                                </g>
                            </svg>
                            <span class="ml-2">App Store</span>
                        </div>
                        <div class="app-store-button">
                            <svg height="20px" width="20px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511.999 511.999" xml:space="preserve" fill="#000000">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <g>
                                        <path style="fill:#32BBFF;" d="M382.369,175.623C322.891,142.356,227.427,88.937,79.355,6.028 C69.372-0.565,57.886-1.429,47.962,1.93l254.05,254.05L382.369,175.623z"></path>
                                        <path style="fill:#32BBFF;" d="M47.962,1.93c-1.86,0.63-3.67,1.39-5.401,2.308C31.602,10.166,23.549,21.573,23.549,36v439.96 c0,14.427,8.052,25.834,19.012,31.761c1.728,0.917,3.537,1.68,5.395,2.314L302.012,255.98L47.962,1.93z"></path>
                                        <path style="fill:#32BBFF;" d="M302.012,255.98L47.956,510.035c9.927,3.384,21.413,2.586,31.399-4.103 c143.598-80.41,237.986-133.196,298.152-166.746c1.675-0.941,3.316-1.861,4.938-2.772L302.012,255.98z"></path>
                                    </g>
                                    <path style="fill:#2C9FD9;" d="M23.549,255.98v219.98c0,14.427,8.052,25.834,19.012,31.761c1.728,0.917,3.537,1.68,5.395,2.314 L302.012,255.98H23.549z"></path>
                                    <path style="fill:#29CC5E;" d="M79.355,6.028C67.5-1.8,53.52-1.577,42.561,4.239l255.595,255.596l84.212-84.212 C322.891,142.356,227.427,88.937,79.355,6.028z"></path>
                                    <path style="fill:#D93F21;" d="M298.158,252.126L42.561,507.721c10.96,5.815,24.939,6.151,36.794-1.789 c143.598-80.41,237.986-133.196,298.152-166.746c1.675-0.941,3.316-1.861,4.938-2.772L298.158,252.126z"></path>
                                    <path style="fill:#FFD500;" d="M488.45,255.98c0-12.19-6.151-24.492-18.342-31.314c0,0-22.799-12.721-92.682-51.809l-83.123,83.123 l83.204,83.205c69.116-38.807,92.6-51.892,92.6-51.892C482.299,280.472,488.45,268.17,488.45,255.98z"></path>
                                    <path style="fill:#FFAA00;" d="M470.108,287.294c12.191-6.822,18.342-19.124,18.342-31.314H294.303l83.204,83.205 C446.624,300.379,470.108,287.294,470.108,287.294z"></path>
                                </g>
                            </svg>
                            <span class="ml-2">Google Play</span>
                        </div>
                    </div>
                </div>

                <!-- Email Signup -->
                <div class="mt-8 max-w-md w-full">
                    <h3 class="text-xl font-bold mb-3">Get Notified When We Launch</h3>
                    <form action="{{ route('save-email') }}" method="POST" class="flex flex-col">
                        @csrf
                        <div class="flex">
                            <input type="email" name="email" id="email" placeholder="Your email address"
                                class="email-signup-input border p-2 rounded w-full">
                            <button id="subscribeButton" class="email-signup-button bg-yellow-400 text-black px-4 py-2 rounded">
                                Notify Me
                            </button>
                        </div>
                    </form>
                </div>


                <!-- Pricing Card -->
                <div class="flex justify-center mt-16">
                    <div class="relative w-full max-w-md">
                        <!-- Rotated Red Box -->
                        <div class="rotated-red-box">
                            <!-- Decorative Key -->
                            <div class="rotated-black-box">
                                <div class="decorative-key">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-key text-yellow-400 h-12 w-12 transform rotate-45">
                                        <circle cx="7.5" cy="15.5" r="5.5"></circle>
                                        <path d="m21 2-9.6 9.6"></path>
                                        <path d="m15.5 7.5 3 3L22 7l-3-3"></path>
                                    </svg>
                                </div>

                                <!-- Content Box -->
                                <div class="content-box">
                                    <div class="text-4xl font-bold text-yellow-300 bauhaus-title mb-2">
                                        SPEEDY AUTO KEYS
                                    </div>
                                    <div class="text-yellow-300 mb-4">Discount Auto Keys DELIVERED!</div>

                                    <div class="bg-pink-200 rounded-lg p-3 mb-4">
                                        <div class="text-black text-center font-bold">MAKE</div>
                                    </div>
                                    <div class="bg-pink-200 rounded-lg p-3 mb-4">
                                        <div class="text-black text-center font-bold">MODEL</div>
                                    </div>
                                    <div class="bg-pink-200 rounded-lg p-3 mb-4">
                                        <div class="text-black text-center font-bold">YEAR</div>
                                    </div>

                                    <div class="text-yellow-300 mb-2">Your Price with FREE DELIVERY</div>
                                    <div class="text-yellow-200 text-5xl font-bold">$109</div>
                                    <div class="text-sm text-white-400">SAMPLE PRICE</div>
                                    <div class="mt-4 text-sm text-white-400">Save up to 70% vs. dealer prices</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Page Counter -->
        <div class="container mx-auto px-4 text-center mt-8 mb-4">
            <div class="inline-block bg-gray-800 px-6 py-3 rounded-lg">
                <div class="text-yellow-400 font-bold text-lg">Page Visits</div>
                <div class="text-white text-3xl font-bold">{{ $pageVisits }}</div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 py-8">
            <div class="container mx-auto px-4 text-center">
                <p class="text-white-400">© 2025 Speedy Auto Keys. All rights reserved.</p>
                <p class="text-white-500 mt-2">
                    The simple, easy way to get a second key or remote for your car delivered at discount prices.
                </p>
            </div>
        </footer>
    </div>
    <!-- Add this code to your Coming Soon page HTML, just before the closing </body> tag -->

    <!-- Modal/Popup Markup -->
    <div id="locksmithModal" class="fixed inset-0 opacity-0 pointer-events-none z-50 overflow-auto bg-black bg-opacity-50 flex items-center justify-center transition-opacity duration-300 ease-in-out">
        <div class="bg-white text-black p-4 md:p-8 max-w-2xl mx-4 rounded-lg shadow-xl transform scale-95 opacity-0 transition-all duration-300 ease-in-out flex flex-col items-center w-full md:w-auto">
            <div class="w-full relative">
                <h2 class="text-2xl md:text-3xl font-bold text-red-600 text-center mt-8 md:mt-12">WELCOME AUTOMOTIVE LOCKSMITHS!</h2>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700 transition-colors duration-200 absolute top-4 md:top-6 right-4 md:right-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <div class="space-y-4 text-center mt-4 md:mt-6">
                <p class="text-base md:text-lg">Within weeks the Speedy Auto Keys APP will be launching. This APP will direct new customers to the closest registered locksmith.</p>

                <p class="text-base md:text-lg">As a registered Speedy Auto Keys locksmith, any Speedy customer in your area is directed to you, <span class="font-bold">AT YOUR PRICING AND AT NO COST TO YOU!.</p>

                <p class="text-base md:text-lg">How can we do this? We make our money off of the product only; the key, fob, etc. Once purchased by the customer, the product is mailed directly TO YOU.</p>

                <p class="text-base md:text-lg">The APP allows the customer to schedule the appointment with you choosing from YOUR AVAILABILITY. Once they do, you are notified.</p>

                <p class="text-base md:text-lg font-bold">We do the advertising, you get the jobs!</p>

                <p class="text-base md:text-lg text-red-600 font-bold">Don't wait! First come, first serve.</p>
            </div>

            <div class="mt-6 md:mt-8 flex justify-center w-full">
                <a href="{{ route('locksmith.register') }}" id="continueBtn" class="btn-custom inline-block px-4 py-2 md:px-6 md:py-3 bg-yellow-400 text-black font-bold rounded-lg shadow-md hover:bg-yellow-500 transition duration-300 ease-in-out text-center text-sm md:text-base">
                    CONTINUE TO REGISTER
                </a>
            </div>
        </div>
    </div>

    <!-- Add this script to handle the modal with animations -->
    <script>
        // document.addEventListener('DOMContentLoaded', function() {
        //     // Get elements
        //     const locksmithBtn = document.querySelector('.btn-custom');
        //     const modal = document.getElementById('locksmithModal');
        //     const modalContent = modal.querySelector('.bg-white');
        //     const closeBtn = document.getElementById('closeModal');
        //     const continueBtn = document.getElementById('continueBtn');

        //     // Function to open modal with animation
        //     function openModal() {
        //         // First make the modal visible but still transparent
        //         modal.classList.remove('pointer-events-none');

        //         // Trigger a reflow (force the browser to process the DOM changes)
        //         void modal.offsetWidth;

        //         // Fade in background
        //         modal.classList.add('opacity-100');

        //         // After a short delay, animate in the content
        //         setTimeout(() => {
        //             modalContent.classList.remove('scale-95', 'opacity-0');
        //             modalContent.classList.add('scale-100', 'opacity-100');
        //         }, 150);
        //     }

        //     // Function to close modal with animation
        //     function closeModal() {
        //         // First animate out the content
        //         modalContent.classList.remove('scale-100', 'opacity-100');
        //         modalContent.classList.add('scale-95', 'opacity-0');

        //         // After content animation, fade out the background
        //         setTimeout(() => {
        //             modal.classList.remove('opacity-100');
        //             modal.classList.add('opacity-0');

        //             // After all animations complete, hide the modal completely
        //             setTimeout(() => {
        //                 modal.classList.add('pointer-events-none');
        //             }, 300);
        //         }, 150);
        //     }

        //     // Show modal when locksmith button is clicked
        //     locksmithBtn.addEventListener('click', function(e) {
        //         e.preventDefault(); // Prevent default navigation
        //         openModal();
        //     });

        //     // Close modal when close button is clicked
        //     closeBtn.addEventListener('click', function() {
        //         closeModal();
        //     });

        //     // Close modal when clicking outside the modal content
        //     modal.addEventListener('click', function(e) {
        //         if (e.target === modal) {
        //             closeModal();
        //         }
        //     });

        //     // Allow ESC key to close the modal
        //     document.addEventListener('keydown', function(e) {
        //         if (e.key === 'Escape' && modal.classList.contains('opacity-100')) {
        //             closeModal();
        //         }
        //     });
        // });
    </script>
</body>

</html>