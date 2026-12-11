<!DOCTYPE html>
<html>
<head>
    <title><?= esc($news['title']) ?> - News Watch</title>
</head>

<body style="font-family: Arial; margin: 30px; color: #222;">

    <h2><?= esc($news['title']) ?></h2>

    <p><?= nl2br(esc($news['body'])) ?></p>

    <a href="<?= site_url('news') ?>" style="color: black;">
        Back to News
    </a>

</body>
</html>