<?php
require_once "config.php";

if (
    isset($_SESSION["login"]) &&
    $_SESSION["login"] === true &&
    isset($_SESSION["role"]) &&
    $_SESSION["role"] === "admin"
) {
    header("Location: admin/dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $error = "Username dan password wajib diisi.";

    } else {

        $stmt = $conn->prepare("
            SELECT id, username, password, role
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (
                password_verify($password, $user["password"]) &&
                $user["role"] === "admin"
            ) {

                $_SESSION["login"] = true;
                $_SESSION["role"] = "admin";
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];

                header("Location: admin/dashboard.php");
                exit;

            } else {

                $error = "Username atau password salah.";

            }

        } else {

            $error = "Username atau password salah.";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login Admin - Masjid Raya Desa Bunga Tanjung</title>


    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;

            font-family: 'Poppins', sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #073b2a 0%,
                    #07553b 50%,
                    #0b7652 100%
                );

            position: relative;

            overflow: hidden;
        }


        /* ==========================
           ORNAMEN BACKGROUND
        ========================== */

        body::before {

            content: "☾";

            position: absolute;

            left: -60px;

            top: -80px;

            font-size: 300px;

            color: rgba(255,255,255,.035);

            transform: rotate(-20deg);
        }


        body::after {

            content: "✦";

            position: absolute;

            right: -60px;

            bottom: -130px;

            font-size: 300px;

            color: rgba(212,175,55,.07);
        }


        /* ==========================
           LOGIN CARD
        ========================== */

        .login-box {

            position: relative;

            z-index: 5;

            width: 100%;

            max-width: 430px;

            background: rgba(255,255,255,.98);

            border-radius: 24px;

            padding: 38px;

            box-shadow:
                0 25px 60px rgba(0,0,0,.25);

            border-top: 4px solid #d4af37;
        }


        /* ==========================
           LOGO
        ========================== */

        .logo {

            width: 78px;

            height: 78px;

            margin: 0 auto 18px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #f8f2df;

            border: 1px solid #ead99d;

            color: #a48218;

            font-size: 34px;

            box-shadow:
                0 5px 15px rgba(164,130,24,.12);
        }


        /* ==========================
           TITLE
        ========================== */

        h1 {

            text-align: center;

            color: #07553b;

            font-family: 'Amiri', serif;

            font-size: 30px;

            font-weight: 700;

            margin-bottom: 4px;
        }


        .subtitle {

            text-align: center;

            color: #89958f;

            font-size: 12px;

            margin-bottom: 28px;
        }


        .gold-line {

            width: 55px;

            height: 3px;

            background: #d4af37;

            border-radius: 10px;

            margin: 0 auto 25px;
        }


        /* ==========================
           ERROR
        ========================== */

        .error {

            display: flex;

            align-items: center;

            gap: 10px;

            background: #fff1f1;

            border: 1px solid #f3d0d0;

            color: #b44949;

            padding: 12px 14px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 12px;
        }


        .error i {

            font-size: 16px;
        }


        /* ==========================
           FORM
        ========================== */

        .form-group {

            margin-bottom: 18px;
        }


        label {

            display: block;

            margin-bottom: 7px;

            color: #405049;

            font-size: 12px;

            font-weight: 600;
        }


        .input-wrapper {

            position: relative;
        }


        .input-icon {

            position: absolute;

            left: 14px;

            top: 50%;

            transform: translateY(-50%);

            color: #91a099;

            font-size: 14px;

            pointer-events: none;
        }


        input {

            width: 100%;

            height: 46px;

            padding: 0 42px;

            border: 1px solid #dfe5e1;

            border-radius: 10px;

            background: #fbfcfb;

            color: #27352e;

            font-family: 'Poppins', sans-serif;

            font-size: 12px;

            outline: none;

            transition: .25s;
        }


        input::placeholder {

            color: #aab3ae;
        }


        input:focus {

            background: white;

            border-color: #0b7652;

            box-shadow:
                0 0 0 3px rgba(11,118,82,.10);
        }


        /* ==========================
           PASSWORD TOGGLE
        ========================== */

        .password-toggle {

            position: absolute;

            right: 14px;

            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #9aa49f;

            cursor: pointer;

            padding: 3px;

            font-size: 13px;
        }


        .password-toggle:hover {

            color: #07553b;
        }


        /* ==========================
           LOGIN BUTTON
        ========================== */

        .login-button {

            width: 100%;

            height: 47px;

            border: none;

            border-radius: 10px;

            background:
                linear-gradient(
                    135deg,
                    #07553b,
                    #0b7652
                );

            color: white;

            font-family: 'Poppins', sans-serif;

            font-size: 13px;

            font-weight: 600;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            transition: .3s;

            box-shadow:
                0 6px 15px rgba(7,85,59,.18);
        }


        .login-button:hover {

            transform: translateY(-2px);

            box-shadow:
                0 9px 20px rgba(7,85,59,.25);
        }


        /* ==========================
           BACK
        ========================== */

        .back {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            margin-top: 22px;

            color: #6f7c75;

            text-decoration: none;

            font-size: 11px;

            transition: .25s;
        }


        .back:hover {

            color: #07553b;
        }


        /* ==========================
           FOOTER
        ========================== */

        .footer {

            text-align: center;

            margin-top: 25px;

            padding-top: 18px;

            border-top: 1px solid #edf0ed;

            color: #a0aaa5;

            font-size: 9px;

            line-height: 1.8;
        }


        .footer i {

            color: #d4af37;

            margin-right: 4px;
        }


        .footer strong {

            color: #07553b;

            font-weight: 600;
        }


        /* ==========================
           MOBILE
        ========================== */

        @media (max-width: 480px) {

            body {

                padding: 18px;
            }


            .login-box {

                padding: 30px 22px;

                border-radius: 20px;
            }


            h1 {

                font-size: 27px;
            }


            .logo {

                width: 70px;

                height: 70px;

                font-size: 30px;
            }

        }

    </style>

</head>


<body>


<div class="login-box">


    <!-- LOGO -->

    <div class="logo">

        <i class="fas fa-mosque"></i>

    </div>


    <!-- TITLE -->

    <h1>
        Admin Masjid
    </h1>


    <p class="subtitle">

        Masjid Raya Desa Bunga Tanjung

    </p>


    <div class="gold-line"></div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="error">

            <i class="fas fa-circle-exclamation"></i>

            <span>
                <?= htmlspecialchars($error); ?>
            </span>

        </div>

    <?php endif; ?>


    <!-- FORM -->

    <form method="POST">


        <!-- USERNAME -->

        <div class="form-group">

            <label for="username">

                Username

            </label>


            <div class="input-wrapper">

                <i class="fas fa-user input-icon"></i>


                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                >

            </div>

        </div>


        <!-- PASSWORD -->

        <div class="form-group">

            <label for="password">

                Password

            </label>


            <div class="input-wrapper">

                <i class="fas fa-lock input-icon"></i>


                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >


                <button
                    type="button"
                    class="password-toggle"
                    onclick="togglePassword()"
                    aria-label="Tampilkan password"
                >

                    <i
                        class="fas fa-eye"
                        id="eyeIcon"
                    ></i>

                </button>

            </div>

        </div>


        <!-- LOGIN -->

        <button
            type="submit"
            class="login-button"
        >

            <i class="fas fa-right-to-bracket"></i>

            Masuk sebagai Admin

        </button>


    </form>


    <!-- BACK -->

    <a
        href="index.php"
        class="back"
    >

        <i class="fas fa-arrow-left"></i>

        Kembali ke halaman utama

    </a>


    <!-- FOOTER -->

    <div class="footer">

        <div>

            <i class="fas fa-mosque"></i>

            Sistem Informasi Keuangan Masjid

        </div>

        <div>

            Developed by
            <strong>Ebin Diarta Pratama</strong>

        </div>

    </div>


</div>


<script>

function togglePassword() {

    const password = document.getElementById("password");

    const icon = document.getElementById("eyeIcon");


    if (password.type === "password") {

        password.type = "text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");

    }

}

</script>


</body>

</html>