
<!DOCTYPE html>
<html>
<head>
    <title>News Watch</title>
</head>
<body>

    <h1>News Watch</h1>

    <nav>
        <a href="<?= site_url('/') ?>" style="color: black;">Home</a> |
        <a href="<?= site_url('news') ?>" style="color: black;">Latest News</a> |
        <a href="<?= site_url('news/create') ?>" style="color: black;">Add News</a> |
        <a href="<?= site_url('logout') ?>" style="color: black;">Logout</a>
    </nav>

    <hr>

    <h2>Latest News</h2>

    <?php foreach ($news as $item): ?>

        <h3>
            <a href="<?= site_url('news/' . $item['slug']) ?>" style="color: black;">
                <?= esc($item['title']) ?>
            </a>
        </h3>

        <div class="actions">
            <a href="<?= site_url('news/edit/' . $item['id']) ?>" style="color: black;">
                Edit
            </a>

            <form action="<?= site_url('news/delete/' . $item['id']) ?>" method="post" style="display: inline;">
                <?= csrf_field() ?>
                <button type="submit" onclick="return confirm('Are you sure you want to delete this news?')">
                    Delete
                </button>
            </form>
        </div>

        <p><?= esc($item['body']) ?></p>
        <hr>

    <?php endforeach; ?>

</body>
</html>
