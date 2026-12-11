<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - TECHVERA</title>
</head>
<body>

<?= view('nav') ?>

<h2>Forgot Password</h2>

<p>Enter your username and email, then choose a new password.</p>

<p><?= esc($message) ?></p>

<form method="post" action="<?= site_url('forgot') ?>">
    <p>
        Username:<br>
        <input type="text" name="username" required>
    </p>
    <p>
        Email:<br>
        <input type="email" name="email" required>
    </p>
    <p>
        New Password:<br>
        <input type="password" name="password" required>
    </p>
    <p>
        <input type="submit" value="Reset Password">
    </p>
</form>

<p><a href="<?= site_url('login') ?>">Back to Login</a></p>

</body>
</html>