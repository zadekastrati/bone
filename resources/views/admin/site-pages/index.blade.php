@extends('layouts.admin')

@section('title', 'Site pages')

@section('content')
    <x-page-header title="Site pages" subtitle="Edit the text shown on About Us, Terms & Conditions, and Returns." />

    @php
        $labels = [
            'about' => 'About Us',
            'terms' => 'Terms & Conditions',
            'returns' => 'Return & Refund Policy',
        ];
    @endphp

    <div class="table-shell--admin mt-10">
        <div class="overflow-x-auto">
            <table class="data-table data-table--admin">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Preview</th>
                        <th>Last updated</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td class="font-medium text-ink-900">{{ $labels[$page->key] ?? $page->key }}</td>
                            <td class="max-w-md truncate text-ink-600">{{ Str::limit(strip_tags($page->content_en), 100) }}</td>
                            <td class="text-ink-600">{{ $page->updated_at->copy()->timezone(config('store.display_timezone'))->format('M j, Y H:i') }}</td>
                            <td class="text-right">
                                <a href="{{ route('admin.site-pages.edit', $page) }}" class="btn-secondary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="data-table-empty text-ink-500">No pages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
