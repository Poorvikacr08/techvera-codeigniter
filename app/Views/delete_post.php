<!DOCTYPE html>
<html>
<head>
    <title>Delete Post - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Delete Post</h2>

<p>Are you sure you want to delete this post?</p>

<p><b>Title:</b> <?= esc($post['title']) ?></p>
<p><b>Category:</b> <?= esc($post['category']) ?></p>

<form method="post" action="<?= site_url('posts/delete/' . $post['id']) ?>">
    <input type="submit" value="Yes, Delete">
</form>

<p><a href="<?= site_url('posts') ?>">No, go back</a></p>

</body>
</html>