<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Kopi Oemah Tentrem</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f3ee; }
        .card {
            width: 360px; margin: 80px auto; background: white;
            padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        input {
            width: 100%; padding: 10px; margin-top: 8px; margin-bottom: 14px;
            border: 1px solid #ccc; border-radius: 8px;
        }
        button {
            width: 100%; padding: 10px; border: none; border-radius: 8px;
            background: #6f4e37; color: white; cursor: pointer;
        }
        .error { color: red; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        <p>Kopi Oemah Tentrem</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>