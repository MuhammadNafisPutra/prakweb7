<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue-50:  #EFF6FF;
            --blue-100: #DBEAFE;
            --blue-200: #BFDBFE;
            --blue-600: #2563EB;
            --blue-700: #1D4ED8;
            --blue-900: #1E3A5F;
            --white:    #FFFFFF;
        }

        html, body {
            height: 100%;
            font-family: 'Times New Roman', Times, serif;
            background: var(--white);
            color: var(--blue-900);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(ellipse 80% 50% at 50% 0%, var(--blue-100) 0%, transparent 65%);
            z-index: 0;
            pointer-events: none;
        }

        .container {
            position: relative;
            z-index: 1;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }

        h1 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 2.8rem;
            font-weight: normal;
            line-height: 1.3;
            color: var(--blue-900);
            margin-bottom: 2.5rem;
        }

        h1 em {
            font-style: italic;
            color: var(--blue-600);
        }

        .btn-login {
            display: inline-block;
            background: var(--blue-600);
            color: var(--white);
            font-family: 'Times New Roman', Times, serif;
            font-size: 1rem;
            text-decoration: none;
            padding: 12px 36px;
            border: 1px solid var(--blue-600);
        }

        .btn-login:hover {
            background: var(--blue-700);
            border-color: var(--blue-700);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            Assalamualaikum,<br>
            <em>nahhh datang sudah</em>
        </h1>

        <a href="/auth/login" class="btn-login">Login</a>
    </div>
</body>
</html>
