<h1>News Watch</h1>

<p>Welcome to News Watch.</p>

<p>
    <a href="<?= site_url('news') ?>" style="color: black;">Latest News</a> |

    <?php if (session()->get('isLoggedIn')): ?>

        <a href="<?= site_url('news/create') ?>" style="color: black;">Add News</a> |
        <a href="<?= site_url('logout') ?>" style="color: black;">Logout</a>

    <?php else: ?>

        <a href="<?= site_url('login') ?>" style="color: black;">Login</a> |
        <a href="<?= site_url('signup') ?>" style="color: black;">Signup</a>

    <?php endif; ?>
</p>
