<!-- resources/views/components/header.blade.php -->
@props(['subtitle' => null, 'actions' => null, 'breadcrumb' => null])

<header class="border-b border-gray-200 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $slot }}</h1>
                @if($subtitle)
                    <p class="mt-2 text-gray-600">{{ $subtitle }}</p>
                @endif
            </div>

            @if($actions)
                <div class="flex flex-wrap gap-3">
                    {{ $actions }}
                </div>
            @endif
        </div>

        @if($breadcrumb)
            <div class="mt-4">
                {{ $breadcrumb }}
            </div>
        @endif
    </div>
</header>
