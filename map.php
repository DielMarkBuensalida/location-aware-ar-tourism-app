<!DOCTYPE html>
<?php 
if (file_exists('local-config.php')) {
    require_once 'local-config.php';
} else {
    require_once 'config.php';
}
?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Heritage Map - <?php echo SITE_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    #map { height: 100vh; width: 100%; }
    .site-popup {
      max-width: 300px;
    }
    .site-popup img {
      max-width: 100%;
      height: auto;
      border-radius: 5px;
      margin-top: 10px;
    }
    .navbar { z-index: 1000; }
    .loading-overlay {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(255,255,255,0.9);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2000;
    }
  </style>
</head>
<body>
  <!-- Loading Overlay -->
  <div id="loading" class="loading-overlay">
    <div class="text-center">
      <div class="spinner-border text-primary mb-3" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <div>Loading map...</div>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary position-absolute w-100" style="z-index: 1001;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <i class="bi bi-geo-alt-fill"></i> <?php echo SITE_NAME; ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="map.php">Map</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="ar.php">AR Experience</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Map Container -->
  <div id="map"></div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const loading = document.getElementById('loading');
    let map;

    // Initialize map
    function initMap() {
      map = L.map('map').setView([0, 0], 2);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
      }).addTo(map);

      // Try to get user's location
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          (position) => {
            const { latitude, longitude } = position.coords;
            map.setView([latitude, longitude], 13);
          },
          (error) => {
            console.warn('Geolocation error:', error);
            // Default to a central location if geolocation fails
            map.setView([20, 0], 2);
          }
        );
      }

      loadSites();
    }

    // Load heritage sites
    function loadSites() {
      fetch('get_sites.php')
        .then(response => response.json())
        .then(sites => {
          if (sites.error) {
            console.error('Error loading sites:', sites.error);
            return;
          }

          const bounds = [];
          sites.forEach(site => {
            const lat = parseFloat(site.latitude);
            const lng = parseFloat(site.longitude);

            if (isNaN(lat) || isNaN(lng)) {
              console.warn('Invalid coordinates for site:', site.name);
              return;
            }

            bounds.push([lat, lng]);

            // Create marker
            const marker = L.marker([lat, lng]).addTo(map);

            // Create popup content
            let popupContent = `
              <div class="site-popup">
                <h6 class="fw-bold">${site.name}</h6>
                <p class="mb-2">${site.description || 'No description available.'}</p>
                <div class="d-flex gap-2">
                  <a href="ar.php" class="btn btn-sm btn-primary">
                    <i class="bi bi-eye"></i> View in AR
                  </a>
                </div>
            `;

            if (site.object_url) {
              const ext = site.object_url.split('.').pop().toLowerCase();
              if (['png', 'jpg', 'jpeg'].includes(ext)) {
                popupContent += `<img src="${site.object_url}" alt="${site.name}" class="img-fluid">`;
              } else if (['glb', 'gltf'].includes(ext)) {
                popupContent += `<div class="badge bg-info">3D Model Available</div>`;
              }
            }

            popupContent += `</div>`;

            marker.bindPopup(popupContent);
          });

          // Fit map to show all markers
          if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [20, 20] });
          }

          loading.style.display = 'none';
        })
        .catch(error => {
          console.error('Error fetching sites:', error);
          loading.innerHTML = `
            <div class="text-center">
              <i class="bi bi-exclamation-triangle display-4 text-danger mb-3"></i>
              <div>Failed to load sites. Please try again.</div>
              <button class="btn btn-primary mt-3" onclick="loadSites()">Retry</button>
            </div>
          `;
        });
    }

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', initMap);
  </script>
</body>
</html>