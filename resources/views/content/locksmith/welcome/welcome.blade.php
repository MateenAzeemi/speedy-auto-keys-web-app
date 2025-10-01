<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Locksmith Welcome - SpeedyAutoKeys</title>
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
      <!-- <a href="{{ route('locksmith.login') }}"
                class="btn-custom flex items-center px-4 py-2 bg-yellow-400 text-black font-semibold rounded-lg shadow-md hover:bg-yellow-500 transition duration-300 ease-in-out text-sm md:text-base mt-4 md:mt-0">
                Locksmiths Click Here
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="ml-2">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a> -->
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12 flex-grow">
      <div class="flex flex-col items-center text-center">
        <h1 class="text-4xl font-bold text-yellow-400 mb-6 bauhaus-title">WELCOME AUTOMOTIVE LOCKSMITHS!</h1>
        <div class="bg-red-600 p-8 rounded-lg max-w-3xl w-full shadow-lg">
          <div class="space-y-4 text-center">
            <p class="text-lg">Within weeks, the Speedy Auto Keys Application, a national APP, will be launching. This APP will direct new customers to the closest registered locksmith.</p>

            <p class="text-lg">As a registered Speedy Auto Keys locksmith, any Speedy customer in your area is directed to you. You set your own pricing for travel and labor in your profile and collect it as usual.</p>

            <p class="text-lg">The customer begins by purchasing the key product they need for their vehicle in the APP. The APP then calculates the total cost of the job, including the key product, plus the travel/labor charges of the nearest registered locksmith—which, if that’s you—then allows the customer to schedule the appointment based on your availability.</p>

            <p class="text-lg">Once this happens, the job order is immediately emailed to you AND you are notified by phone. The **cut** key product is mailed directly to you, with the shipping speed determined by the customer.</p>

            <p class="text-lg">You collect for the labor upon completion as usual. No VINs to run or keys to cut. Is there a pin code needed to program? We supply that too!</p>

            <p class="text-lg">We do the advertising—you get the jobs!</p>

            <p class="text-lg text-yellow-300 font-bold">Don't wait! Be at the top of the list in your area. Get your local area covered now. Click CONTINUE for more information and to proceed with the Registration Process.</p>
          </div>


          <div class="mt-6 flex justify-center">
            <a href="{{ route('locksmith.profile.create') . '?email=' . urlencode(session('email')) }}"
              class="btn-custom inline-flex items-center px-6 py-3 bg-yellow-400 text-black font-semibold rounded-lg shadow-md hover:bg-yellow-500 transition duration-300 ease-in-out">
              CONTINUE
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="ml-2">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>
          </div>

        </div>
      </div>
    </main>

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
</body>

</html>