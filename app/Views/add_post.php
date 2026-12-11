<!DOCTYPE html>
<html>
<head>
    <title>Add Post - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Add New Post</h2>

<form method="post" action="<?= site_url('posts/add') ?>">
    <p>
        Title:<br>
        <input type="text" name="title" required>
    </p>
    <p>
        Category:<br>
        <input type="text" name="category" required>
    </p>
    <p>
        Content:<br>
        <textarea name="content" rows="6" cols="50" required></textarea>
    </p>
    <p>
        <input type="submit" value="Submit">
    </p>
</form>

</body>
</html>