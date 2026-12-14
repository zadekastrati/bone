@extends('layouts.app')

@section('title', __('Returns'))

@section('content')
    <div class="mx-auto max-w-3xl py-12">
        <h1 class="heading-page mb-8 text-center" id="returns-heading">{{ __('Returns') }}</h1>

        <div class="panel p-8 sm:p-12" aria-labelledby="returns-heading">
            <div class="space-y-6 text-sm leading-relaxed text-ink-700">
                {!! $page?->contentForCurrentLocale() !!}
            </div>
        </div>
    </div>
@endsection
