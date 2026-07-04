<?php

$title = $title ?? 'Edit Appointment';

?>

<div class="page-header">

    <div>

        <h1>

            ✏️ Edit Appointment

        </h1>

        <p>

            Update appointment information.

        </p>

    </div>

</div>

<form
    method="POST"
    action="/appointments/update"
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
        value="<?= h((string) $appointment['id']) ?>"
    >

    <div class="form-group">

        <label>

            Appointment Code

        </label>

        <input
            type="text"
            name="appointment_code"
            value="<?= h($appointment['appointment_code']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>

            Patient Name

        </label>

        <input
            type="text"
            name="patient_name"
            value="<?= h($appointment['patient_name']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>

            Patient Email

        </label>

        <input
            type="email"
            name="patient_email"
            value="<?= h($appointment['patient_email']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>

            Appointment Date

        </label>

        <input
            type="date"
            name="appointment_date"
            value="<?= h($appointment['appointment_date']) ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>

            Status

        </label>

        <select
            name="status"
        >

            <option
                value="pending"
                <?= $appointment['status'] === 'pending'
                    ? 'selected'
                    : '' ?>
            >

                Pending

            </option>

            <option
                value="scheduled"
                <?= $appointment['status'] === 'scheduled'
                    ? 'selected'
                    : '' ?>
            >

                Scheduled

            </option>

            <option
                value="completed"
                <?= $appointment['status'] === 'completed'
                    ? 'selected'
                    : '' ?>
            >

                Completed

            </option>
            
            <option
                value="cancelled"
                <?= $appointment['status'] === 'cancelled'
                    ? 'selected'
                    : '' ?>
            >

                Cancelled

            </option>

        </select>

    </div>

    <div class="form-group">

        <label>

            Note

        </label>

        <textarea
            name="note"
            rows="4"
        ><?= h($appointment['note']) ?></textarea>

    </div>

    <button
        type="submit"
        class="button"
    >

        Update Appointment

    </button>

    <a
        href="/appointments"
        class="button secondary"
    >

        Back

    </a>

</form>