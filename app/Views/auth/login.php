<!DOCTYPE html>
<html>
<head>
    <h1>News Watch</h1>
    <title>Login</title>

    <style>
        input {
            background-color: white;
            color: black;
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px white inset;
            -webkit-text-fill-color: black;
        }
    </style>
</head>

<body style="font-family: Arial; margin: 30px; color: black;">

    <h2>Login</h2>

    <?php if (isset($error)): ?>
        <p style="color: black;"><?= esc($error) ?></p>
    <?php endif; ?>

    <form action="<?= site_url('auth/authenticate') ?>" method="post" autocomplete="off">
        <?= csrf_field() ?>

        <label>Email</label><br>
        <input type="email" name="email" autocomplete="off" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" autocomplete="current-password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="<?= site_url('signup') ?>" style="color: black;">Signup</a>
    </p>

</body>
</html>
