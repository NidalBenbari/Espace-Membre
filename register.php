<?php
require_once 'pdo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $last_name = trim($_POST['last_name'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $formation_id = (int) ($_POST['course_id'] ?? 0);

    if (empty($last_name) || empty($first_name) ||
        empty($email) || empty($password) ||
        $formation_id <= 0) {

        echo '3mr les khanat kamlin';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo 'Email invalid';

    } elseif (strlen($password) < 8) {

        echo 'Password khaso 8 caractères minimum';

    } else {

        $user1 = $pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $user1->execute([$email]);

        if (!$user1->fetch()) {

            $pass = password_hash($password, PASSWORD_DEFAULT);

            $user = $pdo->prepare(
                "INSERT INTO users
                (nom, prenom, email, password, id_formation)
                VALUES (?, ?, ?, ?, ?)"
            );

            $user->execute([
                $last_name,
                $first_name,
                $email,
                $pass,
                $formation_id
            ]);

            header('Location: index.php');
            exit;

        } else {

            echo 'Dija kayn';

        }
    }
}
?>      
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, sans-serif; }
        body {
            background: #0f172a;
            color: #e2e8f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
        }
        .card {
            background: #1e293b;
            padding: 2rem;
            border-radius: 10px;
            width: 100%;
            max-width: 420px;
            border: 1px solid #334155;
        }
        h1 { font-size: 1.4rem; margin: 0 0 1.25rem; }
        .field { margin-bottom: 1rem; }
        label { display: block; font-size: 0.9rem; margin-bottom: 0.35rem; color: #cbd5e1; }
        input, select {
            width: 100%;
            padding: 0.6rem 0.75rem;
            border-radius: 6px;
            border: 1px solid #475569;
            background: #0f172a;
            color: #f8fafc;
            font-size: 0.95rem;
        }
        input.is-invalid, select.is-invalid { border-color: #ef4444; }
        .error { display: block; color: #f87171; font-size: 0.82rem; margin-top: 0.3rem; }
        button {
            width: 100%;
            padding: 0.7rem;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        button:hover { background: #1d4ed8; }
        .footer-link { text-align: center; margin-top: 1rem; font-size: 0.85rem; color: #94a3b8; }
        .footer-link a { color: #60a5fa; text-decoration: none; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Create an account</h1>

        <!-- General error message -->
        <!-- <p class="error">Error message here</p> -->

        <form method="POST" action="register.php" novalidate>
            <div class="field">
                <label for="last_name">Last name</label>
                <input type="text" id="last_name" name="last_name" value="" required>
                <!-- <span class="error">Last name error here</span> -->
            </div>

            <div class="field">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name" value="" required>
                <!-- <span class="error">First name error here</span> -->
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="" required>
                <!-- <span class="error">Email error here</span> -->
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <!-- <span class="error">Password error here</span> -->
            </div>

            <!-- Bonus: Confirm password
            <div class="field">
                <label for="password_confirm">Confirm password</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
                <span class="error">Confirm password error here</span>
            </div>
            -->

            <div class="field">
                <label for="course_id">Training</label>
                <select id="course_id" name="course_id" required>
                    <option value="">-- Choose a course --</option>
        <option value="1">Développement web</option>
        <option value="2">Design graphique</option>
        <option value="3">Data</option>
        <option value="4">Cybersécurité</option>
                    <!-- Populate options from your database here -->
                </select>
                <!-- <span class="error">Course error here</span> -->
            </div>

            <button type="submit">Sign up</button>
        </form>

        <p class="footer-link">
            Already have an account? <a href="login.php">Log in</a>
        </p>
    </main>
</body>
</html>