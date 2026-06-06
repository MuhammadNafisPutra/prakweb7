<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Manajemen Buku' ?></title>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue-50:  #EFF6FF;
            --blue-100: #DBEAFE;
            --blue-200: #BFDBFE;
            --blue-400: #60A5FA;
            --blue-500: #3B82F6;
            --blue-600: #2563EB;
            --blue-700: #1D4ED8;
            --blue-900: #1E3A5F;
            --red-50:   #FEF2F2;
            --red-200:  #FECACA;
            --red-500:  #EF4444;
            --red-600:  #DC2626;
            --green-50: #F0FDF4;
            --green-200:#BBF7D0;
            --green-600:#16A34A;
            --amber-50: #FFFBEB;
            --amber-200:#FDE68A;
            --amber-600:#D97706;
            --white:    #FFFFFF;
            --gray-50:  #F8FAFF;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background: var(--gray-50);
            color: var(--blue-900);
            min-height: 100vh;
        }

        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--blue-100);
            padding: 0 2rem;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-family: 'Times New Roman', Times, serif;
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--blue-900);
            text-decoration: none;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-user {
            font-size: 0.9rem;
            color: var(--blue-900);
        }

        .btn-logout {
            font-family: 'Times New Roman', Times, serif;
            font-size: 0.85rem;
            color: var(--red-600);
            background: var(--white);
            border: 1px solid var(--red-200);
            padding: 5px 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: var(--red-50);
        }

        .main {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .flash {
            padding: 10px 16px;
            font-size: 0.875rem;
            margin-bottom: 1.2rem;
            border: 1px solid;
        }
        .flash-success { background: var(--green-50); border-color: var(--green-200); color: var(--green-600); }
        .flash-error   { background: var(--red-50);   border-color: var(--red-200);   color: var(--red-600); }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 10px;
        }

        .page-header h1 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 1.6rem;
            font-weight: bold;
            color: var(--blue-900);
        }

        .btn {
            display: inline-block;
            font-family: 'Times New Roman', Times, serif;
            font-size: 0.875rem;
            text-decoration: none;
            padding: 8px 18px;
            border: 1px solid;
            cursor: pointer;
            background: var(--white);
        }

        .btn-primary {
            background: var(--blue-600);
            color: var(--white);
            border-color: var(--blue-600);
        }
        .btn-primary:hover { background: var(--blue-700); border-color: var(--blue-700); }

        .btn-secondary {
            background: var(--white);
            color: var(--blue-700);
            border-color: var(--blue-200);
        }
        .btn-secondary:hover { background: var(--blue-50); }

        .btn-sm { padding: 5px 12px; font-size: 0.82rem; }
        .btn-danger { background: var(--white); color: var(--red-600); border-color: var(--red-200); }
        .btn-danger:hover { background: var(--red-50); }

        .card {
            background: var(--white);
            border: 1px solid var(--blue-100);
            overflow: hidden;
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        thead tr { background: var(--blue-50); }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 0.82rem;
            font-weight: bold;
            color: var(--blue-900);
            border-bottom: 1px solid var(--blue-200);
        }
        tbody tr { border-bottom: 1px solid var(--blue-50); }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #FAFCFF; }
        tbody td { padding: 12px 16px; color: var(--blue-900); vertical-align: middle; }

        .year-badge {
            display: inline-block;
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
            font-size: 0.82rem;
            padding: 2px 8px;
        }

        .actions { display: flex; gap: 6px; align-items: center; }

        .empty-state { padding: 3rem 2rem; text-align: center; color: #7BA3D0; font-size: 0.9rem; }

        .form-card {
            background: var(--white);
            border: 1px solid var(--blue-100);
            padding: 2rem;
            max-width: 520px;
            margin: 0 auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 1.8rem;
        }
        .form-header h1 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--blue-900);
        }

        .form-group { margin-bottom: 1.2rem; }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: bold;
            color: var(--blue-900);
            margin-bottom: 5px;
        }

        .form-input {
            width: 100%;
            padding: 9px 12px;
            font-family: 'Times New Roman', Times, serif;
            font-size: 0.9rem;
            color: var(--blue-900);
            background: var(--blue-50);
            border: 1px solid var(--blue-200);
            outline: none;
        }
        .form-input:focus {
            border-color: var(--blue-400);
            background: var(--white);
        }
        .form-input.is-invalid {
            border-color: var(--red-500);
            background: var(--red-50);
        }

        .invalid-feedback {
            font-size: 0.8rem;
            color: var(--red-600);
            margin-top: 4px;
        }

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
            flex-wrap: wrap;
            gap: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('buku') ?>" class="navbar-brand">Manajemen Buku</a>
        <div class="navbar-right">
            <span class="nav-user">Halo, <strong><?= session()->get('username') ?></strong></span>
            <a href="<?= base_url('auth/logout') ?>" class="btn-logout">Keluar</a>
        </div>
    </nav>

    <main class="main">

        <?php if (session()->getFlashdata('success')): ?>
        <div class="flash flash-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="flash flash-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>

    </main>

</body>
</html>
