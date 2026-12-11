<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Sign Up</h2>

<p><?= esc($message) ?></p>

<form method="post" action="<?= site_url('signup') ?>">
    <p>
        Username:<br>
        <input type="text" name="username" required>
    </p>
    <p>
        Email:<br>
        <input type="email" name="email" required>
    </p>
    <p>
        Password:<br>
        <input type="password" name="password" required>
    </p>
    <p>
        <input type="submit" value="Sign Up">
    </p>
</form>

<p>Already have an account? <a href="<?= site_url('login') ?>">Login</a></p>

</body>
</html>