
<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Login</title>
</head>
<body>

    <h1>TechNews</h1>
    <h2>Login</h2>

    <form action="<?= base_url('authenticate') ?>" method="post">

        <?= csrf_field() ?>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>
    

    </form>

    <p>Don't have an account?
        <a href="<?= base_url('signup') ?>">Sign Up</a>
    </p>

</body>
</html>
