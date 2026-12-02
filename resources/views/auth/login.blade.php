{{-- Vista básica: el estilo final se hace en la tarjeta F5. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar - Imperial Parts Import SAC</title>
</head>
<body>
    <h1>Bienvenido</h1>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <p>
            <label for="email">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </p>
        @error('email')
            <p role="alert">{{ $message }}</p>
        @enderror

        <p>
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </p>
        @error('password')
            <p role="alert">{{ $message }}</p>
        @enderror

        <p>
            <label>
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Recordarme
            </label>
        </p>

        <button type="submit">Ingresar</button>
    </form>
</body>
</html>
