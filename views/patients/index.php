<?php

$title = $title ?? 'Patients';

?>

<div class="page-header">

    <div>

        <h1>

            👨‍⚕️ Patient Management

        </h1>

        <p>

            Manage patient records and information.

        </p>

    </div>

    <a
        href="/patients/create"
        class="button"
    >

        ➕ Create Patient

    </a>

</div>

<form
    method="GET"
    class="form-card"
>

    <div class="form-group">

        <label>

            Search Patient

        </label>

        <input
            type="text"
            name="search"
            value="<?= h($search ?? '') ?>"
            placeholder="Search by name or email..."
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

            <a href="?search=<?= urlencode($search ?? '') ?>&sort=name&direction=<?= ($sort === 'name' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">

                Name

            </a>

        </th>

        <th>

            <a href="?search=<?= urlencode($search ?? '') ?>&sort=email&direction=<?= ($sort === 'email' && $direction === 'ASC') ? 'DESC' : 'ASC' ?>">

                Email

            </a>

        </th>

        <th>Phone</th>

        <th>Gender</th>

        <th>Action</th>

    </tr>

    </thead>

    <tbody>

    <?php foreach ($patients as $patient): ?>

        <tr>

            <td><?= h((string) $patient['id']) ?></td>

            <td><?= h($patient['name']) ?></td>

            <td><?= h($patient['email']) ?></td>

            <td><?= h($patient['phone']) ?></td>

            <td><?= h($patient['gender']) ?></td>

            <td>

                <a
                    href="/patients/edit?id=<?= h((string) $patient['id']) ?>"
                    class="button"
                >

                    Edit

                </a>

                <form
                    method="POST"
                    action="/patients/delete"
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
                        value="<?= h((string) $patient['id']) ?>"
                    >

                    <button
                        type="submit"
                        class="button danger"
                        onclick="return confirm('Delete this patient?')"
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
            href="?search=<?= urlencode($search ?? '') ?>&page=<?= $page - 1 ?>"
        >

            Previous

        </a>

    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

        <a
            href="?search=<?= urlencode($search ?? '') ?>&page=<?= $i ?>"
        >

            <?= $i ?>

        </a>

    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>

        <a
            href="?search=<?= urlencode($search ?? '') ?>&page=<?= $page + 1 ?>"
        >

            Next

        </a>

    <?php endif; ?>

</div>