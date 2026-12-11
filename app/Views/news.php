<!DOCTYPE html>
<html>
<head>
    <title>News - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>All News</h2>

<?php if (empty($posts)) { ?>

    <p>No news found.</p>

<?php } ?>

<?php foreach ($posts as $post) { ?>

    <h3><?= esc($post['title']) ?></h3>
    <p><b>Category:</b> <?= esc($post['category']) ?></p>
    <p><?= esc($post['content']) ?></p>
    <hr>

<?php } ?>

</body>
</html>