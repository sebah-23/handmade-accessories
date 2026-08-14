<?php
include("../controllers/logincon.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

<link rel="stylesheet"
href="../assets/css/sign.css"></head>
<body class="auth-page">

<div class="auth-container">

    <h1>Login</h1>

    <p>Welcome back to Zemuni’s</p>

    <form method="POST" class="auth-form" action="../controllers/logincon.php">

        <input 
            type="email" 
            name="email" 
            placeholder="Enter your email"
            required
               class="<?php if($emailError){ echo 'input-error'; } ?>"
        >
     <small class="error-text">
        <?php echo $emailError; ?>
    </small>
        <input 
            type="password" 
            name="password" 
            placeholder="Enter your password"
            required
            class="<?php if($passwordError){ echo 'input-error'; } ?>"
        >
            <small class="error-text">
        <?php echo $passwordError; ?>
    </small>

        <button type="submit" name="login" class="auth-btn">
            Login
        </button>

    </form>

    <div class="auth-link">
        Don’t have an account?
        <a href="signup.php">Sign Up</a>
    </div>

</div>

</body>
</html>