<?php

$title = $title ?? 'Login';

?>

<div class="page-header">

    <div>

        <h1>

            🔐 Clinic Login

        </h1>

        <p>

            Login to access the EXO Clinic Appointment CRM.

        </p>

    </div>

</div>

<form
    method="POST"
    action="/login"
    class="form-card"
>
    <input
        type="hidden"
        name="_csrf"
        value="<?= csrf_token() ?>"
    >

    <div class="form-group">

        <label>

            Email

        </label>

        <input
            type="email"
            name="email"
            value="<?= h($old['email'] ?? '') ?>"
            placeholder="admin@example.com"
            required
        >

    </div>

    <div class="form-group">

        <label>

            Password

        </label>

        <input
            type="password"
            name="password"
            placeholder="123456"
            required
        >

    </div>

    <button
        type="submit"
        class="button"
    >

        Login

    </button>

</form>