
<?php
$dashboardResult = $conn->query(
    "SELECT
        (SELECT COUNT(*) FROM stu_tbl) AS students,
        (SELECT COUNT(*) FROM teacher_tbl) AS teachers,
        (SELECT COUNT(*) FROM facuties_tbl) AS faculties,
        (SELECT COUNT(*) FROM sub_tbl) AS subjects,
        (SELECT COUNT(*) FROM stu_score_tbl) AS scores,
        (SELECT AVG(miderm) FROM stu_score_tbl) AS average_midterm,
        (SELECT AVG(final) FROM stu_score_tbl) AS average_final"
);

if ($dashboardResult === false) {
    throw new RuntimeException("Could not load dashboard statistics: " . $conn->error);
}

$dashboardStats = $dashboardResult->fetch_assoc();
$chartValues = array(
    "Studentë" => (int)$dashboardStats["students"],
    "Mësues" => (int)$dashboardStats["teachers"],
    "Fakultete" => (int)$dashboardStats["faculties"],
    "Lëndë" => (int)$dashboardStats["subjects"]
);
$chartMax = max(1, max($chartValues));
?>
<section class="dashboard">
    <div class="dashboard-hero">
        <div>
            <p class="eyebrow">PANELI QENDROR</p>
            <h1>Përshëndetje, <?php echo htmlspecialchars($_SESSION['username'] ?? 'administrator'); ?></h1>
            <p>Zgjidh një nga modulet më poshtë për të menaxhuar të dhënat akademike.</p>
        </div>
        <div class="hero-badge"><span>Edu</span><strong>Admin</strong></div>
    </div>

    <div class="dashboard-stats" aria-label="Përmbledhje e sistemit">
        <a class="stat-card" href="everyone.php?tag=view_students">
            <span class="stat-icon student-icon">S</span>
            <span><small>Studentë</small><strong><?php echo number_format((int)$dashboardStats["students"]); ?></strong></span>
        </a>
        <a class="stat-card" href="everyone.php?tag=view_teachers">
            <span class="stat-icon teacher-icon">M</span>
            <span><small>Mësues</small><strong><?php echo number_format((int)$dashboardStats["teachers"]); ?></strong></span>
        </a>
        <a class="stat-card" href="everyone.php?tag=view_faculties">
            <span class="stat-icon faculty-icon">F</span>
            <span><small>Fakultete</small><strong><?php echo number_format((int)$dashboardStats["faculties"]); ?></strong></span>
        </a>
        <a class="stat-card" href="everyone.php?tag=view_subjects">
            <span class="stat-icon subject-icon">L</span>
            <span><small>Lëndë</small><strong><?php echo number_format((int)$dashboardStats["subjects"]); ?></strong></span>
        </a>
    </div>

    <div class="dashboard-charts">
        <section class="chart-card" aria-labelledby="overview-chart-title">
            <div class="chart-heading">
                <div>
                    <p class="chart-kicker">PËRMBLEDHJE</p>
                    <h2 id="overview-chart-title">Të dhënat e institucionit</h2>
                </div>
                <span class="chart-mark" aria-hidden="true">▥</span>
            </div>
            <div class="bar-chart" role="img" aria-label="Numri i studentëve, mësuesve, fakulteteve dhe lëndëve">
                <?php foreach ($chartValues as $label => $value): ?>
                    <?php $barWidth = $value > 0 ? max(8, (int)round($value / $chartMax * 100)) : 0; ?>
                    <div class="bar-row">
                        <div class="bar-label"><span><?php echo htmlspecialchars($label); ?></span><strong><?php echo number_format($value); ?></strong></div>
                        <div class="bar-track"><span class="bar-fill" style="width: <?php echo $barWidth; ?>%"></span></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="chart-footnote">Numri aktual i regjistrimeve sipas modulit.</p>
        </section>

        <section class="chart-card score-chart-card" aria-labelledby="score-chart-title">
            <div class="chart-heading">
                <div>
                    <p class="chart-kicker">REZULTATET</p>
                    <h2 id="score-chart-title">Mesatarja e notave</h2>
                </div>
                <span class="chart-mark score-mark" aria-hidden="true">↗</span>
            </div>
            <?php if ((int)$dashboardStats["scores"] > 0): ?>
                <?php
                    $midtermAverage = (float)$dashboardStats["average_midterm"];
                    $finalAverage = (float)$dashboardStats["average_final"];
                    $scoreMax = max(1, $midtermAverage, $finalAverage);
                ?>
                <div class="bar-chart score-chart" role="img" aria-label="Mesatarja e provimit të ndërmjetëm dhe provimit final">
                    <div class="bar-row">
                        <div class="bar-label"><span>Provimi i ndërmjetëm</span><strong><?php echo number_format($midtermAverage, 1); ?></strong></div>
                        <div class="bar-track"><span class="bar-fill midterm-fill" style="width: <?php echo max(8, (int)round($midtermAverage / $scoreMax * 100)); ?>%"></span></div>
                    </div>
                    <div class="bar-row">
                        <div class="bar-label"><span>Provimi final</span><strong><?php echo number_format($finalAverage, 1); ?></strong></div>
                        <div class="bar-track"><span class="bar-fill final-fill" style="width: <?php echo max(8, (int)round($finalAverage / $scoreMax * 100)); ?>%"></span></div>
                    </div>
                </div>
                <p class="chart-footnote">Llogaritur nga <?php echo number_format((int)$dashboardStats["scores"]); ?> rezultate të regjistruara.</p>
            <?php else: ?>
                <div class="chart-empty">Nuk ka ende rezultate për t’u përmbledhur.</div>
                <p class="chart-footnote">Shto nota për të shfaqur mesataret këtu.</p>
            <?php endif; ?>
        </section>
    </div>

    <div class="dashboard-grid">
        <a class="dashboard-card" href="everyone.php?tag=view_students"><span class="card-icon">S</span><div><strong>Studentët</strong><small>Shiko dhe menaxho regjistrimet</small></div><b>→</b></a>
        <a class="dashboard-card" href="everyone.php?tag=view_teachers"><span class="card-icon">M</span><div><strong>Mësuesit</strong><small>Shiko dhe menaxho stafin</small></div><b>→</b></a>
        <a class="dashboard-card" href="everyone.php?tag=view_faculties"><span class="card-icon">F</span><div><strong>Fakultetet</strong><small>Administroni departamentet</small></div><b>→</b></a>
        <a class="dashboard-card" href="everyone.php?tag=view_subjects"><span class="card-icon">L</span><div><strong>Lëndët</strong><small>Menaxho programin mësimor</small></div><b>→</b></a>
        <a class="dashboard-card" href="everyone.php?tag=view_scores"><span class="card-icon">N</span><div><strong>Notat</strong><small>Shiko rezultatet akademike</small></div><b>→</b></a>
        <a class="dashboard-card" href="everyone.php?tag=view_location"><span class="card-icon">L</span><div><strong>Lokacionet</strong><small>Menaxho vendndodhjet</small></div><b>→</b></a>
    </div>
</section>
