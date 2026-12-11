@extends('layouts.app')

@section('title', 'Home - ' . config('app.name', 'Gemstone'))

@section('content')
<div class="container">
    <section class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Gilgit-Baltistan Gemstones &amp; Minerals</h1>
            <p class="col-md-8 fs-5 text-muted">
                Discover authentic natural gemstones and minerals sourced directly from the valleys of Gilgit-Baltistan.
            </p>
            <a href="#shop" class="btn btn-dark btn-lg">Explore Shop</a>
        </div>
    </section>

    <div class="row g-4" id="shop">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Natural Gemstones</h5>
                    <p class="card-text text-muted">Hand-selected aquamarine, ruby, emerald, and tourmaline specimens.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4" id="about">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">About Us</h5>
                    <p class="card-text text-muted">Ethically sourced stones with verified origin from northern Pakistan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4" id="contact">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Contact</h5>
                    <p class="card-text text-muted">Reach out for wholesale inquiries, custom cuts, and collector pieces.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
