@php
    $allPassed = collect($requirements)->every(fn (array $requirement) => $requirement['passed']);
@endphp

<section class="mb-6 rounded-2xl border {{ $allPassed ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }} p-5">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Server requirements</h2>
            <p class="mt-1 text-sm text-gray-600">
                {{ $allPassed ? 'Everything looks ready. You can continue with installation.' : 'Fix the highlighted items before starting installation.' }}
            </p>
        </div>

        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $allPassed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
            {{ $allPassed ? 'Ready' : 'Needs attention' }}
        </span>
    </div>

    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach ($requirements as $requirement)
            <div class="rounded-xl border border-white/80 bg-white px-4 py-3 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 h-2.5 w-2.5 rounded-full {{ $requirement['passed'] ? 'bg-emerald-500' : 'bg-red-500' }}"></div>
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-gray-900">{{ $requirement['label'] }}</div>
                        <div class="mt-1 text-xs leading-5 text-gray-500">{{ $requirement['details'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
