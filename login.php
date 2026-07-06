<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>VitaVend Barangay Health System</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

<div class="login-container">

    <!-- Logo -->

    <img src="images/logo.png"
         alt="VitaVend Logo"
         class="logo">

    <!-- System Name -->

    <h1>VitaVend</h1>

    <p class="subtitle">

        Barangay Health System

    </p>

    <!-- Quote -->

    <div class="quote">

        <p>

            <strong>

                "Juan for All, All for Juan."

            </strong>

        </p>

        <small>

            Tulong-tulong para sa mas malusog na barangay.

        </small>

    </div>

    <!-- Login Form -->

    <form action="authenticate.php" method="POST">

        <input
        type="text"
        name="username"
        placeholder="Username"
        required>

        <input
        type="password"
        name="password"
        id="password"
        placeholder="Password"
        required>

        <button
        class="login-btn"
        type="submit">

            LOGIN

        </button>

    </form>

    <div class="divider">

        <span>OR</span>

    </div>

    <p>

        Don't have an account?

        <a href="register.php">

            Register Here

        </a>

    </p>

    <p class="forgot-password">

        Nakalimutan ang password?<br>

        Mangyaring makipag-ugnayan sa Administrator.

    </p>

</div>

<div class="footer">

    ❤️ Juan for All, All for Juan.<br>

    Tulong-tulong para sa mas malusog na barangay.

    <br><br>

    © 2026 VitaVend Barangay Health System

</div>

</body>

</html>