<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>{{ $title ?? 'My Posts App' }}</title>

        {{-- Tailwind CSS --}}
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        
        {{-- Livewire Styles --}}
        @livewireStyles
    </head>
    <body class="bg-gray-100 p-8">

        <div class="container mx-auto">
            {{-- This $slot is where your PostsIndex component will be injected --}}
            {{ $slot }}
        </div>

        {{-- Livewire Scripts --}}
        @livewireScripts
    </body>
</html>