<aside>
    <div>
        <div class="sidebar-brand">PENS</div>
        <nav>
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="kelola_materi.php" class="<?= $current_page == 'kelola_materi.php' ? 'active' : '' ?>">📚 Kelola Materi</a>
            <a href="kelola_tugas.php" class="<?= $current_page == 'kelola_tugas.php' ? 'active' : '' ?>">📝 Kelola Tugas</a>
            <a href="kelola_jadwal.php" class="<?= $current_page == 'kelola_jadwal.php' ? 'active' : '' ?>">⏱️ Kelola Jadwal</a>
            <a href="kalender.php" class="<?= $current_page == 'kalender.php' ? 'active' : '' ?>">📅 Kalender</a>

        </nav>
    </div>
    <div class="sidebar-footer">
        <a href="../../actions/auth/logout.php">Logout</a>
    </div>
</aside>