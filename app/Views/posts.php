<!DOCTYPE html>
<html>
<head>
    <title>Manage Posts - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Manage Posts</h2>

<form method="get" action="<?= site_url('posts/add') ?>">
    <input type="submit" value="Add New Post">
</form>

<br>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Content</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

<?php foreach ($posts as $post) { ?>

    <tr>
        <td><?= $post['id'] ?></td>
        <td><?= esc($post['title']) ?></td>
        <td><?= esc($post['category']) ?></td>
        <td><?= esc($post['content']) ?></td>
        <td>
            <form method="get" action="<?= site_url('posts/edit/' . $post['id']) ?>">
                <input type="submit" value="Edit">
            </form>
        </td>
        <td>
            <form method="get" action="<?= site_url('posts/delete/' . $post['id']) ?>">
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>

<?php } ?>

</table>

</body>
</html>