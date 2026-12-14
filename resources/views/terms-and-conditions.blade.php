@extends('layouts.app')

@section('title', __('Terms & Conditions'))

@section('content')
    <div class="mx-auto max-w-3xl py-12">
        <h1 class="heading-page mb-8 text-center" id="terms-heading">{{ __('Terms & Conditions') }}</h1>

        <div class="panel p-8 sm:p-12" aria-labelledby="terms-heading">
            <div class="space-y-6 text-sm leading-relaxed text-ink-700">
                {!! $page?->contentForCurrentLocale() !!}
            </div>
        </div>
    </div>
@endsection
