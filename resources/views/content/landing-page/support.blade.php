<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon - SpeedyAutoKeys</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bauhaus+93&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('assets/images/Favicon/Favicon Original.ico') }}" type="image/x-icon">
</head>

<body class="text-dark flex flex-col min-h-screen">

    <!-- Header -->
    <header class="container mx-auto py-2 px-4 flex flex-wrap md:flex-nowrap justify-center md:justify-between items-center">
        <div class="flex items-center order-1 md:order-1">
            <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="SpeedyAutoKeys Logo"
                class="w-auto" style="max-height: 150px" />
        </div>
        <div class="order-3 md:order-2 mt-4 md:mt-0">
            <h2 class="text-3xl font-bold text-black bauhaus-title text-center md:text-left">
                SEARCH, SAVE, SCHEDULE, DONE!
            </h2>
        </div>
        <div class="flex order-2 md:order-3">
            <a href="{{ route('locksmith.register') }}"
                class="btn-custom items-center text-center px-4 py-2 bg-yellow-400 text-black font-bold rounded-lg shadow-md hover:bg-yellow-500 transition duration-300 ease-in-out text-sm md:text-base mt-4 md:mt-0">
                LOCKSMITHS REGISTER <br> YOUR BUSINESS TODAY!<br> <span class="text-white">CLICK HERE</span>
            </a>
        </div>
    </header>

    <!-- Main Support Section -->
    <main class="container mx-auto px-4 pb-12 flex-grow flex justify-center items-center">
        <div class="bg-white shadow-lg rounded-2xl p-8 max-w-2xl w-full text-center">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Support</h1>
            <p class="text-gray-600 mb-6">
                Welcome to the <span class="font-semibold">Speedy Auto Keys</span>.  
                We're here to help you get the most out of our services.  
                If you need assistance, please reach out — we're just a message away.
            </p>

            <h2 class="text-xl font-semibold text-gray-700 mb-2">Contact Us</h2>
            <p class="text-gray-600 mb-1">
                For support inquiries, feedback, or technical issues, contact us at:
            </p>
            <p class="text-blue-600 font-medium mb-4">
                <a href="mailto:customerservice@speedyautokeys.com">customerservice@speedyautokeys.com</a>
            </p>

            <div class="space-y-1 text-gray-600">
                <p><span class="font-semibold">Response Time:</span> Within 24–48 business hours</p>
                <p><span class="font-semibold">Business Hours:</span> Monday to Friday, 9:00 AM – 5:00 PM EST</p>
            </div>
        </div>
    </main>

</body>
</html>
