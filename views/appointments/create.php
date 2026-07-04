<?php

$title = $title ?? 'Create Appointment';

$old = $old ?? [];

$errors = $errors ?? [];

?>

<div class="page-header">

    <div>

        <h1>

            ➕ Create Appointment

        </h1>

        <p>

            Create a new appointment record.

        </p>

    </div>

</div>

<form
    method="POST"
    action="/appointments/store"
    class="form-card"
>
    <input
        type="hidden"
        name="_csrf"
        value="<?= csrf_token() ?>"
    >

    <div class="form-group">

        <label>

            Appointment Code

        </label>

        <input
            type="text"
            name="appointment_code"
            value="<?= h($old['appointment_code'] ?? '') ?>"
            class="<?= isset($errors['appointment_code']) ? 'is-invalid' : '' ?>"
            placeholder="APP-2026-001"
            required
        >

        <?php if (isset($errors['appointment_code'])): ?>

            <div class="invalid-feedback">

                <?= h($errors['appointment_code']) ?>

            </div>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>

            Patient Name

        </label>

        <input
            type="text"
            name="patient_name"
            value="<?= h($old['patient_name'] ?? '') ?>"
            class="<?= isset($errors['patient_name']) ? 'is-invalid' : '' ?>"
            required
        >

        <?php if (isset($errors['patient_name'])): ?>

            <div class="invalid-feedback">

                <?= h($errors['patient_name']) ?>

            </div>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>

            Patient Email

        </label>

        <input
            type="email"
            name="patient_email"
            value="<?= h($old['patient_email'] ?? '') ?>"
            class="<?= isset($errors['patient_email']) ? 'is-invalid' : '' ?>"
            required
        >

        <?php if (isset($errors['patient_email'])): ?>

            <div class="invalid-feedback">

                <?= h($errors['patient_email']) ?>

            </div>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>

            Appointment Date

        </label>

        <input
            type="date"
            name="appointment_date"
            value="<?= h($old['appointment_date'] ?? '') ?>"
            class="<?= isset($errors['appointment_date']) ? 'is-invalid' : '' ?>"
            required
        >

        <?php if (isset($errors['appointment_date'])): ?>

            <div class="invalid-feedback">

                <?= h($errors['appointment_date']) ?>

            </div>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>

            Status

        </label>

        <select
            name="status"
            class="<?= isset($errors['status']) ? 'is-invalid' : '' ?>"
        >

            <option
                value="pending"
                <?= ($old['status'] ?? '') === 'pending'
                    ? 'selected'
                    : '' ?>
            >
                Pending
            </option>

            <option
                value="confirmed"
                <?= ($old['status'] ?? '') === 'scheduled'
                    ? 'selected'
                    : '' ?>
            >
                Confirmed
            </option>

            <option
                value="completed"
                <?= ($old['status'] ?? '') === 'completed'
                    ? 'selected'
                    : '' ?>
            >
                Completed
            </option>

            <option
                value="cancelled"
                <?= ($old['status'] ?? '') === 'cancelled'
                    ? 'selected'
                    : '' ?>
            >
                Cancelled
            </option>

        </select>

        <?php if (isset($errors['status'])): ?>

            <div class="invalid-feedback">

                <?= h($errors['status']) ?>

            </div>

        <?php endif; ?>

    </div>

    <div class="form-group">

        <label>

            Note

        </label>

        <textarea
            name="note"
            rows="4"
        ><?= h($old['note'] ?? '') ?></textarea>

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

    <button
        type="submit"
        class="button"
    >

        Save Appointment

    </button>

    <a
        href="/appointments"
        class="button secondary"
    >

        Back

    </a>

</form>