@extends('layouts.public', ['publicVariant' => 'login'])
@section('title', 'Ingresar — Imperial Parts Import SAC')
@section('body-class', 'login-page')
@section('head')
<link rel="preload" href="{{ Vite::asset('resources/fonts/barlow-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/barlow-condensed-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/login.js'])
@endsection
@section('content')
<main class="login-main">
    <section class="login-photo" aria-label="Imperial, repuestos para camiones"><img src="/images/login-volvo-fh.jpg" alt="Volvo FH plateado circulando por una carretera" width="1280" height="853" decoding="async" style="object-position:66% center" fetchpriority="high"><div class="login-photo-copy"><p>IMPERIAL · ACCESO AL SISTEMA</p></div></section>
    <section class="login-panel" aria-labelledby="login-title"><div class="login-form-container"><p class="login-eyebrow">BIENVENIDO A IMPERIAL</p><h2 id="login-title">Qué bueno verte<br>de nuevo</h2><p class="login-subtitle">Ingresa a tu cuenta para continuar</p>
        <form id="login-form" method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf
            <label class="login-label" for="email">Correo electrónico</label><div class="login-input"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg><input id="email" name="email" type="email" placeholder="Tu correo electrónico" autocomplete="username" value="{{ old('email') }}" maxlength="254" aria-describedby="email-error" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required></div>
            <p id="email-error" class="login-field-error" aria-live="polite">@error('email'){{ $message }}@enderror</p>
            <label class="login-label" for="password">Contraseña</label><div class="login-input"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="1"/><path d="M8 10V6a4 4 0 0 1 8 0v4"/></svg><input id="password" name="password" aria-describedby="password-error" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" type="password" placeholder="Tu contraseña" autocomplete="current-password" required><button type="button" id="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
            <p id="password-error" class="login-field-error" aria-live="polite">@error('password'){{ $message }}@enderror</p>
            <a class="login-forgot" href="mailto:contacto@imperialpartsimport.com?subject=Recuperar%20acceso">¿Olvidaste tu contraseña?</a>
            <button class="login-submit" type="submit">Ingresar</button><p id="login-status" class="login-status" role="status" hidden></p>
        </form>
        <div class="login-support"><p>¿Necesitas acceso? Escríbenos a</p><a href="mailto:contacto@imperialpartsimport.com">contacto@imperialpartsimport.com</a></div>
    </div></section>
</main>
@endsection
