<!DOCTYPE html>
<html>
<head>
    <title>Signup - News Watch</title>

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

    <h1>News Watch</h1>

    <h3>Create Account</h3>

    <?php if (isset($validation)): ?>
        <?= $validation->listErrors() ?>
    <?php endif; ?>

    <form action="<?= site_url('auth/register') ?>" method="post" autocomplete="off">
        <?= csrf_field() ?>

        <label>Username</label><br>
        <input type="text" name="username" autocomplete="off" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" autocomplete="off" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" autocomplete="new-password" required><br><br>

        <button type="submit">Signup</button>
    </form>

    <p>
        Already have an account?
        <a href="<?= site_url('login') ?>" style="color: black;">Login</a>
    </p>

</body>
</html>
