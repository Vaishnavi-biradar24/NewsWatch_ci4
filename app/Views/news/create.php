
<!DOCTYPE html>
<html>
<head>
    <title>Add News - News Watch</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        input, textarea {
            display: block;
            width: 350px;
            padding: 8px;
            margin: 8px 0 15px;
        }

        button {
            padding: 8px 15px;
            background: white;
            color: black;
            border: 1px solid black;
            cursor: pointer;
        }
    </style>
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

    <h2>Add News</h2>

    <?php if (isset($validation)): ?>
        <div style="color: red;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('news/save') ?>" method="post">
        <?= csrf_field() ?>

        <label>Title</label>
        <input type="text" name="title">

        <label>Slug</label>
        <input type="text" name="slug">

        <label>News Content</label>
        <textarea name="body" rows="6"></textarea>

        <button type="submit">Add News</button>
    </form>

</body>
</html>
