<?php
// Send XML Content-Type header
header("Content-Type: application/xml; charset=utf-8");

// Load database configuration
include_once 'admin/config.php';

// Base URL of the website
$base_domain = "https://contourexteriors.com.au";

// Helper function to get correct ISO 8601 lastmod date of a file
function get_file_lastmod($filepath) {
    if (file_exists($filepath)) {
        return date('c', filemtime($filepath));
    }
    return date('c');
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
  
  <!-- Static Pages -->
  <url>
    <loc><?= $base_domain; ?>/</loc>
    <lastmod><?= get_file_lastmod('index.php'); ?></lastmod>
    <priority>1.00</priority>
  </url>
  <url>
    <loc><?= $base_domain; ?>/index.php</loc>
    <lastmod><?= get_file_lastmod('index.php'); ?></lastmod>
    <priority>0.80</priority>
  </url>
  <url>
    <loc><?= $base_domain; ?>/gallery.php</loc>
    <lastmod><?= get_file_lastmod('gallery.php'); ?></lastmod>
    <priority>0.80</priority>
  </url>
  <url>
    <loc><?= $base_domain; ?>/about.php</loc>
    <lastmod><?= get_file_lastmod('about.php'); ?></lastmod>
    <priority>0.80</priority>
  </url>
  <url>
    <loc><?= $base_domain; ?>/contact.php</loc>
    <lastmod><?= get_file_lastmod('contact.php'); ?></lastmod>
    <priority>0.80</priority>
  </url>
  <url>
    <loc><?= $base_domain; ?>/landing.php</loc>
    <lastmod><?= get_file_lastmod('landing.php'); ?></lastmod>
    <priority>0.64</priority>
  </url>
  
  <!-- Services Listing -->
  <url>
    <loc><?= $base_domain; ?>/services</loc>
    <lastmod><?= get_file_lastmod('services.php'); ?></lastmod>
    <priority>0.80</priority>
  </url>

  <!-- Loop through Services from services.json -->
  <?php
  $services_json_path = 'services.json';
  if (file_exists($services_json_path)) {
      $json_data = json_decode(file_get_contents($services_json_path), true);
      if ($json_data) {
          $services_lastmod = get_file_lastmod($services_json_path);
          
          // 1. Output Category Pages
          foreach ($json_data as $catKey => $catValue) {
              if (isset($catValue['type']) && $catValue['type'] === 'category') {
                  if ($catKey === 'pergola1') continue;
                  ?>
  <url>
    <loc><?= $base_domain; ?>/services/<?= htmlspecialchars($catKey); ?></loc>
    <lastmod><?= $services_lastmod; ?></lastmod>
    <priority>0.80</priority>
  </url>
                  <?php
              }
          }

          // 2. Output Subcategory Pages
          foreach ($json_data as $catKey => $catValue) {
              foreach ($catValue as $subKey => $subValue) {
                  if ($subKey === 'type') continue;
                  if (is_array($subValue) && isset($subValue['type']) && $subValue['type'] === 'subcategory') {
                      ?>
  <url>
    <loc><?= $base_domain; ?>/services/<?= htmlspecialchars($catKey); ?>/<?= htmlspecialchars($subKey); ?></loc>
    <lastmod><?= $services_lastmod; ?></lastmod>
    <priority>0.80</priority>
  </url>
                      <?php
                  }
              }
          }

          // 3. Output Service Detail Pages
          foreach ($json_data as $catKey => $catValue) {
              foreach ($catValue as $key => $value) {
                  if ($key === 'type') continue;
                  if (is_array($value)) {
                      if (isset($value['type']) && $value['type'] === 'subcategory') {
                          foreach ($value as $subKey => $subValue) {
                              if ($subKey === 'type') continue;
                              if (is_array($subValue) && isset($subValue['title'])) {
                                  ?>
  <url>
    <loc><?= $base_domain; ?>/service/<?= htmlspecialchars($subKey); ?></loc>
    <lastmod><?= $services_lastmod; ?></lastmod>
    <priority>0.80</priority>
  </url>
                                  <?php
                              }
                          }
                      } else if (isset($value['title'])) {
                          ?>
  <url>
    <loc><?= $base_domain; ?>/service/<?= htmlspecialchars($key); ?></loc>
    <lastmod><?= $services_lastmod; ?></lastmod>
    <priority>0.80</priority>
  </url>
                          <?php
                      }
                  }
              }
          }
      }
  }
  ?>

  <!-- Blog Listing -->
  <url>
    <loc><?= $base_domain; ?>/blog.php</loc>
    <lastmod><?= get_file_lastmod('blog.php'); ?></lastmod>
    <priority>0.80</priority>
  </url>

  <!-- Loop through Published Blogs from Database -->
  <?php
  try {
      $stmt = $pdo->prepare("SELECT slug, updated_at FROM blogs WHERE status = 'published' ORDER BY id DESC");
      $stmt->execute();
      $published_blogs = $stmt->fetchAll();
      foreach ($published_blogs as $blog) {
          $lastmod = date('c', strtotime($blog['updated_at']));
          ?>
  <url>
    <loc><?= $base_domain; ?>/blog/<?= htmlspecialchars($blog['slug']); ?></loc>
    <lastmod><?= $lastmod; ?></lastmod>
    <priority>0.80</priority>
  </url>
          <?php
      }
  } catch (Exception $e) {
      // Fallback silently if DB query fails
  }
  ?>

</urlset>
