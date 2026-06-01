<aside>
    <div>
        <div class="sidebar-brand">PENS</div>
        <nav>
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="profile.php" class="<?= $current_page == 'profile.php' ? 'active' : '' ?>">👤 Profile User</a>
            <a href="matakuliah.php" class="<?= ($current_page == 'matakuliah.php' || $current_page == 'materi.php') ? 'active' : '' ?>">📖 Mata Kuliah</a>
            <a href="tugas_all.php" class="<?= ($current_page == 'tugas_all.php' || $current_page == 'tugas_detail.php') ? 'active' : '' ?>">📝 Tugas Kuliah</a>
            <a href="kalender.php" class="<?= $current_page == 'kalender.php' ? 'active' : '' ?>">📅 Kalender</a>
        </nav>
    </div>
    <div class="sidebar-footer">
        <a href="../../actions/auth/logout.php">Logout</a>
    </div>
</aside>