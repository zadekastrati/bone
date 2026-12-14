@extends('layouts.admin')

@section('title', 'Edit page')

@php
    $labels = [
        'about' => 'About Us',
        'terms' => 'Terms & Conditions',
        'returns' => 'Return & Refund Policy',
    ];
@endphp

@section('content')
    <x-page-header title="Edit page" :subtitle="$labels[$page->key] ?? $page->key">
        <a href="{{ route('admin.site-pages.index') }}" class="btn-secondary">Back to site pages</a>
    </x-page-header>

    <div class="mx-auto mt-8 max-w-4xl">
        <form method="POST" action="{{ route('admin.site-pages.update', $page) }}" class="admin-pro-form">
            @csrf
            @method('PUT')

            <x-admin.form-section title="English" description="Shown to every visitor by default.">
                <div>
                    <label for="content_en" class="form-label">Content (HTML)</label>
                    <textarea name="content_en" id="content_en" rows="18" class="form-input font-mono text-xs @error('content_en') form-input-error @enderror">{{ old('content_en', $page->content_en) }}</textarea>
                    <p class="mt-2 text-xs text-ink-500">Basic HTML tags are supported: &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;/&lt;li&gt;, &lt;strong&gt;, &lt;a href="..."&gt;. Keep the tags balanced — an unclosed tag can break the rest of the page's layout.</p>
                    @error('content_en')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </x-admin.form-section>

            <x-admin.form-section title="Albanian (Shqip)" description="Shown only to visitors browsing the site in Albanian. Leave blank to fall back to the English text above.">
                <div>
                    <label for="content_sq" class="form-label">Content (HTML)</label>
                    <textarea name="content_sq" id="content_sq" rows="18" class="form-input font-mono text-xs @error('content_sq') form-input-error @enderror">{{ old('content_sq', $page->content_sq) }}</textarea>
                    @error('content_sq')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </x-admin.form-section>

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit" class="btn-primary">Save changes</button>
            </div>
        </form>
    </div>
@endsection
