<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>
</head>
<body>
    <h2>Create a New Account</h2>
    
    <form action="<?= base_url('signup/register') ?>" method="post">
        Email: <br>
        <input type="email" name="email" required><br><br>
        
        Password: <br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Register Now</button>
    </form>

    <br>
    <a href="<?= base_url('login') ?>">Already have an account? Login here</a>
</body>
</html>