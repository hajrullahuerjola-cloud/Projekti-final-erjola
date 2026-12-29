
<?php
    session_start();

    require("conection/connect.php");

    $msg = "";

    if (isset($_SESSION['user_id'])) {
        header("Location: everyone.php");
        exit();
    }

    if (isset($_POST['btn_log'])) {
        $uname = trim($_POST['unametxt'] ?? "");
        $pwd = $_POST['pwdtxt'] ?? "";

        $stmt = $conn->prepare(
            "SELECT u_id, username, password, type FROM users_tbl WHERE username = ?"
        );
        $stmt->bind_param("s", $uname);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && (password_verify($pwd, $row['password']) || hash_equals((string)$row['password'], $pwd))) {
            if (!password_verify($pwd, $row['password'])) {
                $passwordHash = password_hash($pwd, PASSWORD_DEFAULT);
                if ($passwordHash === false) {
                    throw new RuntimeException("Could not securely hash the login password.");
                }
                $updatePassword = $conn->prepare("UPDATE users_tbl SET password = ? WHERE u_id = ?");
                if ($updatePassword === false) {
                    throw new RuntimeException("Could not prepare password migration: " . $conn->error);
                }
                $updatePassword->bind_param("si", $passwordHash, $row['u_id']);
                if (!$updatePassword->execute()) {
                    $error = $updatePassword->error;
                    $updatePassword->close();
                    throw new RuntimeException("Could not migrate the login password: " . $error);
                }
                $updatePassword->close();
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['u_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_type'] = $row['type'];
            header("Location: everyone.php");
            exit();
        } else {
            $msg = "Emri i përdoruesit ose fjalëkalimi është i gabuar.";
        }
        $stmt->close();
    }
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EduAdmin | Sistemi i Menaxhimit</title>
    <link rel="stylesheet" type="text/css" href="css/login.css?v=20261229-privacy" />
</head>
<body>
    <main class="login-page">
        <section class="login-brand" aria-label="EduAdmin">
            <div class="brand-mark">EA</div>
            <p class="brand-kicker">Platforma akademike</p>
            <h1>Menaxho shkollën me qartësi.</h1>
            <p>Studentë, mësues, nota dhe fakultete — të gjitha në një vend.</p>
        </section>
        <section class="login-card-wrap">
            <div class="login-card">
                <div class="login-heading">
                    <p>Mirë se u kthyet</p>
                    <h2>Hyr në llogari</h2>
                </div>
                <form method="post" autocomplete="on">
                    <label for="username">Emri i përdoruesit</label>
                    <input id="username" type="text" name="unametxt" placeholder="p.sh. admin" value="<?php echo htmlspecialchars($_POST['unametxt'] ?? ''); ?>" required autofocus />

                    <label for="password">Fjalëkalimi</label>
                    <input id="password" type="password" name="pwdtxt" placeholder="Shkruaj fjalëkalimin" required />

                    <?php if ($msg !== ""): ?>
                        <div class="login-error" role="alert"><?php echo htmlspecialchars($msg); ?></div>
                    <?php endif; ?>

                    <button type="submit" name="btn_log" value="Sign in">Hyr në sistem <span aria-hidden="true">→</span></button>
                </form>
                <nav class="login-links" aria-label="Lidhje informuese">
                    <a class="about-link" href="AboutManagement.php">Rreth sistemit</a>
                    <a class="about-link" href="privacy.php">Politika e privatësisë</a>
                </nav>
            </div>
        </section>
    </main>
</body>
</html>
