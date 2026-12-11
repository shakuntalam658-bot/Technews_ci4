
<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Signup</title>
</head>
<body>

    <h1>TechNews</h1>
    <h2>Create Account</h2>

    <form action="<?= base_url('register') ?>" method="post">

        <?= csrf_field() ?>

        <label>Name:</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Sign Up</button>

    </form>

    <p>Already have an account?
        <a href="<?= base_url('login') ?>">Login</a>
    </p>

</body>
</html>
