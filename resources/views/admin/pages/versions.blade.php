@extends('layouts.admin')

@section('title', 'Page Versions')

@section('content')
<div class="rounded bg-white p-6 shadow-sm">
    <div class="mb-4 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Version History: {{ $page->title }}</h1>
            <p class="mt-1 text-sm text-gray-500">Review previous saves and restore any version you want.</p>
        </div>
        <a href="{{ route('admin.pages.edit', $page) }}" class="text-blue-600 hover:text-blue-700">
            &larr; Back to Editor
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-3 py-2">Version</th>
                    <th class="px-3 py-2">Saved By</th>
                    <th class="px-3 py-2">Date</th>
                    <th class="px-3 py-2">Change Note</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($versions as $version)
                    <tr class="align-top">
                        <td class="px-3 py-3 font-medium text-gray-900">
                            v{{ number_format((float) $version->version_number, 1) }}
                        </td>
                        <td class="px-3 py-3 text-gray-600">
                            {{ $version->user->name ?? 'Unknown' }}
                        </td>
                        <td class="px-3 py-3 text-gray-600">
                            {{ $version->created_at?->format('M d, Y g:i A') }}
                        </td>
                        <td class="px-3 py-3 text-gray-600">
                            {{ $version->change_note ?: 'No note provided' }}
                        </td>
                        <td class="px-3 py-3">
                            @if ($loop->first)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Current</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Previous</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-right">
                            <div class="inline-flex items-center gap-3">
                                <form
                                    action="{{ route('admin.pages.versions.restore', [$page, $version]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Restore version v{{ number_format((float) $version->version_number, 1) }}? A backup snapshot will be created first.')"
                                >
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-700">
                                        Restore
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center text-gray-500">
                            No versions saved yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
