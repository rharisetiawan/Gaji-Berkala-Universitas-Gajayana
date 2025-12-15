@php
    $hasLogo = false;
@endphp

<div class="fi-simple-page">
    <section class="fi-simple-main-ctn grid min-h-screen auto-cols-fr gap-y-8 bg-gray-50 dark:bg-gray-950">
        <div class="fi-simple-main flex flex-col items-center justify-center p-4 md:p-8">
            <!-- Custom Login Card with Background -->
            <div class="relative w-full max-w-md overflow-hidden rounded-2xl shadow-2xl">
                <!-- Background overlay -->
                <div class="absolute inset-0 z-0">
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-primary-600/20 to-primary-900/30 dark:from-primary-900/40 dark:to-gray-900/60">
                    </div>
                    <div class="absolute inset-0 opacity-10 dark:opacity-5"
                        style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA3roZLwAv59DDhNqL8r72tQhqqPQaXeCJwNgbBjckF5rn3VkeG2HRi2ieox7qzBTrKnzmxUHRA6YziZJxXBtM2IgdNGb2fIEeu142A7wL81xMFOeYElSLx0n8lfzkYylXU5MBtl6fDBZnZv4xbHWep72wnlvQmL1OSkOvIUonlT7IiLf5UTwLjDgF446acAnhq8FYlTVYtvjcWKgSmNtlMXNtRR1LvCyiFuV3Mvqrofo9aRrilD40n1pMvWY2eAQRNkvab-dghV3Nq"); background-size: cover; background-position: center;'>
                    </div>
                </div>

                <div class="relative z-10 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm">
                    <!-- Logo & Header -->
                    <div class="flex flex-col items-center border-b border-gray-200 dark:border-gray-800 px-8 py-8">
                        <div
                            class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white p-2 shadow-md ring-4 ring-primary-50 dark:ring-primary-950">
                            <div class="h-full w-full rounded-full bg-contain bg-center bg-no-repeat"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD3smVQ17PCo__41VOzBZVWjZvw3qJl7RbkzIrOczNwpo7qzXFDI5FDiAxRu8TN2mzbjNSfsNCsiUoGNzxD6xSr-5uRLG37o1zvTNn4PCvRcowRidmIa061FJZR6ivnOf67pXaEOCemNJJCtnWRJhkesX6WDrlPXkGM4ewFOUnLytJ-bOQ6sJasFbMOscGIdtoRz9MGbW5ldZeS2O4CevCuOrBr-EMTff_DJnDp02R3HMmICticIo92Drrtrg1gOnqMLQBv4FDgjUvy");'>
                            </div>
                        </div>

                        <div class="text-center">
                            <h1 class="text-xl font-bold text-gray-900 dark:text-white">
                                Sistem Informasi<br>Kenaikan Gaji Berkala
                            </h1>
                            <p class="mt-1 text-sm font-medium text-primary-600 dark:text-primary-400">
                                Universitas Gajayana Malang
                            </p>
                        </div>
                    </div>

                    <!-- Welcome Text -->
                    <div class="border-b border-gray-100 px-8 py-4 dark:border-gray-800">
                        <h2 class="text-center text-lg font-semibold text-gray-900 dark:text-white">
                            Selamat Datang
                        </h2>
                        <p class="mt-1 text-center text-sm text-gray-600 dark:text-gray-400">
                            Silakan masuk untuk melanjutkan
                        </p>
                    </div>

                    <!-- Login Form -->
                    <div class="px-8 py-8">
                        <form wire:submit="authenticate" class="space-y-6">
                            {{ $this->form }}

                            <x-filament::button
                                type="submit"
                                class="w-full"
                            >
                                Masuk
                            </x-filament::button>
                        </form>
                    </div>

                    <!-- Footer -->
                    <div class="border-t border-gray-100 bg-gray-50 px-8 py-4 dark:border-gray-800 dark:bg-gray-900/50">
                        <p class="text-center text-xs text-gray-500 dark:text-gray-400">
                            © {{ date('Y') }} Universitas Gajayana Malang
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>