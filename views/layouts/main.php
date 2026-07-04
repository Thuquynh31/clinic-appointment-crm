<?php

$title = $title ?? 'EXO Clinic Portal';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title><?= h($title) ?></title>

    <link
        rel="stylesheet"
        href="/assets/style.css"
    >

</head>

<body>

<?php require dirname(__DIR__) . '/partials/nav.php'; ?>

<main class="container">

    <?php require dirname(__DIR__) . '/partials/flash.php'; ?>

    <?= $content ?>

</main>

</body>

</html>