<?php
// XyronNews – Public Footer
$footerCategories = getCategories();
$popularPosts = getPopularPosts(5);
?>

<!-- FOOTER -->
<footer class="footer" role="contentinfo">
  <div class="footer-top">
    <div class="container">
      <div class="footer-grid">
        <!-- Brand -->
        <div class="footer-brand">
          <div class="footer-logo" style="align-items: center; display: flex;">
            <?php if (!empty($__globalSettings['site_logo'])): ?>
              <img src="<?= getLogoUrl() ?>" alt="Logo" style="width:36px; height:36px; object-fit:contain; margin-right:12px; border-radius:8px;">
            <?php else: ?>
              <div class="footer-logo-icon">X</div>
            <?php endif; ?>
            <span class="footer-logo-name"><?= APP_NAME ?></span>
          </div>
          <p class="footer-desc"><?= APP_TAGLINE ?></p>
          <?php
          $socialItems = [
            ['key' => 'social_whatsapp_channel', 'label' => 'Saluran WhatsApp', 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>'],
            ['key' => 'social_tiktok', 'label' => 'TikTok', 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg>'],
            ['key' => 'social_instagram', 'label' => 'Instagram', 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>'],
            ['key' => 'social_facebook', 'label' => 'Facebook', 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>'],
            ['key' => 'social_youtube', 'label' => 'YouTube', 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.97C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="white"/></svg>'],
            ['key' => 'social_twitter', 'label' => 'Twitter/X', 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>'],
          ];
          $activeSocials = array_filter($socialItems, fn($item) => !empty(trim($__globalSettings[$item['key']] ?? '')));
          ?>
          <?php if (!empty($activeSocials)): ?>
          <div class="footer-social">
            <?php foreach ($activeSocials as $item): ?>
            <a href="<?= e(trim($__globalSettings[$item['key']])) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="<?= e($item['label']) ?>" title="<?= e($item['label']) ?>">
              <?= $item['svg'] ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php else: ?>
          <div style="margin-top:14px;">
            <a href="<?= e(getAdWhatsAppLink('Langganan Info & Berita Kolaka')) ?>" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;color:#fff;background:rgba(255,255,255,0.12);padding:7px 12px;border-radius:6px;text-decoration:none;">
              Hubungi Redaksi via WhatsApp →
            </a>
          </div>
          <?php endif; ?>
        </div>

        <!-- Kanal -->
        <div>
          <div class="footer-col-title">KATEGORI</div>
          <div class="footer-links">
            <?php foreach ($footerCategories as $cat): ?>
            <a href="<?= e(categoryUrl($cat['slug'])) ?>" class="footer-link"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Populer -->
        <div>
          <div class="footer-col-title">ARTIKEL POPULER</div>
          <div class="footer-links">
            <?php foreach ($popularPosts as $pp): ?>
            <a href="<?= e(postUrl($pp['slug'])) ?>" class="footer-link" style="display:block;margin-bottom:8px;white-space:normal;line-height:1.4;">
              <?= e(mb_strimwidth($pp['title'], 0, 65, '...')) ?>
            </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Layanan -->
        <div>
          <div class="footer-col-title">LAYANAN & INFORMASI</div>
          <div class="footer-links">
            <a href="<?= APP_URL ?>/search.php" class="footer-link">Pencarian Berita</a>
            <a href="<?= APP_URL ?>/tv.php" class="footer-link">Live TV Streaming</a>
            <a href="<?= APP_URL ?>/tentang.php" class="footer-link">Tentang Kami</a>
            <a href="<?= APP_URL ?>/pasang-iklan.php" class="footer-link" style="color:var(--accent-red);font-weight:700;">Pasang Iklan & Media Kit</a>
            <a href="<?= APP_URL ?>/kontak.php" class="footer-link">Hubungi Redaksi</a>
            <a href="<?= APP_URL ?>/pedoman.php" class="footer-link">Pedoman Media Siber</a>
            <a href="<?= APP_URL ?>/privasi.php" class="footer-link">Kebijakan Privasi</a>
            <a href="<?= APP_URL ?>/admin/" class="footer-link">Portal Redaksi / Admin</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="footer-bottom">
      <span class="footer-copy">© <?= date('Y') ?> <?= e(APP_NAME) ?> — <?= e($__globalSettings['company_name'] ?? 'PT Skillance Digital Indonesia') ?> · <?= e($__globalSettings['company_address'] ?? 'Kabupaten Kolaka, Sulawesi Tenggara') ?></span>
      <div class="footer-bottom-links">
        <a href="<?= APP_URL ?>/tentang.php" class="footer-bottom-link">Tentang & Redaksi</a>
        <a href="<?= APP_URL ?>/privasi.php" class="footer-bottom-link">Kebijakan Privasi</a>
        <a href="<?= APP_URL ?>/pedoman.php" class="footer-bottom-link">Pedoman Media Siber</a>
      </div>
    </div>
  </div>
</footer>

<script>window.APP_URL = '<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/app.js"></script>
<?php if (!empty($extraJs)) echo $extraJs; ?>
</body>
</html>
