<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #EFF6FF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border: 1px solid #BFDBFE;
            padding: 2rem 2.5rem;
            width: 100%;
            max-width: 400px;
        }
        h2 {
            font-size: 1.4rem;
            font-weight: bold;
            color: #1E3A5F;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .alert {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #DC2626;
            padding: 8px 12px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .form-group { margin-bottom: 1rem; }
        label {
            display: block;
            font-size: 0.85rem;
            font-weight: bold;
            color: #1E3A5F;
            margin-bottom: 5px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            font-family: 'Times New Roman', Times, serif;
            font-size: 0.9rem;
            color: #1E3A5F;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            outline: none;
        }
        input:focus {
            border-color: #60A5FA;
            background: #fff;
        }
        .btn-submit {
            width: 100%;
            padding: 10px;
            background: #2563EB;
            color: #fff;
            font-family: 'Times New Roman', Times, serif;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        .btn-submit:hover { background: #1D4ED8; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            font-size: 0.82rem;
            color: #2563EB;
            text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>

        <?php if (session()->getFlashdata('warning')): ?>
        <div class="alert"><?= session()->getFlashdata('warning') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form method="POST" action="/auth/login">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="contoh@email.com"
                       value="<?= old('email') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Password" required>
            </div>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <a href="/" class="back-link">Kembali ke halaman utama</a>
    </div>
</body>
</html>