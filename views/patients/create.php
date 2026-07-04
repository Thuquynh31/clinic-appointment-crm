<?php

$title = $title ?? 'Create Patient';

?>

<div class="page-header">

    <div>

        <h1>

            ➕ Create Patient

        </h1>

        <p>

            Add a new patient to the clinic system.

        </p>

    </div>

</div>

<form
    method="POST"
    action="/patients/store"
    class="form-card"
>
    <input
        type="hidden"
        name="_csrf"
        value="<?= csrf_token() ?>"
    >

    <div class="form-group">

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="<?= h($old['name'] ?? '') ?>"
            class="<?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
            required
        >

        <?php if (!empty($errors['name'])): ?>

            <small class="text-danger">

                <?= h($errors['name']) ?>

            </small>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= h($old['email'] ?? '') ?>"
            class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
            required
        >

        <?php if (!empty($errors['email'])): ?>

            <small class="text-danger">

                <?= h($errors['email']) ?>

            </small>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>Phone</label>

        <input
            type="text"
            name="phone"
            value="<?= h($old['phone'] ?? '') ?>"
            class="<?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
            required
        >

        <?php if (!empty($errors['phone'])): ?>

            <small class="text-danger">

                <?= h($errors['phone']) ?>

            </small>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>Gender</label>

        <select
            name="gender"
            class="<?= !empty($errors['gender']) ? 'is-invalid' : '' ?>"
        >

            <option
                value="Male"
                <?= ($old['gender'] ?? '') === 'Male'
                    ? 'selected'
                    : '' ?>
            >
                Male
            </option>

            <option
                value="Female"
                <?= ($old['gender'] ?? '') === 'Female'
                    ? 'selected'
                    : '' ?>
            >
                Female
            </option>

        </select>

        <?php if (!empty($errors['gender'])): ?>

            <small class="text-danger">

                <?= h($errors['gender']) ?>

            </small>

        <?php endif; ?>

    </div>

    <div
        class="form-group"
        style="display:none;"
    >

        <label>

            Website

        </label>

        <input
            type="text"
            name="website"
            autocomplete="off"
        >

    </div>

    <?php if (!empty($errors['spam'])): ?>

        <div class="alert danger">

            <?= h($errors['spam']) ?>

        </div>

    <?php endif; ?>

    <button
        type="submit"
        class="button"
    >

        Save Patient

    </button>

    <a
        href="/patients"
        class="button secondary"
    >

        Back

    </a>

</form>