<section class="hero">

    <h1>

        📊 Clinic Dashboard

    </h1>

    <p>

        Welcome,

        <?= h($user['name'] ?? '') ?>

    </p>

</section>

<section class="grid">

    <div class="card">

        <h3>

            👤 User Information

        </h3>

        <p>

            User Name:

            <?= h($user['name'] ?? '') ?>

        </p>

        <p>

            Role:

            <?= h($user['role'] ?? '') ?>

        </p>

    </div>

    <div class="card">

        <h3>

            ⏰ Session Information

        </h3>

        <p>

            Login Time:

            <?= isset($user['login_at'])
                ? date(
                    'Y-m-d H:i:s',
                    $user['login_at']
                )
                : '' ?>

        </p>

        <p>

            Session ID:

            <?= h(session_id()) ?>

        </p>

    </div>

    <div class="card">

        <h3>

            🔍 Session Demo

        </h3>

        <a
            href="/session-demo"
            class="button"
        >

            View Session

        </a>

    </div>

    <div class="card">

        <h3>

            🚪 Logout

        </h3>

        <form
            method="POST"
            action="/logout"
        >

            <button
                type="submit"
                class="button"
            >

                Logout

            </button>

        </form>

    </div>

</section>