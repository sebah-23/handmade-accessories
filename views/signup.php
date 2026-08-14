<?php include("../controllers/signupcon.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>
    <link rel="stylesheet" href="../assets/css/sign.css">
</head>

<body class="auth-page">

<div class="auth-container">

    <h1>Create Account</h1>

    <p>Join Zemuni’s handmade collection</p>

    <form method="POST" class="auth-form" action="../controllers/signupcon.php">

        <input type="text" name="fullname" placeholder="Full name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="signup" class="auth-btn">
            Sign Up
        </button>

    </form>

</div>

</body>
</html>