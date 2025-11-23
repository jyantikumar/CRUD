<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
        @vite('resources/css/app.css')
        
        @endif
        </head>
    <div>
        <a href="#" class="h-10 w-10 bg-blue-200"> Read</a>
    </div>
  <div class="min-h-screen pt-20 flex justify-center bg-gray-100">
    <div class="max-w-md w-full p-4 bg-white rounded-lg shadow-lg">
        <form>
            <div class="mb-4">
                <span class="block mb-1 text-sm font-bold text-gray-700">Name</span>
                <input type="text" name="user_name" value="" placeholder="Enter Name" class="w-[50%] px-4 py-2 border border-gray-300 rounded-md text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <span class="block mb-1 text-sm font-bold text-gray-700">Age</span>
                <input type="number" name="user_age" value="" placeholder="Enter Age" class="w-[50%] px-4 py-2 border border-gray-300 rounded-md text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <span class="block mb-1 text-sm font-bold text-gray-700">Address</span>
                <input type="text" name="user_address" value="" placeholder="Enter Address" class="w-[50%] px-4 py-2 border border-gray-300 rounded-md text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" name="submit" class="block w-[50%] mx-auto mt-6 px-4 py-2 bg-blue-600 text-white font-bold rounded-md cursor-pointer text-base hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                Submit Data
            </button>
        </form>
    </div>
</div>

    </body>
</html>
