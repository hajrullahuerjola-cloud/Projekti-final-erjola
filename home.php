
<section class="dashboard">
    <div class="dashboard-hero">
        <div>
            <p class="eyebrow">PANELI QENDROR</p>
            <h1>Përshëndetje, <?php echo htmlspecialchars($_SESSION['username'] ?? 'administrator'); ?></h1>
            <p>Zgjidh një nga modulet më poshtë për të menaxhuar të dhënat akademike.</p>
        </div>
        <div class="hero-badge"><span>Edu</span><strong>Admin</strong></div>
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
