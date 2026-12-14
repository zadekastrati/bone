@extends('layouts.app')

@section('title', __('About Us'))

@section('content')
    <div class="mx-auto max-w-3xl py-12">
        <h1 class="heading-page mb-8 text-center" id="about-heading">{{ __('About Us') }}</h1>

        <div class="panel p-8 sm:p-12 relative" aria-labelledby="about-heading">
            {!! $page?->contentForCurrentLocale() !!}
        </div>
    </div>
@endsection
