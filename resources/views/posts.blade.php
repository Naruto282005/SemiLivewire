<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel Livewire Posts</title>
        
        {{-- Tailwind CSS --}}
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        
        {{-- Livewire Styles --}}
        @livewireStyles
    </head>
    <body class="bg-gray-100 p-8">
        
        <div class="container mx-auto">
            <h1 class="text-3xl font-bold mb-6 text-center">My Livewire Posts Application</h1>
            
            {{-- This loads your main component --}}
            <livewire:posts-index />
        </div>

        {{-- Livewire Scripts --}}
        @liveW_ireScripts
    </body>
</html>