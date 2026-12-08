
<?php

require_once __DIR__ . "/config/database.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Proses login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    cek_csrf();

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $error = "Username dan password wajib diisi.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, nama, username, password
             FROM users
             WHERE username = ?"
        );

        if (!$stmt) {
            die("Kesalahan database: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama"] = $user["nama"];
            $_SESSION["username"] = $user["username"];

            header("Location: index.php");
            exit;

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIMASET</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: linear-gradient(135deg, #172b4d, #315b8e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }

        .login-title {
            color: #172b4d;
            font-weight: bold;
        }

        .btn-login {
            background: #172b4d;
            color: white;
            width: 100%;
            padding: 12px;
        }

        .btn-login:hover {
            background: #315b8e;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="login-title">SIMASET</h2>
        <p class="text-muted">
            Sistem Informasi Manajemen Aset
        </p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <div class="mb-3">
            <label class="form-label">Username</label>

            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Masukkan username"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login">
            Login
        </button>

    </form>

    <div class="text-center mt-4">
        <small class="text-muted">
            © 2026 SIMASET
        </small>
    </div>

</div>

</body>
</html>
