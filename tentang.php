<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$companyName    = getAdSetting('company_name', 'PT Skillance Digital Indonesia');
$companyAddress = getAdSetting('company_address', 'Kabupaten Kolaka, Sulawesi Tenggara, Indonesia');
$directorName   = getAdSetting('director_name', 'Muh Arsyad Ramsi');
$editorInChief  = getAdSetting('editor_in_chief', 'Muhammad Rahwam');
$editorialEmail = getAdSetting('editorial_email', 'redaksi@xyronnews.com');
$adEmail        = getAdSetting('ad_email', 'iklan@xyronnews.com');

$pageTitle = 'Tentang Kami, Badan Hukum & Susunan Redaksi – ' . APP_NAME;
$pageDescription = 'Profil perusahaan pers, susunan dewan redaksi, alamat kantor, dan komitmen kode etik jurnalistik ' . APP_NAME . '.';
include __DIR__ . '/includes/header.php';
?>

<div style="background:var(--bg-secondary);padding:24px 0;border-bottom:1px solid var(--border-light)">
  <div class="container">
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="width:4px;height:32px;background:var(--primary-blue);border-radius:2px;flex-shrink:0"></div>
      <div>
        <h1 style="font-size:24px;font-weight:800;color:var(--text-primary);margin-bottom:2px">Tentang Kami & Box Redaksi</h1>
        <div style="font-size:13px;color:var(--text-muted)">Profil Media, Badan Hukum Penerbit, dan Susunan Redaksi <?= e(APP_NAME) ?></div>
      </div>
    </div>
  </div>
</div>

<main class="section-padding">
  <div class="container" style="max-width:960px;">
    <div style="background:var(--bg-primary);border-radius:var(--radius-lg);border:1px solid var(--border-light);padding:36px;box-shadow:var(--shadow-sm);margin-bottom:32px;">
      <h2 style="font-size:22px;font-weight:800;color:var(--text-primary);margin-bottom:16px;">Profil & Misi Media</h2>
      <p style="font-size:15px;line-height:1.75;color:var(--text-secondary);margin-bottom:16px;">
        <strong><?= e(APP_NAME) ?></strong> (<em><?= e(APP_TAGLINE) ?></em>) adalah portal informasi dan pemberitaan daerah yang berfokus menyajikan kabar harian masyarakat Kolaka dan Sulawesi Tenggara — mencakup peristiwa lokal, layanan publik, informasi lowongan kerja terverifikasi, dinamika industri, kampus, hingga geliat UMKM.
      </p>
      <p style="font-size:15px;line-height:1.75;color:var(--text-secondary);margin-bottom:24px;">
        Kami menjunjung tinggi Kode Etik Jurnalistik (KEJ), Undang-Undang Pokok Pers No. 40 Tahun 1999, asas praduga tak bersalah, serta Pedoman Pemberitaan Media Siber Dewan Pers dalam setiap proses peliputan, verifikasi fakta, dan penerbitan berita.
      </p>

      <div style="background:var(--bg-secondary);border:1px solid var(--border-light);border-radius:var(--radius-md);padding:20px 22px;margin-bottom:28px;">
        <div style="font-size:12px;font-weight:800;color:var(--primary-blue);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">Identitas Penerbit & Kantor Redaksi</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:14px;font-size:14px;color:var(--text-secondary);">
          <div>
            <strong style="color:var(--text-primary);display:block;margin-bottom:2px;">Badan Hukum / Pengelola</strong>
            <span><?= e($companyName) ?></span>
          </div>
          <div>
            <strong style="color:var(--text-primary);display:block;margin-bottom:2px;">Alamat Kantor Redaksi</strong>
            <span><?= e($companyAddress) ?></span>
          </div>
          <div>
            <strong style="color:var(--text-primary);display:block;margin-bottom:2px;">Email Redaksi & Iklan</strong>
            <span><a href="mailto:<?= e($editorialEmail) ?>" style="color:var(--primary-blue);font-weight:600;"><?= e($editorialEmail) ?></a> · <a href="mailto:<?= e($adEmail) ?>" style="color:var(--primary-blue);font-weight:600;"><?= e($adEmail) ?></a></span>
          </div>
        </div>
      </div>

      <hr style="border:none;border-top:1px solid var(--border-light);margin:28px 0;">

      <h2 style="font-size:22px;font-weight:800;color:var(--text-primary);margin-bottom:20px;">Susunan Dewan Redaksi & Manajemen</h2>
      
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:20px;">
        <div style="background:var(--bg-secondary);padding:18px;border-radius:var(--radius-md);border-left:4px solid var(--primary-blue);">
          <div style="font-size:12px;font-weight:700;color:var(--primary-blue);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Direktur Utama / Penanggung Jawab Perusahaan</div>
          <div style="font-size:16px;font-weight:700;color:var(--text-primary);"><?= e($directorName) ?></div>
        </div>

        <div style="background:var(--bg-secondary);padding:18px;border-radius:var(--radius-md);border-left:4px solid var(--primary-blue);">
          <div style="font-size:12px;font-weight:700;color:var(--primary-blue);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Pemimpin Redaksi / Penanggung Jawab Redaksi</div>
          <div style="font-size:16px;font-weight:700;color:var(--text-primary);"><?= e($editorInChief) ?></div>
        </div>

        <div style="background:var(--bg-secondary);padding:18px;border-radius:var(--radius-md);border-left:4px solid var(--primary-blue);">
          <div style="font-size:12px;font-weight:700;color:var(--primary-blue);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Tim Liputan & Redaksi Daerah</div>
          <div style="font-size:16px;font-weight:700;color:var(--text-primary);">Reporter & Kontributor Kolaka</div>
        </div>

        <div style="background:var(--bg-secondary);padding:18px;border-radius:var(--radius-md);border-left:4px solid var(--primary-blue);">
          <div style="font-size:12px;font-weight:700;color:var(--primary-blue);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Divisi Multimedia & Video</div>
          <div style="font-size:16px;font-weight:700;color:var(--text-primary);">Aril & Tim Kreatif</div>
        </div>
      </div>

      <hr style="border:none;border-top:1px solid var(--border-light);margin:28px 0;">

      <h2 style="font-size:20px;font-weight:800;color:var(--text-primary);margin-bottom:14px;">Independensi Redaksi, Iklan & Hak Jawab</h2>
      <ul style="list-style:disc;margin-left:20px;font-size:14px;line-height:1.75;color:var(--text-secondary);display:flex;flex-direction:column;gap:8px;">
        <li><strong>Pemisahan Iklan dan Berita:</strong> Pengelolaan kerja sama iklan dan komersial dipisahkan secara tegas dari independensi meja redaksi. Seluruh konten berbayar wajib diberi label <em>Advertorial</em>, <em>Iklan</em>, atau <em>Sponsored</em>.</li>
        <li><strong>Integritas Wartawan:</strong> Setiap jurnalis <strong><?= e(APP_NAME) ?></strong> dibekali kartu identitas resmi dan dilarang keras meminta atau menerima imbalan dalam bentuk apa pun dari narasumber terkait pemberitaan.</li>
        <li><strong>Koreksi & Hak Jawab:</strong> Pemberitaan peristiwa hukum mengedepankan asas praduga tak bersalah serta tanggapan berimbang dari pihak terkait. Permintaan koreksi atau hak jawab dapat diajukan melalui halaman <a href="<?= APP_URL ?>/kontak.php" style="color:var(--primary-blue);font-weight:600;">Hubungi Redaksi</a> sesuai <a href="<?= APP_URL ?>/pedoman.php" style="color:var(--primary-blue);font-weight:600;">Pedoman Pemberitaan Media Siber</a>.</li>
      </ul>
    </div>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
