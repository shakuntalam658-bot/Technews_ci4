
<!DOCTYPE html>
<html>
<head>
    <title>Add News - TechNews</title>
</head>
<body>

    <h1>TechNews</h1>
    <h2>Add New Article</h2>

    <form action="/save-article" method="post">
        <?= csrf_field() ?>

        <label>Article Title:</label><br>
        <input type="text" name="title" required>
        <br><br>

        <label>Category:</label>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="News">News</option>
            <option value="Sports">Sports</option>
            <option value="Games">Games</option>
        </select>
        <br> <br>

        <label>Content:</label><br>
        <textarea name="content" required></textarea>
        <br><br>

        <label>Author:</label><br>
        <input type="text" name="author" required>
        <br><br>

        <button type="submit">Save Article</button>

    </form>

    <br>
    <a href="/articles">Back to Articles</a>

</body>
</html>
