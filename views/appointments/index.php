<?php

$title = $title ?? 'Appointments';

?>

<div class="page-header">

    <div>

        <h1>

            📅 Appointment Management

        </h1>

        <p>

            Manage appointment schedules and records.

        </p>

    </div>

    <a
        href="/appointments/create"
        class="button"
    >

        ➕ Create Appointment

    </a>

</div>

<form
    method="GET"
    class="form-card"
>

    <div class="form-group">

        <label>

            Search Appointment

        </label>

        <input
            type="text"
            name="search"
            value="<?= h($search ?? '') ?>"
            placeholder="Code, patient name or email..."
        >

    </div>

    <button
        type="submit"
        class="button"
    >

        🔍 Search

    </button>

</form>

<br>

<table>

    <thead>

    <tr>

        <th>
            <a href="?search=<?= urlencode($search ?? '') ?>&sort=id&direction=<?= ($sort === 'id' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">
                ID
            </a>
        </th>

        <th>
            <a href="?search=<?= urlencode($search ?? '') ?>&sort=appointment_code&direction=<?= ($sort === 'appointment_code' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">
                Code
            </a>
        </th>

        <th>
            <a href="?search=<?= urlencode($search ?? '') ?>&sort=patient_name&direction=<?= ($sort === 'patient_name' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">
                Patient
            </a>
        </th>

        <th>
            <a href="?search=<?= urlencode($search ?? '') ?>&sort=patient_email&direction=<?= ($sort === 'patient_email' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">
                Email
            </a>
        </th>

        <th>
            <a href="?search=<?= urlencode($search ?? '') ?>&sort=appointment_date&direction=<?= ($sort === 'appointment_date' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">
                Date
            </a>
        </th>

        <th>
            <a href="?search=<?= urlencode($search ?? '') ?>&sort=status&direction=<?= ($sort === 'status' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">
                Status
            </a>
        </th>

        <th>

            Action

        </th>

    </tr>

    </thead>

    <tbody>

    <?php foreach ($appointments as $appointment): ?>

        <tr>

            <td><?= h((string) $appointment['id']) ?></td>

            <td><?= h($appointment['appointment_code']) ?></td>

            <td><?= h($appointment['patient_name']) ?></td>

            <td><?= h($appointment['patient_email']) ?></td>

            <td><?= h($appointment['appointment_date']) ?></td>

            <td>

                <span class="badge success">

                    <?= h($appointment['status']) ?>

                </span>

            </td>

            <td>

                <a
                    href="/appointments/edit?id=<?= h((string) $appointment['id']) ?>"
                    class="button"
                >

                    Edit

                </a>

                <form
                    method="POST"
                    action="/appointments/delete"
                    style="display:inline"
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

                    <button
                        type="submit"
                        class="button danger"
                        onclick="return confirm('Delete this appointment?')"
                    >

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<br>

<div class="pagination">

    <?php if ($page > 1): ?>

        <a
            href="?search=<?= urlencode($search ?? '') ?>&sort=<?= h($sort) ?>&direction=<?= h($direction) ?>&page=<?= $page - 1 ?>"
        >
            Previous
        </a>

    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

        <a
            href="?search=<?= urlencode($search ?? '') ?>&sort=<?= h($sort) ?>&direction=<?= h($direction) ?>&page=<?= $i ?>"
        >
            <?= $i ?>
        </a>

    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>

        <a
            href="?search=<?= urlencode($search ?? '') ?>&sort=<?= h($sort) ?>&direction=<?= h($direction) ?>&page=<?= $page + 1 ?>"
        >
            Next
        </a>

    <?php endif; ?>

</div>