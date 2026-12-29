
<?php
    session_start();

    require("conection/connect.php");

    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }

    $tag = "";

    if (isset($_GET['tag'])) {
        $tag = $_GET['tag'];
    }
?>

<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>EduAdmin | Paneli i Menaxhimit</title>
<link rel="stylesheet" type="text/css" href="css/home.css?v=20261229-notifications" />
</head>
<body>
    <header class="app-header">
        <a class="app-brand" href="everyone.php">
            <span class="brand-mark small">EA</span>
            <span><strong>EduAdmin</strong><small>Panel menaxhimi</small></span>
        </a>
        <div class="header-actions">
            <span class="user-chip"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <?php if (($_SESSION['user_type'] ?? '') === 'creator'): ?>
                <a href="everyone.php?tag=profile" class="profile-btn">Profili</a>
            <?php endif; ?>
            <a href="logout.php" class="logout-btn">Dil</a>
        </div>
    </header>

    <nav class="app-nav" aria-label="Menytë kryesore">
        <?php include './drop_down_menu.php'; ?>
    </nav>

    <main class="app-main">
        <div class="content-card">

            <?php

            switch ($tag) {

                case "":
                case "home":
                    include("home.php");
                    break;

                case "profile":
                    include("profile.php");
                    break;

                case "student_entry":
                    include("Students_Entry.php");
                    break;

                case "teachers_entry":
                    include("Teachers_Entry.php");
                    break;

                case "score_entry":
                    include("Score_Entry.php");
                    break;

                case "subject_entry":
                    include("Subject_Entry.php");
                    break;

                case "faculties_entry":
                    include("Faculties_Entry.php");
                    break;

                case "susers_entry":
                    include("Users_Entry.php");
                    break;

                case "view_students":
                    include("View_Students.php");
                    break;

                case "view_teachers":
                    include("View_Teachers.php");
                    break;

                case "view_subjects":
                    include("View_Subjects.php");
                    break;

                case "view_scores":
                    include("View_Scores.php");
                    break;

                case "view_users":
                    include("View_Users.php");
                    break;

                case "view_faculties":
                    include("View_Faculties.php");
                    break;

                case "location_entry":
                    include("Location_Entry.php");
                    break;

                case "artical_entry":
                    include("Artical_Entry.php");
                    break;

                case "test_score":
                    include("test_Scores.php");
                    break;

                case "view_location":
                    include("View_location.php");
                    break;

                case "view_artical":
                    include("View_Articaly.php");
                    break;

                case "attendance_entry":
                    include("attendance_entry.php");
                    break;

                default:
                    include("home.php");
                    break;

            }

            ?>

        </div>
    </main>

    <footer class="app-footer">
        <span>EduAdmin © <?php echo date("Y"); ?></span>
        <div class="footer-links">
            <a href="privacy.php">Privatësia</a>
            <a href="AboutManagement.php">Rreth sistemit</a>
        </div>
    </footer>

    <?php if (!empty($_SESSION['flash_notice'])): ?>
        <div class="notice-toast" role="status" aria-live="polite">
            <span class="notice-icon" aria-hidden="true">✓</span>
            <span><?php echo htmlspecialchars($_SESSION['flash_notice']); ?></span>
            <button type="button" class="notice-close" aria-label="Mbyll njoftimin">×</button>
        </div>
        <?php unset($_SESSION['flash_notice']); ?>
    <?php endif; ?>

    <script>
        document.addEventListener("click", function (event) {
            var deleteLink = event.target.closest('a[href*="opr=del"]');
            if (deleteLink && !window.confirm("A dëshironi ta fshini këtë regjistrim? Ky veprim nuk mund të zhbëhet.")) {
                event.preventDefault();
                return;
            }

            var closeButton = event.target.closest(".notice-close");
            if (closeButton) {
                var toast = closeButton.closest(".notice-toast");
                if (toast) {
                    toast.remove();
                }
            }
        });

        window.setTimeout(function () {
            var toast = document.querySelector(".notice-toast");
            if (toast) {
                toast.classList.add("notice-toast-hidden");
            }
        }, 5000);
    </script>
</body>
</html>
