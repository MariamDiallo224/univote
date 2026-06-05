@extends('layouts.app')

@section('title', 'Page introuvable')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6 text-center py-5">
        <div style="font-size: 6rem; color: #4f46e5; opacity: 0.3;">
            <i class="bi bi-search"></i>
        </div>
        <h1 class="display-4 fw-bold text-primary mt-3">404</h1>
        <h4 class="fw-bold mb-3">Page introuvable</h4>
        <p class="text-muted mb-4">
            La page que vous recherchez n'existe pas ou a été déplacée.
        </p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-house"></i> Accueil
            </a>
            @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            @endauth
        </div>
    </div>
</div>

@endsection