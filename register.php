
<?php
require 'koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Registrasi sukses! Silakan login.');
            window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blue Soda - Register</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            min-height: 100vh;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #0077ff,
                    #00bfff,
                    #70e7ff,
                    #ffffff
                );

            position: relative;
        }


        /* =========================
           BACKGROUND
        ========================= */

        .background {

            position: fixed;

            inset: 0;

            overflow: hidden;

            z-index: 0;
        }


        /* GELEMBUNG */

        .bubble {

            position: absolute;

            border-radius: 50%;

            background:
                radial-gradient(
                    circle at 30% 25%,
                    rgba(255,255,255,0.8),
                    rgba(255,255,255,0.18) 40%,
                    rgba(0,140,255,0.15)
                );

            box-shadow:
                0 10px 40px
                rgba(0,120,255,0.25);

            backdrop-filter:
                blur(5px);

            animation:
                floating 9s ease-in-out infinite;
        }


        .bubble:nth-child(1) {

            width: 250px;
            height: 250px;

            left: -70px;
            top: 5%;

            animation-duration: 11s;
        }


        .bubble:nth-child(2) {

            width: 150px;
            height: 150px;

            right: 10%;
            top: -40px;

            animation-duration: 8s;

            animation-delay: -2s;
        }


        .bubble:nth-child(3) {

            width: 320px;
            height: 320px;

            right: -120px;
            bottom: -100px;

            animation-duration: 13s;

            animation-delay: -5s;
        }


        .bubble:nth-child(4) {

            width: 90px;
            height: 90px;

            left: 20%;
            bottom: 12%;

            animation-duration: 7s;

            animation-delay: -3s;
        }


        .bubble:nth-child(5) {

            width: 120px;
            height: 120px;

            left: 55%;
            top: 15%;

            animation-duration: 10s;

            animation-delay: -6s;
        }


        @keyframes floating {

            0% {

                transform:
                    translate(0, 0)
                    scale(1);
            }

            50% {

                transform:
                    translate(35px, -45px)
                    scale(1.08);
            }

            100% {

                transform:
                    translate(0, 0)
                    scale(1);
            }

        }


        /* =========================
           LIQUID
        ========================= */

        .liquid {

            position: absolute;

            width: 850px;
            height: 850px;

            border-radius: 45%;

            background:
                linear-gradient(
                    135deg,
                    rgba(255,255,255,0.3),
                    rgba(0,130,255,0.22)
                );

            right: -330px;
            bottom: -500px;

            filter: blur(4px);

            animation:
                liquidRotate 15s linear infinite;
        }


        .liquid.two {

            width: 650px;
            height: 650px;

            right: -190px;
            bottom: -390px;

            opacity: 0.55;

            animation-duration: 20s;

            animation-direction: reverse;
        }


        @keyframes liquidRotate {

            from {

                transform:
                    rotate(0deg);
            }

            to {

                transform:
                    rotate(360deg);
            }

        }


        /* =========================
           REGISTER CONTAINER
        ========================= */

        .register-container {

            position: relative;

            z-index: 5;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 20px;
        }


        /* =========================
           REGISTER CARD
        ========================= */

        .register-card {

            width: 400px;

            max-width: 100%;

            padding: 38px;

            border-radius: 24px;

            background:
                rgba(255,255,255,0.88);

            backdrop-filter:
                blur(18px);

            -webkit-backdrop-filter:
                blur(18px);

            border:
                1px solid
                rgba(255,255,255,0.95);

            box-shadow:

                0 25px 70px
                rgba(0,90,220,0.28),

                inset
                0 1px 0
                rgba(255,255,255,1);

            animation:
                cardAppear 0.7s ease;
        }


        @keyframes cardAppear {

            from {

                opacity: 0;

                transform:
                    translateY(30px)
                    scale(0.96);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);
            }

        }


        /* =========================
           LOGO
        ========================= */

        .logo {

            width: 65px;
            height: 65px;

            margin:
                0 auto 18px;

            border-radius: 18px;

            display: flex;

            justify-content: center;

            align-items: center;

            background:
                linear-gradient(
                    135deg,
                    #00b7ff,
                    #006cff
                );

            box-shadow:
                0 8px 22px
                rgba(0,120,255,0.3);
        }


        .logo::before {

            content: "";

            width: 27px;
            height: 27px;

            border-radius: 50%;

            background: white;

            box-shadow:
                10px -6px 0
                rgba(255,255,255,0.5);
        }


        /* =========================
           TITLE
        ========================= */

        h1 {

            margin: 0;

            text-align: center;

            color: #0878d5;

            font-size: 30px;

            letter-spacing: -0.5px;
        }


        .subtitle {

            margin:
                7px 0 30px;

            text-align: center;

            color: #6b91aa;

            font-size: 14px;
        }


        /* =========================
           INPUT
        ========================= */

        .input-group {

            margin-bottom: 18px;
        }


        .input-group label {

            display: block;

            margin-bottom: 7px;

            color: #32637e;

            font-size: 13px;

            font-weight: bold;
        }


        .input-box {

            position: relative;
        }


        .input-box input {

            width: 100%;

            height: 50px;

            padding:
                0 15px;

            border:
                2px solid #d7edf9;

            border-radius: 12px;

            outline: none;

            background:
                rgba(246,252,255,0.95);

            color: #24516b;

            font-size: 15px;

            transition:
                0.2s;
        }


        .input-box input:focus {

            background: white;

            border-color:
                #13a7ff;

            box-shadow:
                0 0 0 4px
                rgba(19,167,255,0.12);
        }


        /* =========================
           PASSWORD BUTTON
        ========================= */

        .password-toggle {

            position: absolute;

            right: 7px;

            top: 50%;

            transform:
                translateY(-50%);

            width: 38px;
            height: 38px;

            border: none;

            background:
                transparent;

            cursor: pointer;

            color: #71a3bd;

            display: flex;

            justify-content: center;

            align-items: center;
        }


        .password-toggle:hover {

            color:
                #008cff;
        }


        .password-toggle svg {

            width: 21px;
            height: 21px;
        }


        .eye-open {

            display: none;
        }


        .password-toggle.showing
        .eye-closed {

            display: none;
        }


        .password-toggle.showing
        .eye-open {

            display: block;
        }


        /* =========================
           REGISTER BUTTON
        ========================= */

        .register-button {

            width: 100%;

            height: 52px;

            margin-top: 5px;

            border:
                2px solid #0565bd;

            border-radius: 12px;

            background:
                linear-gradient(
                    180deg,
                    #20b5ff,
                    #087ef3
                );

            color: white;

            font-size: 15px;

            font-weight: bold;

            letter-spacing: 0.7px;

            cursor: pointer;

            box-shadow:

                0 5px 0 #055cac,

                0 10px 22px
                rgba(0,120,255,0.25);

            transition:
                transform 0.08s,
                box-shadow 0.08s,
                filter 0.2s;
        }


        .register-button:hover {

            filter:
                brightness(1.08);
        }


        .register-button:active {

            transform:
                translateY(4px);

            box-shadow:

                0 1px 0 #055cac,

                0 5px 10px
                rgba(0,120,255,0.2);
        }


        /* =========================
           LOGIN LINK
        ========================= */

        .login-link {

            margin-top: 22px;

            text-align: center;

            color: #7895a7;

            font-size: 14px;
        }


        .login-link a {

            color: #087ff1;

            font-weight: bold;

            text-decoration: none;
        }


        .login-link a:hover {

            text-decoration: underline;
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 480px) {

            .register-card {

                padding:
                    30px 22px;

                border-radius:
                    20px;
            }


            h1 {

                font-size:
                    26px;
            }

        }

    </style>

</head>


<body>


<!-- BACKGROUND -->

<div class="background">

    <div class="bubble"></div>

    <div class="bubble"></div>

    <div class="bubble"></div>

    <div class="bubble"></div>

    <div class="bubble"></div>

    <div class="liquid"></div>

    <div class="liquid two"></div>

</div>


<!-- REGISTER -->

<div class="register-container">

    <div class="register-card">


        <div class="logo"></div>


        <h1>
            Create Account
        </h1>


        <p class="subtitle">
            Join us and get started
        </p>


        <form method="POST">


            <!-- USERNAME -->

            <div class="input-group">

                <label for="username">
                    Username
                </label>

                <div class="input-box">

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Create your username"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>


            <!-- PASSWORD -->

            <div class="input-group">

                <label for="password">
                    Password
                </label>

                <div class="input-box">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create your password"
                        autocomplete="new-password"
                        required
                    >


                    <button
                        type="button"
                        class="password-toggle"
                        id="passwordToggle"
                    >

                        <!-- PASSWORD HIDDEN -->

                        <svg
                            class="eye-closed"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <path d="M3 3l18 18"></path>

                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>

                            <path d="M9.9 4.2A10.8 10.8 0 0 1 12 4c5 0 9 4 10 8a10.9 10.9 0 0 1-3.1 5.1"></path>

                            <path d="M6.2 6.2C4.5 7.4 3.3 9.2 2 12c1 4 5 8 10 8 1.1 0 2.1-.2 3-.5"></path>

                        </svg>


                        <!-- PASSWORD VISIBLE -->

                        <svg
                            class="eye-open"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <path
                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"
                            ></path>

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                            ></circle>

                        </svg>

                    </button>

                </div>

            </div>


            <!-- REGISTER -->

            <button
                type="submit"
                name="register"
                class="register-button"
            >
                CREATE ACCOUNT
            </button>


        </form>


        <!-- LOGIN -->

        <div class="login-link">

            Already have an account?

            <a href="login.php">
                Sign in
            </a>

        </div>


    </div>

</div>


<script>

    const password =
        document.getElementById("password");

    const passwordToggle =
        document.getElementById("passwordToggle");


    passwordToggle.addEventListener(
        "click",
        function() {

            if (password.type === "password") {

                password.type = "text";

                passwordToggle.classList.add(
                    "showing"
                );

            } else {

                password.type = "password";

                passwordToggle.classList.remove(
                    "showing"
                );

            }

        }
    );

</script>


</body>

</html>

