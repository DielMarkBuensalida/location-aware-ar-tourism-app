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
  <title><?php echo SITE_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body, html {
      margin: 0; padding: 0;
      height: 100%; width: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      overflow-x: hidden;
    }

    .hero-section {
      min-height: 100vh;
      display: flex;
      align-items: center;
      position: relative;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: url("backg.jpg") no-repeat center center/cover;
      opacity: 0.3;
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
      color: white;
      max-width: 800px;
      margin: 0 auto;
      padding: 2rem;
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    .hero-subtitle {
      font-size: 1.3rem;
      margin-bottom: 2rem;
      opacity: 0.9;
      line-height: 1.6;
    }

    .btn-custom {
      background: linear-gradient(45deg, #ff6b6b, #ffa500);
      border: none;
      padding: 15px 40px;
      font-size: 1.2rem;
      font-weight: 600;
      border-radius: 50px;
      color: white;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }

    .btn-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
      color: white;
      text-decoration: none;
    }

    .features {
      padding: 4rem 0;
      background: white;
      color: #333;
    }

    .feature-card {
      text-align: center;
      padding: 2rem;
      border-radius: 15px;
      transition: transform 0.3s ease;
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-5px);
    }

    .feature-icon {
      font-size: 3rem;
      color: #667eea;
      margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
      .hero-title { font-size: 2.5rem; }
      .hero-subtitle { font-size: 1.1rem; }
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100" style="z-index: 3;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">
        <i class="bi bi-geo-alt-fill"></i> <?php echo SITE_NAME; ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#features">Features</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="map.php">Map</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>
          <?php if (isLoggedIn()): ?>
            <li class="nav-item">
              <a class="nav-link" href="dashboard.php">
                <i class="bi bi-person-circle"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="dashboard.php?logout=1">Logout</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="register.php">Register</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1 class="hero-title">Discover Cultural Heritage in Augmented Reality</h1>
        <p class="hero-subtitle">
          Immerse yourself in the rich history of our heritage sites. Use your device's camera to explore
          interactive 3D models and detailed information about historical landmarks.
        </p>
        <a href="ar.php" class="btn-custom">
          <i class="bi bi-play-circle-fill me-2"></i>Start AR Experience
        </a>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features">
    <div class="container">
      <div class="row text-center mb-5">
        <div class="col-12">
          <h2 class="display-4 fw-bold mb-3">Why Choose Our AR Heritage Trail?</h2>
          <p class="lead text-muted">Experience history like never before with cutting-edge technology</p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-card bg-light">
            <div class="feature-icon">
              <i class="bi bi-eye"></i>
            </div>
            <h4>Immersive AR</h4>
            <p>View 3D models and historical reconstructions overlaid on real-world locations using your smartphone camera.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card bg-light">
            <div class="feature-icon">
              <i class="bi bi-geo-alt"></i>
            </div>
            <h4>GPS-Enabled</h4>
            <p>Navigate to heritage sites with precise GPS coordinates and location-based content delivery.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card bg-light">
            <div class="feature-icon">
              <i class="bi bi-info-circle"></i>
            </div>
            <h4>Rich Information</h4>
            <p>Access detailed historical information, images, and multimedia content for each heritage site.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card bg-light">
            <div class="feature-icon">
              <i class="bi bi-map"></i>
            </div>
            <h4>Interactive Map</h4>
            <p>Explore heritage sites on an interactive map before diving into the AR experience.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card bg-light">
            <div class="feature-icon">
              <i class="bi bi-phone"></i>
            </div>
            <h4>Mobile Optimized</h4>
            <p>Designed for mobile devices with touch-friendly controls and responsive design.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
