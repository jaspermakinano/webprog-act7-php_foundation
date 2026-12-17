<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bean There Cafe</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Festive&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-title: "Festive", Georgia, serif;
            --font-display: "Playfair Display", Georgia, serif;
            --color-pine: #0f3d2e;
            --color-berry: #9f1d2c;
            --color-gold: #e6c675;
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-stone-100 text-stone-900">
    <header class="border-b-4 border-gold bg-radial-[at_top] from-emerald-800 to-pine text-center text-white">
        <div class="h-2 bg-[repeating-linear-gradient(45deg,var(--color-berry)_0_14px,white_14px_20px)]"></div>
        <div class="mx-auto max-w-5xl px-4 py-12">
            <p class="text-gold">⭐✦ ❄ ✦⭐</p>
            <h1 class="mt-3 font-title text-4xl font-bold sm:text-5xl">Bean There Cafe</h1>
            <div class="mx-auto my-4 h-px w-24 bg-gold"></div>
            <p class="font-title text-xl text-gold">Maligayang Pasko 🌒</p>
            <p class="mt-1 font-display text-emerald-50">Warm drinks and sweet treats for the holidays</p>
        </div>
    </header>
    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8">