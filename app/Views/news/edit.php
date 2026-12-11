
<!DOCTYPE html>
<html>
<head>
    <title>Edit News - News Watch</title>
</head>

<body style="font-family: Arial; margin: 30px; color: #222;">

    <h1>News Watch</h1>

    <nav>
        <a href="<?= site_url('/') ?>" style="color: black;">Home</a> |
        <a href="<?= site_url('news') ?>" style="color: black;">Latest News</a> |
        <a href="<?= site_url('news/create') ?>" style="color: black;">Add News</a> |
        <a href="<?= site_url('login') ?>" style="color: black;">Login</a> |
        <a href="<?= site_url('auth/register') ?>" style="color: black;">Signup</a> |
        <a href="<?= site_url('logout') ?>" style="color: black;">Logout</a>
    </nav>

    <hr>

    <h2>Edit News</h2>

    <?php if (isset($validation)): ?>
        <div style="color: red;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('news/update/' . $news['id']) ?>" method="post">
        <?= csrf_field() ?>

        <label>Title</label><br>
        <input type="text" name="title" value="<?= esc($news['title']) ?>" required><br><br>

        <label>Slug</label><br>
        <input type="text" name="slug" value="<?= esc($news['slug']) ?>" required><br><br>

        <label>News Content</label><br>
        <textarea name="body" rows="6" cols="45" required><?= esc($news['body']) ?></textarea><br><br>

        <button type="submit">Update News</button>
    </form>

    <br>
    <a href="<?= site_url('news') ?>" style="color: black;">Back to News</a>

</body>
</html>
