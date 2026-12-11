
<!DOCTYPE html>
<html>
<head>
    <title>TechNews - <?= esc($category) ?></title>
</head>
<body>

    <h1>TechNews</h1>

    <h2><?= esc($category) ?> News</h2>

    <a href="<?= base_url('articles') ?>">Back to All Articles</a>

    <hr>

    <?php if (!empty($articles)): ?>

        <?php foreach ($articles as $article): ?>

            <h3><?= esc($article['title']) ?></h3>

            <p>
                <strong>Category:</strong>
                <?= esc($article['category']) ?>
            </p>

            <p><?= esc($article['content']) ?></p>

            <p>
                <strong>Author:</strong>
                <?= esc($article['author']) ?>
            </p>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No articles found in this category.</p>

    <?php endif; ?>

</body>
</html>
