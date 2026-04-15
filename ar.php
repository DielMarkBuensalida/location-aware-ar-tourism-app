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
  <title>AR Experience - <?php echo SITE_NAME; ?></title>
  <script src="https://aframe.io/releases/1.2.0/aframe.min.js"></script>
  <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js@3.4.2/aframe/build/aframe-ar-nft.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      overflow: hidden;
      font-family: 'Segoe UI', sans-serif;
    }

    #ar-scene {
      width: 100vw;
      height: 100vh;
    }

    .ui-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      pointer-events: none;
    }

    .top-bar {
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(10px);
      padding: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .gps-display {
      background: rgba(255,255,255,0.9);
      color: #333;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .controls {
      display: flex;
      gap: 0.5rem;
    }

    .btn-control {
      pointer-events: auto;
      background: rgba(255,255,255,0.9);
      border: none;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #333;
      transition: all 0.3s ease;
    }

    .btn-control:hover {
      background: white;
      transform: scale(1.1);
    }

    .loading-overlay {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.8);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2000;
      color: white;
      font-size: 1.2rem;
    }

    .instructions {
      position: fixed;
      bottom: 20px;
      left: 20px;
      right: 20px;
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(10px);
      color: white;
      padding: 1rem;
      border-radius: 10px;
      text-align: center;
      z-index: 1000;
    }

    .instructions.hide {
      opacity: 0;
      pointer-events: none;
    }

    @media (max-width: 768px) {
      .gps-display { font-size: 0.8rem; }
      .instructions { bottom: 10px; left: 10px; right: 10px; }
    }
  </style>
</head>
<body>
  <!-- Loading Overlay -->
  <div id="loading" class="loading-overlay">
    <div class="text-center">
      <div class="spinner-border text-light mb-3" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <div>Loading AR Experience...</div>
      <small class="text-muted mt-2">Please allow camera access</small>
    </div>
  </div>

  <!-- UI Overlay -->
  <div class="ui-overlay">
    <div class="top-bar">
      <div class="gps-display">
        <i class="bi bi-geo-alt me-1"></i>
        <span id="gps-text">Initializing GPS...</span>
      </div>
      <div class="controls">
        <button class="btn-control" onclick="toggleInstructions()" title="Help">
          <i class="bi bi-question-circle"></i>
        </button>
        <a href="index.php" class="btn-control" title="Back to Home">
          <i class="bi bi-house"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Instructions -->
  <div id="instructions" class="instructions">
    <h6 class="mb-2"><i class="bi bi-info-circle me-1"></i>How to Use</h6>
    <p class="mb-1 small">Point your camera at heritage sites to see AR content.</p>
    <p class="mb-0 small">Walk around to discover nearby locations.</p>
    <button class="btn btn-sm btn-outline-light mt-2" onclick="toggleInstructions()">Got it!</button>
  </div>

  <!-- AR Scene -->
  <a-scene
    id="ar-scene"
    embedded
    vr-mode-ui="enabled: false"
    renderer="logarithmicDepthBuffer: true;"
    arjs="trackingMethod: best; sourceType: webcam; debugUIEnabled: false;"
  >
    <a-entity light="type: ambient; intensity: 1.5"></a-entity>
    <a-entity light="type: directional; intensity: 1" position="0 10 5"></a-entity>

    <a-camera gps-camera rotation-reader>
      <a-text id="gps-display" value="" scale="2 2 2" color="yellow" align="left" position="-4 2 -5"></a-text>
    </a-camera>
  </a-scene>

  <script>
    const scene = document.querySelector("a-scene");
    const gpsText = document.getElementById("gps-text");
    const loading = document.getElementById("loading");
    const instructions = document.getElementById("instructions");

    let sitesLoaded = false;

    // Hide loading after scene loads
    scene.addEventListener('loaded', function() {
      setTimeout(() => {
        loading.style.display = 'none';
      }, 2000);
    });

    // GPS tracking
    setInterval(() => {
      const gps = scene.camera.components['gps-camera'];
      if (gps && gps.currentCoords) {
        const coords = gps.currentCoords;
        gpsText.innerHTML = `<i class="bi bi-geo-alt me-1"></i>${coords.latitude.toFixed(6)}, ${coords.longitude.toFixed(6)}`;
      }
    }, 1000);

    // Load sites
    fetch("get_sites.php")
      .then(res => res.json())
      .then(sites => {
        if (sites.error) {
          console.error("Error loading sites:", sites.error);
          return;
        }

        sites.forEach(site => {
          const latitude = parseFloat(site.latitude);
          const longitude = parseFloat(site.longitude);

          if (isNaN(latitude) || isNaN(longitude)) {
            console.warn("Invalid coordinates for site:", site.name);
            return;
          }

          // Create text entity
          const text = document.createElement("a-text");
          text.setAttribute("value", site.name + "\n" + (site.description || ""));
          text.setAttribute("look-at", "[gps-camera]");
          text.setAttribute("scale", "5 5 5");
          text.setAttribute("color", "#ffffff");
          text.setAttribute("background", "rgba(0,0,0,0.7)");
          text.setAttribute("gps-entity-place", `latitude: ${latitude}; longitude: ${longitude};`);
          scene.appendChild(text);

          // Create media entity if available
          if (site.object_url) {
            const ext = site.object_url.split('.').pop().toLowerCase();
            const mediaUrl = site.object_url;

            if (["png", "jpg", "jpeg"].includes(ext)) {
              const img = document.createElement("a-image");
              img.setAttribute("src", mediaUrl);
              img.setAttribute("crossorigin", "anonymous");
              img.setAttribute("look-at", "[gps-camera]");
              img.setAttribute("scale", "3 3 3");
              img.setAttribute("position", "0 3 0");
              img.setAttribute("gps-entity-place", `latitude: ${latitude}; longitude: ${longitude};`);
              scene.appendChild(img);
            } else if (["glb", "gltf"].includes(ext)) {
              const model = document.createElement("a-entity");
              model.setAttribute("gltf-model", mediaUrl);
              model.setAttribute("scale", "2 2 2");
              model.setAttribute("rotation", "0 180 0");
              model.setAttribute("gps-entity-place", `latitude: ${latitude}; longitude: ${longitude};`);
              scene.appendChild(model);
            }
          }
        });

        sitesLoaded = true;
        console.log(`Loaded ${sites.length} heritage sites`);
      })
      .catch(err => {
        console.error("Error fetching sites:", err);
        loading.innerHTML = '<div class="text-center"><i class="bi bi-exclamation-triangle display-4 text-warning mb-3"></i><div>Failed to load sites. Please check your connection.</div></div>';
      });

    function toggleInstructions() {
      instructions.classList.toggle('hide');
    }

    // Auto-hide instructions after 10 seconds
    setTimeout(() => {
      if (!instructions.classList.contains('hide')) {
        toggleInstructions();
      }
    }, 10000);
  </script>
</body>
</html>
