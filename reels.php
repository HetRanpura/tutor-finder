<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

// Get all reels
$reels = $conn->query("
    SELECT r.*, u.name as tutor_name 
    FROM reels r
    JOIN users u ON r.tutor_id = u.id
    ORDER BY r.created_at DESC
");

// Get user's reels if they are a tutor
$user_reels = null;
if($user && $user['type'] === 'tutor') {
    $tutor_id = $user['id'];
    $user_reels = $conn->query("SELECT * FROM reels WHERE tutor_id = $tutor_id ORDER BY created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revision Reels - TutorFinder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="container">
            <a href="index.php" class="logo">
                <span>📚</span> TutorFinder
            </a>
            <nav>
                <a href="index.php">Home</a>
                <a href="tutors.php">Find Tutors</a>
                <a href="reels.php">Revision Reels</a>
                <?php if($user): ?>
                    <a href="<?php echo $user['type'] === 'student' ? 'dashboard-student.php' : 'dashboard-tutor.php'; ?>">Dashboard</a>
                <?php endif; ?>
            </nav>
            <div class="auth-buttons">
                <?php if($user): ?>
                    <span style="color: white; margin-right: 1rem;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                    <button class="btn btn-secondary" onclick="logout()">Logout</button>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="signup.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div style="padding: 2rem;">
        <div class="container">
            <!-- HERO SECTION -->
            <div style="text-align: center; margin-bottom: 3rem;">
                <h1 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 1rem;">📹 Revision Reels</h1>
                <p style="font-size: 1.1rem; color: var(--text-light); margin-bottom: 2rem;">Quick revision videos from expert tutors for last-minute exam preparation</p>
                
                <?php if($user && $user['type'] === 'tutor'): ?>
                    <button class="btn btn-primary" onclick="uploadReel()" style="padding: 1rem 2rem;">+ Create New Reel</button>
                <?php endif; ?>
            </div>

            <!-- MY REELS - FOR TUTORS -->
            <?php if($user && $user['type'] === 'tutor' && $user_reels && $user_reels->num_rows > 0): ?>
                <section style="margin-bottom: 4rem;">
                    <h2 style="font-size: 2rem; color: var(--dark); margin-bottom: 2rem;">🎬 My Reels</h2>
                    <div class="grid grid-4">
                        <?php while($reel = $user_reels->fetch_assoc()): ?>
                            <div class="reel-item" id="reel-<?php echo $reel['id']; ?>" 
                                 data-video="<?php echo htmlspecialchars($reel['video_url']); ?>">
                                <img src="<?php echo htmlspecialchars($reel['thumbnail_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($reel['title']); ?>" 
                                     style="object-fit: cover; width: 100%; height: 100%;">
                                <div class="reel-overlay">
                                    <div class="reel-title"><?php echo htmlspecialchars($reel['title']); ?></div>
                                    <div class="reel-meta">
                                        👁️ <?php echo number_format($reel['views']); ?> views | ⏱️ <?php echo floor($reel['duration']/60); ?>m
                                    </div>
                                </div>
                                <div class="reel-play-btn" onclick="playReel(<?php echo $reel['id']; ?>)">▶</div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- ALL REELS -->
            <section>
                <h2 style="font-size: 2rem; color: var(--dark); margin-bottom: 2rem;">📚 All Reels</h2>
                
                <?php if($reels && $reels->num_rows > 0): ?>
                    <div class="grid grid-4">
                        <?php while($reel = $reels->fetch_assoc()): ?>
                            <div class="reel-item" id="reel-<?php echo $reel['id']; ?>" 
                                 data-video="<?php echo htmlspecialchars($reel['video_url']); ?>">
                                <img src="<?php echo htmlspecialchars($reel['thumbnail_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($reel['title']); ?>" 
                                     style="object-fit: cover; width: 100%; height: 100%;">
                                <div class="reel-overlay">
                                    <div class="reel-title"><?php echo htmlspecialchars($reel['title']); ?></div>
                                    <div class="reel-meta">
                                        👨‍🏫 <?php echo htmlspecialchars($reel['tutor_name']); ?> | 
                                        👁️ <?php echo number_format($reel['views']); ?> | 
                                        ⏱️ <?php echo floor($reel['duration']/60); ?>m
                                    </div>
                                </div>
                                <div class="reel-play-btn" onclick="playReel(<?php echo $reel['id']; ?>)">▶</div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="card" style="text-align: center; padding: 3rem;">
                        <p style="color: var(--text-light); font-size: 1.1rem;">No reels available yet</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <!-- VIDEO MODAL -->
    <div id="videoModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2>Reel Video Player</h2>
                <button class="close" onclick="closeModal('videoModal')">&times;</button>
            </div>
            <video style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 1rem;" controls>
                <source src="" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>

    <!-- UPLOAD REEL MODAL -->
    <?php if($user && $user['type'] === 'tutor'): ?>
    <div id="uploadReelModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create New Reel</h2>
                <button class="close" onclick="closeModal('uploadReelModal')">&times;</button>
            </div>
            <form method="POST" action="create-reel.php" data-validate enctype="multipart/form-data">
                <div class="form-group">
                    <label for="reel-title">Title</label>
                    <input type="text" id="reel-title" name="title" placeholder="e.g., Quadratic Equations Simplified" required>
                </div>

                <div class="form-group">
                    <label for="reel-subject">Subject</label>
                    <input type="text" id="reel-subject" name="subject" placeholder="e.g., Mathematics" required>
                </div>

                <div class="form-group">
                    <label for="reel-description">Description</label>
                    <textarea id="reel-description" name="description" placeholder="Brief description of your reel"></textarea>
                </div>

                <div class="form-group">
                    <label for="reel-video">Video URL</label>
                    <input type="url" id="reel-video" name="video_url" placeholder="https://example.com/video.mp4" required>
                </div>

                <div class="form-group">
                    <label for="reel-thumbnail">Thumbnail URL</label>
                    <input type="url" id="reel-thumbnail" name="thumbnail_url" placeholder="https://example.com/thumbnail.jpg" required>
                </div>

                <div class="form-group">
                    <label for="reel-duration">Duration (in seconds)</label>
                    <input type="number" id="reel-duration" name="duration" placeholder="300" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Upload Reel</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="script.js"></script>
</body>
</html>