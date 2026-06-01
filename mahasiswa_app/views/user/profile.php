<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$id = $_SESSION['user']['id'];

// Query lengkap mengambil data diri dan foto profile
$stmt = $pdo->prepare("SELECT id, username, nama, foto_profile, alamat, tempat_lahir, tanggal_lahir, no_telepon FROM users WHERE id = ?");
$stmt->execute([$id]);
$data_user = $stmt->fetch();
?>
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>

    <main class="main-content">
        <h2>Profile User</h2>
        
        <div class="profile-card-container" style="display: flex; gap: 2rem; align-items: flex-start;">
            
            <div class="profile-info-table" style="flex: 1;">
                <div class="info-row">
                    <div class="info-label">NRP</div>
                    <div class="info-value nrp-highlight"><?= htmlspecialchars($data_user['username'] ?? '') ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value"><?= htmlspecialchars($data_user['nama'] ?? '') ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Alamat</div>
                    <div class="info-value"><?= htmlspecialchars($data_user['alamat'] ?? 'Belum diisi') ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tempat & Tanggal Lahir</div>
                    <div class="info-value">
                        <?php 
                            if (!empty($data_user['tempat_lahir']) && !empty($data_user['tanggal_lahir'])) {
                                $tempat = htmlspecialchars($data_user['tempat_lahir']);
                                $tgl = date('d M Y', strtotime($data_user['tanggal_lahir']));
                                echo "$tempat, $tgl";
                            } else {
                                echo "Belum diisi";
                            }
                        ?>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value"><?= htmlspecialchars($data_user['no_telepon'] ?? 'Belum diisi') ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Alamat Email</div>
                    <div class="info-value"><?= htmlspecialchars($data_user['username'] ?? '') ?>@student.pens.ac.id</div>
                </div>
            </div>

            <div class="profile-avatar-zone" style="width: 240px; display: flex; flex-direction: column; align-items: center;">
                <form action="../../actions/user/profile_upload_foto.php" method="POST" enctype="multipart/form-data" style="width:100%; display:flex; flex-direction:column; align-items:center;">
                    
                    <div class="avatar-frame" style="width: 150px; height: 150px; border-radius: 16px; overflow: hidden; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; border: 1px solid var(--border);">
                        <?php if (!empty($data_user['foto_profile']) && file_exists('../../file_foto/' . $data_user['foto_profile'])): ?>
                            <img src="../../file_foto/<?= $data_user['foto_profile'] ?>?v=<?= time() ?>" alt="Foto Profile" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <svg fill="#cbd5e1" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 80px; height: 80px;">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        <?php endif; ?>
                    </div>
                    
                    <div class="status-badge" style="margin-bottom: 15px; font-size: 0.85rem; color: #64748b;">Status: <span style="color: var(--primary); font-weight:700;">Mahasiswa Aktif</span></div>
                    
                    <input type="file" name="foto" id="file-avatar" accept=".jpg,.jpeg,.png" style="display:none;" onchange="this.form.submit()">
                    <label for="file-avatar" class="btn-change-photo" style="text-align:center; display:inline-block; cursor:pointer; background: #f1f5f9; padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; color: #334155; border: 1px solid #cbd5e1; transition: all 0.2s;">Ubah Foto</label>
                    <input type="hidden" name="upload_foto" value="1">
                </form>

                <?php if(isset($_GET['status'])): ?>
                    <div style="margin-top:10px; font-size:0.8rem; font-weight:600;">
                        <?php
                        if($_GET['status']=='format_salah') echo "<span style='color:#ef4444;'>❌ Format harus JPG/PNG!</span>";
                        if($_GET['status']=='ukuran_kebesaran') echo "<span style='color:#ef4444;'>❌ Ukuran file maksimal 2MB!</span>";
                        ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>