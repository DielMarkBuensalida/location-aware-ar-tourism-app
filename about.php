<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .hero-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4rem 0; }
        .feature-icon { font-size: 3rem; color: #667eea; margin-bottom: 1rem; }
        .timeline { position: relative; padding-left: 30px; }
        .timeline::before { content: ''; position: absolute; left: 15px; top: 0; bottom: 0; width: 2px; background: #667eea; }
        .timeline-item { position: relative; margin-bottom: 2rem; }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -22px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #667eea;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-geo-alt-fill"></i> <?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="map.php">Map</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ar.php">AR Experience</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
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

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Preserving Cultural Heritage Through Technology</h1>
                    <p class="lead mb-4">
                        <?php echo APP_NAME; ?> combines augmented reality with location-based services to create
                        immersive experiences that bring historical sites to life.
                    </p>
                    <a href="ar.php" class="btn btn-light btn-lg">
                        <i class="bi bi-play-circle me-2"></i>Start Exploring
                    </a>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/600x400/667eea/white?text=Heritage+AR" class="img-fluid rounded shadow" alt="Heritage AR">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold mb-3">Our Mission</h2>
                    <p class="lead text-muted">
                        To make cultural heritage accessible to everyone through innovative technology,
                        fostering appreciation and preservation of our shared history.
                    </p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h4>Immersive AR</h4>
                        <p>Experience historical sites in augmented reality with 3D models and interactive content.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4>Location-Based</h4>
                        <p>Discover heritage sites based on your real-world location with GPS integration.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="bi bi-share"></i>
                        </div>
                        <h4>Community Driven</h4>
                        <p>Share your experiences and contribute to the growing database of cultural sites.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <h3 class="mb-4">How It Works</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <h5>1. Choose Your Location</h5>
                            <p>Use our interactive map to find heritage sites near you or browse by category.</p>
                        </div>
                        <div class="timeline-item">
                            <h5>2. Launch AR Experience</h5>
                            <p>Point your camera at the site to see historical reconstructions and information overlays.</p>
                        </div>
                        <div class="timeline-item">
                            <h5>3. Learn & Explore</h5>
                            <p>Access detailed historical information, images, and multimedia content.</p>
                        </div>
                        <div class="timeline-item">
                            <h5>4. Share Your Experience</h5>
                            <p>Save favorites, leave reviews, and share your discoveries with others.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-4">Supported Technologies</h3>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-phone display-4 text-primary mb-2"></i>
                                    <h6>Mobile Devices</h6>
                                    <small class="text-muted">iOS & Android</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-browser-chrome display-4 text-success mb-2"></i>
                                    <h6>Web Browsers</h6>
                                    <small class="text-muted">Modern browsers</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-gpu-card display-4 text-warning mb-2"></i>
                                    <h6>WebGL</h6>
                                    <small class="text-muted">3D rendering</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-geo-alt-fill display-4 text-info mb-2"></i>
                                    <h6>GPS</h6>
                                    <small class="text-muted">Location services</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <h2 class="display-5 fw-bold mb-4">Ready to Explore?</h2>
                    <p class="lead mb-4">Join thousands of users discovering cultural heritage through augmented reality.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </a>
                        <a href="ar.php" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-play-circle me-2"></i>Try AR Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo APP_NAME; ?></h5>
                    <p>Preserving cultural heritage through innovative technology.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>