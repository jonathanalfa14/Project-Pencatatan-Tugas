<?php
include 'koneksi.php'; ?><?php
session_start();
// Pengecekan apakah user sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php?pesan=belum-login');
    exit;
}
include 'koneksi.php'; // koneksi.php Anda
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pencatat Tugas Kuliah</title>
  <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<header>
  <div class="header-content">
    <a href="https://sim.unipma.ac.id/gate/menu#admin" target="_blank">
      <img src="assets/img/Unipma.png" alt="Logo" class="logo" />
    </a>
    <h1 class="logo-name">Tugas Kuliah UNIPMA</h1>
    <div class="menu-icon" id="menu-icon"><i class="bx bx-menu"></i></div>
    <nav class="navbar" id="navbar">
      <a href="https://instagram.com/jonathanalfa.itdev/" target="_blank">Instagram</a>
      <a href="https://github.com/jonathanalfa14" target="_blank">GitHub</a>
      <a href="http://linkedin.com/in/jonathan-alfa-grace-juliantio-b8693b2a1" target="_blank">LinkedIn</a>
      <a href="auth.php?action=logout" style="color: white; background-color: #dc3545; padding: 8px 15px; border-radius: 4px;">
    <i class="bx bx-log-out"></i> Logout
  </a>
    </nav>
  </div>
</header>

<div class="container">
  <?php if (isset($_GET['pesan'])): ?>
  <?php
    $msg = '';
    $color = '';
    switch ($_GET['pesan']) {
      case 'berhasil':
        $msg = '✅ Tugas berhasil ditambahkan!';
        $color = 'green';
        break;
      case 'hapus':
        $msg = '🗑️ Tugas berhasil dihapus!';
        $color = 'orange';
        break;
      case 'gagal':
        $msg = '❌ Gagal menambahkan tugas.';
        $color = 'red';
        break;
      case 'gagalhapus':
        $msg = '❌ Gagal menghapus tugas.';
        $color = 'red';
        break;
      case 'login-sukses': // TAMBAHAN
        $msg = '👋Hai, Selamat Datang ' . htmlspecialchars($_SESSION['username']) . '!';
        $color = '#28a745'; // Hijau tua untuk login sukses
        break;
    }
  ?>
  <div style="padding: 10px; margin-bottom: 10px; color: white; font-weight: bold; background-color: <?= $color ?>;">
    <?= $msg ?>
  </div>
<?php endif; ?>
  <h2>Pencatat Tugas Kuliah</h2>
  <div class="form-table-wrapper">
    <form method="POST" action="tambah.php" id="task-form">
      <div class="form-group">
        <label for="subject">Nama Mata Kuliah</label>
        <input type="text" name="subject" required>
      </div>
      <div class="form-group">
        <label for="task">Tugas</label>
        <input type="text" name="task" required>
      </div>
      <div class="form-group">
        <label for="due_date">Tanggal Pengumpulan</label>
        <input type="date" name="due_date" required>
      </div>
      <div class="form-group">
        <label>Status Tugas</label>
        <select name="status" required class="status-select">
          <option value="selesai">✅ Selesai</option>
          <option value="belum-selesai">⏳ Belum Selesai</option>
        </select>
      </div>
      <button type="submit">Tambah Tugas</button>
    </form>
    <div class="table-container">
    <table id="task-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Mata Kuliah</th>
          <th>Deskripsi Tugas</th>
          <th>Tanggal Pengumpulan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM tugas ORDER BY due_date ASC");
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
            $status = ucfirst(str_replace("-", " ", $row['status']));
            echo <<<HTML
              <tr>
                <td>{$no}</td>
                <td>{$row['subject']}</td>
                <td>{$row['task']}</td>
                <td>{$row['due_date']}</td>
                <td>{$status}</td>
                <td>
                  <form method="GET" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                    <input type="hidden" name="id" value="{$row['id']}">
                    <button type="submit" class="hapus-btn">🗑️ Hapus</button>
                  </form>
                </td>
              </tr>
            HTML;
            $no++;
          }
        } else {
          echo "<tr><td colspan='6' style='text-align:center;'>Belum ada tugas</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
</div>

<footer>
  <div class="footer-content">
    <p>Created by Jonathan Alfa | 2025</p>
    <div class="footer-icons">
      <a href="https://www.instagram.com/jonathanalfa.itdev/" target="_blank"><i class="bx bxl-instagram"></i></a>
      <a href="https://github.com/jonathanalfa14" target="_blank"><i class="bx bxl-github"></i></a>
      <a href="http://linkedin.com/in/jonathan-alfa-grace-juliantio-b8693b2a1" target="_blank"><i class="bx bxl-linkedin"></i></a>
    </div>
  </div>
</footer>

<script>
  document.getElementById("menu-icon").addEventListener("click", function () {
    const navbar = document.getElementById("navbar");
    navbar.classList.toggle("active");
  });
</script>

</body>
</html>
