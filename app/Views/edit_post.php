<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Edit Post</h2>

<form method="post" action="<?= site_url('posts/edit/' . $post['id']) ?>">
    <p>
        Title:<br>
        <input type="text" name="title" value="<?= esc($post['title']) ?>" required>
    </p>
    <p>
        Category:<br>
        <input type="text" name="category" value="<?= esc($post['category']) ?>" required>
    </p>
    <p>
        Content:<br>
        <textarea name="content" rows="6" cols="50" required><?= esc($post['content']) ?></textarea>
    </p>
    <p>
        <input type="submit" value="Update">
    </p>
</form>

</body>
</html>