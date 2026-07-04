<?php

$title = $title ?? 'Edit Patient';

?>

<div class="page-header">

    <div>

        <h1>

            ✏️ Edit Patient

        </h1>

        <p>

            Update patient information.

        </p>

    </div>

</div>

<form
    method="POST"
    action="/patients/update"
    class="form-card"
>
    <input
        type="hidden"
        name="_csrf"
        value="<?= csrf_token() ?>"
    >

    <input
        type="hidden"
        name="id"
        value="<?= h((string) $patient['id']) ?>"
    >

    <div class="form-group">

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="<?= h($patient['name']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= h($patient['email']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Phone</label>

        <input
            type="text"
            name="phone"
            value="<?= h($patient['phone']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Gender</label>

        <select
            name="gender"
        >

            <option
                value="Male"
                <?= $patient['gender'] === 'Male'
                    ? 'selected'
                    : '' ?>
            >
                Male
            </option>

            <option
                value="Female"
                <?= $patient['gender'] === 'Female'
                    ? 'selected'
                    : '' ?>
            >
                Female
            </option>

        </select>

    </div>

    <button
        type="submit"
        class="button"
    >

        Update Patient

    </button>

    <a
        href="/patients"
        class="button secondary"
    >

        Back

    </a>

</form>