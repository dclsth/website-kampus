<aside>
    <div>
        <div class="sidebar-brand">PENS</div>
        <nav>
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="mahasiswa.php" class="<?= ($current_page == 'mahasiswa.php' || $current_page == 'mahasiswa_edit_form.php') ? 'active' : '' ?>">👥 Data Mahasiswa</a>
            <a href="kelas.php" class="<?= $current_page == 'kelas.php' ? 'active' : '' ?>">🏫 Kelola Kelas</a>
            <a href="kalender.php" class="<?= $current_page == 'kalender.php' ? 'active' : '' ?>">📅 Kalender</a>
        </nav>
    </div>
    <div class="sidebar-footer">
        <a href="../../actions/auth/logout.php">Logout</a>
    </div>
</aside>