<?php
require_once 'config.php';
require_once 'includes/User.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

requireLogin();

$user = getCurrentUser();
$userClass = new User();
$favorites = $userClass->getFavorites($user['id']);
$stats = $userClass->getStats($user['id']);

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request';
        $messageType = 'danger';
    } else {
        $data = [];

        if (isset($_POST['username'])) $data['username'] = sanitize($_POST['username']);
        if (isset($_POST['email'])) $data['email'] = sanitize($_POST['email']);
        if (!empty($_POST['password'])) $data['password'] = $_POST['password'];

        if ($userClass->updateProfile($user['id'], $data)) {
            $message = 'Profile updated successfully!';
            $messageType = 'success';
            // Refresh user data
            $user = $userClass->getById($user['id']);
            $_SESSION['user'] = $user;
        } else {
            $message = 'Failed to update profile';
            $messageType = 'danger';
        }
    }
}

// Handle favorite removal
if (isset($_GET['remove_favorite'])) {
    $siteId = (int)$_GET['remove_favorite'];
    if ($userClass->removeFavorite($user['id'], $siteId)) {
        header('Location: dashboard.php?tab=favorites');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .dashboard-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem 0; }
        .stats-card { transition: transform 0.3s ease; }
        .stats-card:hover { transform: translateY(-5px); }
        .favorite-card { border: none; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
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
                        <a class="nav-link" href="map.php">Map</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ar.php">AR Experience</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($user['username']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h1>
                    <p class="mb-0 opacity-75">Explore heritage sites and manage your favorites</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex justify-content-end gap-3">
                        <div class="text-center">
                            <div class="h4 mb-0"><?php echo $stats['favorites_count']; ?></div>
                            <small class="opacity-75">Favorites</small>
                        </div>
                        <div class="text-center">
                            <div class="h4 mb-0"><?php echo $stats['visits_count']; ?></div>
                            <small class="opacity-75">Visits</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-4">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card stats-card mb-4">
                    <div class="card-body text-center">
                        <i class="bi bi-heart-fill text-danger display-4 mb-3"></i>
                        <h5><?php echo $stats['favorites_count']; ?> Sites</h5>
                        <p class="text-muted mb-0">In your favorites</p>
                    </div>
                </div>

                <div class="card stats-card mb-4">
                    <div class="card-body text-center">
                        <i class="bi bi-eye-fill text-info display-4 mb-3"></i>
                        <h5><?php echo $stats['visits_count']; ?> Visits</h5>
                        <p class="text-muted mb-0">Sites explored</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="dashboardTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab">
                                    <i class="bi bi-person"></i> Profile
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="favorites-tab" data-bs-toggle="tab" href="#favorites" role="tab">
                                    <i class="bi bi-heart"></i> Favorites
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="dashboardTabsContent">
                            <!-- Profile Tab -->
                            <div class="tab-pane fade show active" id="profile" role="tabpanel">
                                <h5 class="mb-3">Edit Profile</h5>
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username"
                                                   value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                                        <input type="password" class="form-control" id="password" name="password">
                                        <div class="form-text">Minimum 6 characters</div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Update Profile
                                    </button>
                                </form>
                            </div>

                            <!-- Favorites Tab -->
                            <div class="tab-pane fade" id="favorites" role="tabpanel">
                                <h5 class="mb-3">Your Favorite Sites</h5>

                                <?php if (empty($favorites)): ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-heart text-muted display-4 mb-3"></i>
                                        <h6 class="text-muted">No favorites yet</h6>
                                        <p class="text-muted">Start exploring and add sites to your favorites!</p>
                                        <a href="map.php" class="btn btn-primary">Explore Sites</a>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($favorites as $site): ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="card favorite-card h-100">
                                                    <?php if ($site['thumbnail_url'] || $site['object_url']): ?>
                                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                                            <?php if ($site['thumbnail_url']): ?>
                                                                <img src="<?php echo htmlspecialchars($site['thumbnail_url']); ?>" class="img-fluid" style="max-height: 140px;" alt="Site thumbnail">
                                                            <?php elseif ($site['object_url'] && in_array(getFileExtension($site['object_url']), ['jpg', 'jpeg', 'png'])): ?>
                                                                <img src="<?php echo htmlspecialchars($site['object_url']); ?>" class="img-fluid" style="max-height: 140px;" alt="Site image">
                                                            <?php else: ?>
                                                                <i class="bi bi-image text-muted display-4"></i>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="card-body">
                                                        <h6 class="card-title"><?php echo htmlspecialchars($site['name']); ?></h6>
                                                        <p class="card-text small text-muted"><?php echo htmlspecialchars(substr($site['description'], 0, 100)); ?>...</p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small class="text-muted">
                                                                <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($site['latitude'] . ', ' . $site['longitude']); ?>
                                                            </small>
                                                            <a href="?remove_favorite=<?php echo $site['id']; ?>" class="btn btn-sm btn-outline-danger"
                                                               onclick="return confirm('Remove from favorites?')">
                                                                <i class="bi bi-heart-fill"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>