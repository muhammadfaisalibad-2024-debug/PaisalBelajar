<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .login-container {
            width: 350px; margin: 80px auto; background: white;
            border-radius: 10px; padding: 25px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%; padding: 10px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            width: 100%; padding: 10px; border: none;
            background: #007bff; color: white; border-radius: 5px;
        }
        button:hover { background: #0056b3; }
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>

        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Masuk</button>
    </form>
</div>
</body>
</html>
