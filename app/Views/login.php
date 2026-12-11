<!DOCTYPE html>
<html>
<head>
    <title>Login - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Login</h2>

<p><?= esc($message) ?></p>

<form method="post" action="<?= site_url('login') ?>">
    <p>
        Username:<br>
        <input type="text" name="username" required>
    </p>
    <p>
        Password:<br>
        <input type="password" name="password" required>
    </p>
    <p>
        <input type="submit" value="Login">
    </p>
</form>

<p><a href="<?= site_url('forgot') ?>">Forgot Password?</a></p>
<p>New user? <a href="<?= site_url('signup') ?>">Sign Up</a></p>

</body>
</html>