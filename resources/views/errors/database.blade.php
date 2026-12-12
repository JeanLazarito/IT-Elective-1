{{-- Shown when MySQL cannot be reached. Standalone on purpose: sessions are stored in the database, so the normal layout can't load. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database unavailable | SIMS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>
<body class="guest">
<main class="authPage">
    <section class="panel authBox errorPage">
        <span class="errorCode">ERROR 503</span>
        <h1>Can't reach the database</h1>
        <p class="muted">SIMS is running, but it could not connect to its MySQL database. Your data is safe.</p>
        <ul>
            <li>Check that MySQL is started in Laragon.</li>
            <li>Check the <code>DB_</code> settings in the <code>.env</code> file.</li>
            <li>Make sure the <code>sims</code> database exists.</li>
        </ul>
        <a class="btn btnPrimary btnWide" href="{{ url()->current() }}">Try again</a>
    </section>
</main>
</body>
</html>
