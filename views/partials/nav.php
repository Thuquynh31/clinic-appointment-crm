<header class="topbar">

    <strong>
        🏥 EXO Clinic Portal
    </strong>

    <nav>

        <a href="/">
            🏠 Home
        </a>

        <a href="/patients">
            👤 Patients
        </a>

        <a href="/appointments">
            📅 Appointments
        </a>

        <a href="/dashboard">
            📊 Dashboard
        </a>

        <a href="/health">
            💚 Health
        </a>

        <?php if (is_logged_in()): ?>

            <form
                method="POST"
                action="/logout"
                class="nav-form"
            >

                <input
                    type="hidden"
                    name="_csrf"
                    value="<?= csrf_token() ?>"
                >

                <button
                    type="submit"
                    class="nav-link-button"
                >
                    🚪 Logout
                </button>

            </form>

        <?php else: ?>

            <a href="/login">
                🔐 Login
            </a>

        <?php endif; ?>

    </nav>

</header>