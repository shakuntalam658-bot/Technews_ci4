<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Articles</title>
</head>
<body>
    <nav>
        <a href="<?= base_url('articles') ?>">Home</a> |
        <a href="<?= base_url('category/News') ?>">News</a> |
        <a href="<?= base_url('category/Sports') ?>">Sports</a> |
        <a href="<?= base_url('category/Games') ?>">Games</a>
    </nav>

<hr>

    <h1>TechNews</h1>
    <h2>All News Articles</h2>
    <a href="/add-article">Add New Article</a>
<br><br>

    <?php if (!empty($articles)): ?>

        <?php foreach ($articles as $article): ?>

            <h3><?= esc($article['title']) ?></h3>
            <a href="<?= base_url('edit-article/' . $article['id']) ?>">Edit</a>
            <a href="<?= base_url('delete-article/' . $article['id']) ?>"
                onclick="return confirm('Are you sure you want to delete this article?')">
                Delete
            </a>
            
            <p>
                Category:
                <a href="<?= base_url('category/' . urlencode($article['category'])) ?>">
                    <?= esc($article['category']) ?>
                </a>
            </p>

            <p>
                <?= esc($article['content']) ?>
            </p>

            <p>
                Author: <?= esc($article['author']) ?>
            </p>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No articles found.</p>

    <?php endif; ?>

</body>
</html>
