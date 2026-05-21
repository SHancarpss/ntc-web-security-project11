<h2>Login Page</h2>
<?php if(session()->getFlashdata('msg')): ?>
    <p style="color:red;"><?= session()->getFlashdata('msg') ?></p>
<?php endif; ?>

<form action="<?= base_url('login/authenticate') ?>" method="post">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>