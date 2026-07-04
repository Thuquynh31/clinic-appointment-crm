<?php

$title = $title ?? 'Home';

$message = $message ?? '';

$loginSuccess =
    ($_GET['login'] ?? '')
    === 'success';

?>

<?php if ($loginSuccess): ?>

    <div class="alert success">

        Login processed successfully.

    </div>

<?php endif; ?>

<section class="hero">

    <h1>

        🏥 <?= h($title) ?>

    </h1>

    <p>

        <?= h($message) ?>

    </p>

</section>

<section class="grid">

    <div class="card">

        <h3>

            🌐 HTML Response

        </h3>

        <p>

            Visit <code>/appointments</code>

        </p>

    </div>

    <div class="card">

        <h3>

            📦 JSON Response

        </h3>

        <p>

            Visit <code>/health</code>

        </p>

    </div>

    <div class="card">

        <h3>

            🔄 Redirect

        </h3>

        <p>

            Visit <code>/go-home</code>

        </p>

    </div>

    <div class="card">

        <h3>

            ⚠️ 404 / 405

        </h3>

        <p>

            Try <code>/unknown</code>

            <br><br>

            or POST <code>/health</code>

        </p>

    </div>

</section>