<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{config('app.name')}}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
    <style>
        /* Small extras to more closely match Gmail feel */
        :root{
        --gmail-blue:#1a73e8;
        --gmail-gray:#f1f3f4;
        }
        html,body,#app{height:100%;}
        .no-scrollbar::-webkit-scrollbar{display:none}
        .no-scrollbar{ -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">
    <div id="app" class="h-screen flex flex-col">
        @include('local-emails::components.header')
        <div class="flex flex-1 overflow-hidden">
            @include('local-emails::components.sidebar')
            <main class="flex-1 overflow-auto p-4">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>