<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel 10 Tasks List App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    {{-- blade-formatter-disable --}}
    <style type="text/tailwindcss">
        .btn {
            @apply rounded-md px-2 py-1 text-center font-medium shadow-md ring-1 ring-slate-700/10 hover:bg-slate-50 text-slate-700 cursor-pointer;
        }

        .link {
            @apply font-medium text-gray-700 underline decoration-pink-500;
        }

        label {
            @apply block uppercase text-slate-700 mb-2;
        }

        input,
        textarea {
            @apply shadow-sm appearance-none border w-full py-2 px-3 text-slate-700 leading-tight focus:outline-none rounded-md;
        }

        .error {
            @apply text-red-500 text-sm;
        }
    </style>
    {{-- blade-formatter-enabled --}}

    @yield('styles')
</head>

<body class="container mx-auto mt-10 mb-10 max-w-lg">
    <h1 class="text-2xl mb-4">@yield('title')</h1>
    <div x-data="{ flash: true }">
        @if (session()->has('success'))
            <div x-show="flash"
                class="relative mb-10 rounded-lg border border-green-400 bg-green-50 px-4 py-3 text-lg text-green-700"
                role="alert">
                <button @click="flash = false" type="button"
                    class="absolute right-2 flex items-center justify-center top-1 text-xl pb-1 cursor-pointer hover:border hover:border-green-200 rounded-full h-8 w-8 text-center self-center">
                    ×
                </button>
                <strong class="font-bold">Success!</strong>
                <div>
                    {{ session('success') }}!
                </div>
            </div>
        @endif
        @yield('content')
    </div>
</body>

</html>
