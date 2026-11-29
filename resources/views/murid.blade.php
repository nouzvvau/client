@extends('layouts.main')

@section('title', __('ui.meta.murid.title'))
@section('description', __('ui.meta.murid.description'))
@section('page', 'murid')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/murid.css') }}">
@endpush

@section('content')
    <section class="hero hero--murid">
        <div class="container hero-inner">
            <div class="hero-content">
                <p class="eyebrow">{{ __('ui.murid.eyebrow') }}</p>

                <h1 class="hero__title hero__title--murid">
                    {{ __('ui.murid.title') }}
                </h1>

                <p class="hero__lead">
                    {{ __('ui.murid.lead') }}
                </p>

                <form class="search-box" method="GET" action="{{ route('murid.index') }}" role="search">
                    <svg class="search-box__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('ui.murid.search_placeholder') }}"
                        aria-label="{{ __('ui.murid.search_aria') }}"
                    >
                </form>
            </div>

            <div class="hero-illustration">
                <img
                    class="hero-logo"
                    src="{{ asset('assets/images/logo-navbar.png') }}"
                    alt="{{ __('ui.common.logo_alt') }}"
                    width="440"
                    height="362"
                >
            </div>
        </div>
    </section>

    <section class="students">
        <div class="container">

            <div class="class-groups">
                @foreach ($classGroups as $group)
                    <section class="class-group" aria-labelledby="class-group-{{ $loop->index }}">
                        <div class="class-group__head">
                            <h2 class="class-group__title" id="class-group-{{ $loop->index }}">
                                {{ $group['name'] ?? __('ui.murid.unassigned') }}
                            </h2>
                        </div>

                        @if ($group['students']->isNotEmpty())
                            <div class="student-grid">
                                @foreach ($group['students'] as $data)
                                    <article class="student-card" data-name="{{ strtolower($data->full_name) }}">
                                        <div class="student-avatar">
                                            {{ strtoupper(substr($data->full_name, 0, 1)) }}
                                        </div>

                                        <h3 class="student-name">
                                            {{ $data->full_name }}
                                        </h3>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="class-group__empty">
                                {{ __('ui.murid.empty_class') }}
                            </p>
                        @endif
                    </section>
                @endforeach
            </div>

            <div class="empty-state" id="emptyState" @if ($total > 0) hidden @endif>
                @if (request('search'))
                    {{ __('ui.murid.empty_search', ['name' => request('search')]) }}
                @else
                    {{ __('ui.murid.empty') }}
                @endif
            </div>

        </div>
    </section>

    <section class="cta">
        <div class="container">
            <div>
                <h2>{{ __('ui.murid.cta_title') }}</h2>
                <p>{{ __('ui.murid.cta_text') }}</p>
            </div>

            <x-form-link form="registration" class="btn">
                {{ __('ui.murid.cta_button') }}
            </x-form-link>
        </div>
    </section>
@endsection