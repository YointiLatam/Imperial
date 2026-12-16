@extends('layouts.public', ['publicVariant' => 'login'])
@section('title', 'Ingresar — Imperial Parts Import SAC')
@section('body-class', 'login-page')
@section('robots', 'noindex, nofollow')
@section('head')
    @vite(['resources/css/app.css', 'resources/js/login.js'])
@endsection
@section('content')
@inject('settings', \App\Support\SiteSettings::class)
<main class="login-main">
    <section class="login-photo" aria-label="Equipo de Imperial"><img src="/images/team-banner.webp" alt="Equipo de Imperial junto a un camión de reparto" width="1400" height="781" decoding="async" fetchpriority="high"><div class="login-photo-copy"><p>PANEL DE ADMINISTRACIÓN</p><h2>Gestiona tu catálogo de repuestos.</h2><span></span></div></section>
    <section class="login-panel" aria-labelledby="login-title"><div class="login-form-container"><h1 id="login-title">Bienvenido</h1>
        <form id="login-form" method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <label class="login-label" for="email">Correo electrónico</label><div class="login-input"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg><input id="email" name="email" type="email" placeholder="Tu correo electrónico" autocomplete="username" value="{{ old('email') }}" maxlength="254" aria-describedby="email-error" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required></div>
            <p id="email-error" class="login-field-error" aria-live="polite">@error('email'){{ $message }}@enderror</p>
            <label class="login-label" for="password">Contraseña</label><div class="login-input"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="1"/><path d="M8 10V6a4 4 0 0 1 8 0v4"/></svg><input id="password" name="password" aria-describedby="password-error" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" type="password" placeholder="Tu contraseña" autocomplete="current-password" required><button type="button" id="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
            <p id="password-error" class="login-field-error" aria-live="polite">@error('password'){{ $message }}@enderror</p>
            <label class="login-remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Recordarme</label>
            <button class="login-submit" type="submit">Ingresar</button><p id="login-status" class="login-status" role="status" hidden></p>
        </form>
        @if ($correo = $settings->get('correo'))
            <div class="login-support"><p>Si olvidaste tu contraseña, escríbenos a</p><a href="mailto:{{ $correo }}">{{ $correo }}</a></div>
        @endif
    </div></section>
</main>
@endsection
