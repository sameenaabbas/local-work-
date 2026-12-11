@extends('layouts.app')

@section('title', 'Dashboard - ' . config('app.name', 'Gemstone'))

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0 fw-semibold">{{ __('Dashboard') }}</h4>
                </div>

                <div class="card-body p-4">
                    <p class="mb-0">{{ __("You're logged in!") }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
