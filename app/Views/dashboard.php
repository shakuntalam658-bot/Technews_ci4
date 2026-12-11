
<!DOCTYPE html>
<html>
<head>
    <title>TechNews Dashboard</title>
</head>
<body>

    <h1>TechNews</h1>

    <h2>Welcome to TechNews Dashboard!</h2>

    <p>Hello, <?= esc(session()->get('user_name')) ?>!</p>

    <hr>

    <h3>Manage News Articles</h3>

    <a href="<?= base_url('articles') ?>">View All Articles</a>
    <br><br>

    <a href="<?= base_url('add-article') ?>">Add New Article</a>
    <br><br>

    <a href="<?= base_url('logout') ?>">Logout</a>

</body>
</html>
