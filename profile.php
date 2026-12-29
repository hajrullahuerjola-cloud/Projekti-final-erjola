<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'creator') {
    header("Location: index.php");
    exit();
}

if (!isset($conn)) {
    require_once __DIR__ . "/conection/connect.php";
}

$userId = (int)$_SESSION['user_id'];
$profileError = "";
$profileName = $_SESSION['username'];
$profilePassword = "";

$stmt = $conn->prepare("SELECT username, password FROM users_tbl WHERE u_id = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$profileResult = $stmt->get_result();
$profileUser = $profileResult->fetch_assoc();
$stmt->close();

if (!$profileUser) {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['profile_csrf'])) {
    $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
}

if (isset($_GET['updated'])) {
    $profileMessage = "Profili u përditësua me sukses.";
} else {
    $profileMessage = "";
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $profileName = trim($_POST['username'] ?? "");
    $currentPassword = $_POST['current_password'] ?? "";
    $newPassword = $_POST['new_password'] ?? "";
    $confirmPassword = $_POST['confirm_password'] ?? "";
    $postedToken = $_POST['csrf_token'] ?? "";

    if (!hash_equals($_SESSION['profile_csrf'], $postedToken)) {
        $profileError = "Kërkesa nuk u verifikua. Rifresko faqen dhe provo përsëri.";
    } elseif ($profileName === "") {
        $profileError = "Emri i përdoruesit nuk mund të jetë bosh.";
    } elseif ((function_exists("mb_strlen") ? mb_strlen($profileName, "UTF-8") : strlen($profileName)) > 50) {
        $profileError = "Emri i përdoruesit duhet të jetë deri në 50 karaktere.";
    } elseif ($currentPassword === "") {
        $profileError = "Shkruaj fjalëkalimin aktual për të ruajtur ndryshimet.";
    } elseif (
        !password_verify($currentPassword, $profileUser['password']) &&
        !hash_equals((string)$profileUser['password'], $currentPassword)
    ) {
        $profileError = "Fjalëkalimi aktual nuk është i saktë.";
    } elseif ($newPassword !== "" && strlen($newPassword) < 8) {
        $profileError = "Fjalëkalimi i ri duhet të ketë të paktën 8 karaktere.";
    } elseif (strlen($newPassword) > 72) {
        $profileError = "Fjalëkalimi i ri nuk mund të jetë më i gjatë se 72 bajte.";
    } elseif ($newPassword !== "" && $newPassword !== $confirmPassword) {
        $profileError = "Fjalëkalimet e reja nuk përputhen.";
    } else {
        $checkUsername = $conn->prepare(
            "SELECT u_id FROM users_tbl WHERE username = ? AND u_id <> ? LIMIT 1"
        );
        $checkUsername->bind_param("si", $profileName, $userId);
        $checkUsername->execute();
        $usernameTaken = $checkUsername->get_result()->num_rows > 0;
        $checkUsername->close();

        if ($usernameTaken) {
            $profileError = "Ky emër përdoruesi është në përdorim.";
        } else {
            $passwordToSave = $newPassword !== ""
                ? $newPassword
                : $currentPassword;
            $passwordHash = password_hash($passwordToSave, PASSWORD_DEFAULT);

            if ($passwordHash === false) {
                throw new RuntimeException("Could not securely hash the profile password.");
            }

            $updateProfile = $conn->prepare(
                "UPDATE users_tbl SET username = ?, password = ? WHERE u_id = ?"
            );
            $updateProfile->bind_param("ssi", $profileName, $passwordHash, $userId);
            $updateProfile->execute();
            $updateProfile->close();

            $_SESSION['username'] = $profileName;
            $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
            header("Location: everyone.php?tag=profile&updated=1");
            exit();
        }
    }
}
?>

<section class="profile-page">
    <div class="profile-heading">
        <div>
            <p class="chart-kicker">LLOGARIA ADMINISTRATIVE</p>
            <h1>Profili im</h1>
            <p>Përditëso emrin e përdoruesit ose fjalëkalimin.</p>
        </div>
        <div class="profile-avatar" aria-hidden="true"><?php echo htmlspecialchars(strtoupper(substr($profileName, 0, 1))); ?></div>
    </div>

    <div class="profile-card">
        <?php if ($profileMessage !== ""): ?>
            <div class="profile-notice success" role="status"><?php echo htmlspecialchars($profileMessage); ?></div>
        <?php endif; ?>
        <?php if ($profileError !== ""): ?>
            <div class="profile-notice error" role="alert"><?php echo htmlspecialchars($profileError); ?></div>
        <?php endif; ?>

        <form method="post" class="profile-form" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['profile_csrf']); ?>" />

            <div class="profile-field">
                <label for="profile-username">Emri i përdoruesit</label>
                <input id="profile-username" type="text" name="username" maxlength="50" value="<?php echo htmlspecialchars($profileName); ?>" required />
            </div>

            <div class="profile-divider">
                <strong>Ndrysho fjalëkalimin</strong>
                <span>Lëre fjalëkalimin e ri bosh nëse nuk dëshiron ta ndryshosh.</span>
            </div>

            <div class="profile-field">
                <label for="current-password">Fjalëkalimi aktual</label>
                <input id="current-password" type="password" name="current_password" autocomplete="current-password" required />
            </div>

            <div class="profile-password-grid">
                <div class="profile-field">
                    <label for="new-password">Fjalëkalimi i ri</label>
                    <input id="new-password" type="password" name="new_password" minlength="8" maxlength="72" autocomplete="new-password" />
                </div>
                <div class="profile-field">
                    <label for="confirm-password">Konfirmo fjalëkalimin e ri</label>
                    <input id="confirm-password" type="password" name="confirm_password" minlength="8" maxlength="72" autocomplete="new-password" />
                </div>
            </div>

            <div class="profile-actions">
                <button type="submit">Ruaj ndryshimet</button>
                <a href="everyone.php">Anulo</a>
            </div>
        </form>
    </div>
</section>
