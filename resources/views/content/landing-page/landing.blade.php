<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon - SpeedyAutoKeys</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bauhaus+93&display=swap" rel="stylesheet">
    <link href="" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('assets/images/Favicon/Favicon Original.ico') }}" type="image/x-icon">
</head>

<body class="text-dark">

        <!-- Header -->
       <header class="container mx-auto py-2 px-4 flex flex-wrap md:flex-nowrap justify-center md:justify-between  items-center">
    <div class="flex items-center order-1 md:order-1">
        <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="SpeedyAutoKeys Logo" class="w-auto"
            style="max-height: 150px" />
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


        <!-- Main Content -->
        <main class="container mx-auto px-4 pb-12 flex-grow">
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
                    <!-- Image Section -->
                    <div class="flex flex-wrap justify-center items-end mt-6 gap-4">
                        <img src="{{ asset('assets/landing-page/screen1.jpeg') }}" class="w-32 sm:w-40 md:w-44 lg:w-48 object-contain" />
                        <img src="{{ asset('assets/landing-page/screen2.jpeg') }}" class="w-32 sm:w-40 md:w-44 lg:w-48 object-contain" style="max-height:380px;" />
                        <img src="{{ asset('assets/landing-page/screen3.jpeg') }}" class="w-32 sm:w-40 md:w-44 lg:w-48 object-contain" style="max-height:320px;" />
                        <img src="{{ asset('assets/landing-page/screen4.jpeg') }}" class="w-32 sm:w-40 md:w-44 lg:w-48 object-contain" style="max-height:400px;" />
                        <img src="{{ asset('assets/landing-page/screen5.jpeg') }}" class="w-32 sm:w-40 md:w-44 lg:w-48 object-contain" style="max-height:370px;" />
                        <img src="{{ asset('assets/landing-page/screen6.jpeg') }}" class="w-32 sm:w-40 md:w-44 lg:w-48 object-contain" style="max-height:400px;" />
                    </div>
                </div>

                <!-- App Store Buttons -->
                <div class="mt-20 pt-5 flex flex-col md:flex-row items-center justify-center gap-4 text-center">
                    <p class="text-xl font-bold mb-0 md:mb-0">Download Today for FREE</p>
                    <div class="flex gap-4">
                       <a href="https://play.google.com/store/apps/details?id=com.speedyautokeysapp&hl=en" target="_blank">
 <img src="{{ asset('assets/landing-page/google_play2.png') }}" alt=""
                            class="w-32 sm:w-36 md:w-35 object-contain">
                       </a>
                       
                             <a href="https://apps.apple.com/app/speedyautokeysapp/id6749865491" target="_blank">
                                <img src="{{ asset('assets/landing-page/app_store.png') }}" alt=""
                            class="w-32 sm:w-36 md:w-40 object-contain">
                        </a>
                        
                    </div>
                </div>

                <!-- Final Message -->
                <div class="text-5xl font-bold mt-10">Vehicle keys made easy!</div>
            </div>
        </main>




   




</body>

</html>
