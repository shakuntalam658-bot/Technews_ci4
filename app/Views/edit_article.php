
<!DOCTYPE html>
<html>
<head>
    <title>Edit Article - TechNews</title>
</head>
<body>

    <h1>TechNews</h1>
    <h2>Edit News Article</h2>

    <form action="<?= base_url('update-article/' . $article['id']) ?>" method="post">

        <?= csrf_field() ?>

        <label>Title:</label><br>
        <input type="text" name="title"
               value="<?= esc($article['title']) ?>" required>
        <br><br>

        <label>Category:</label>
        <select name="category" required>
            <option value="News" <?= $article['category'] == 'News' ? 'selected' : '' ?>>News</option>
            <option value="Sports" <?= $article['category'] == 'Sports' ? 'selected' : '' ?>>Sports</option>
            <option value="Games" <?= $article['category'] == 'Games' ? 'selected' : '' ?>>Games</option>
        </select>

        <label>Content:</label><br>
        <textarea name="content" required><?= esc($article['content']) ?></textarea>
        <br><br>

        <label>Author:</label><br>
        <input type="text" name="author"
               value="<?= esc($article['author']) ?>" required>
        <br><br>

        <button type="submit">Update Article</button>

    </form>

    <br>
    <a href="<?= base_url('articles') ?>">Back to Articles</a>

</body>
</html>
