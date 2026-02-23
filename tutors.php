<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

// Get all tutors with their details
$query = "
    SELECT u.*, COUNT(DISTINCT ts.subject) as subject_count, AVG(r.rating) as avg_rating
    FROM users u
    LEFT JOIN tutor_subjects ts ON u.id = ts.tutor_id
    LEFT JOIN reviews r ON u.id = r.tutor_id
    WHERE u.user_type = 'tutor'
    GROUP BY u.id
    ORDER BY u.rating DESC
";

$tutors = $conn->query($query);

// Check if viewing a specific tutor profile
$view_tutor_id = isset($_GET['view']) ? intval($_GET['view']) : null;
$tutor_profile = null;
$tutor_subjects = null;
$tutor_reviews = null;

if($view_tutor_id) {
    $tutor_profile = $conn->query("SELECT * FROM users WHERE id = $view_tutor_id AND user_type = 'tutor'")->fetch_assoc();
    if($tutor_profile) {
        $tutor_subjects = $conn->query("SELECT * FROM tutor_subjects WHERE tutor_id = $view_tutor_id");
        $tutor_reviews = $conn->query("SELECT r.*, u.name as student_name FROM reviews r JOIN users u ON r.student_id = u.id WHERE r.tutor_id = $view_tutor_id ORDER BY r.created_at DESC");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Tutors - TutorFinder</title>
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

    <!-- CONTENT -->
    <div style="padding: 2rem;">
        <div class="container">
            <!-- HERO SECTION -->
            <div style="text-align: center; margin-bottom: 3rem;">
                <h1 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 1rem;">Find Your Perfect Tutor</h1>
                <p style="font-size: 1.1rem; color: var(--text-light); margin-bottom: 2rem;">Browse our network of expert tutors and book your first session</p>
                
                <!-- SEARCH BAR -->
                <div style="max-width: 600px; margin: 0 auto; display: flex; gap: 1rem;">
                    <input type="text" id="searchInput" placeholder="Search by name or subject..." 
                           style="flex: 1; padding: 1rem; border: 2px solid var(--border); border-radius: 8px; font-size: 1rem;">
                    <select style="padding: 1rem; border: 2px solid var(--border); border-radius: 8px; font-size: 1rem;">
                        <option value="">All Ratings</option>
                        <option value="4.5">4.5+ Stars</option>
                        <option value="4">4+ Stars</option>
                    </select>
                </div>
            </div>

            <?php if(!$view_tutor_id): ?>
            <!-- TUTORS GRID -->
            <div class="grid grid-3">
                <?php while($tutor = $tutors->fetch_assoc()): 
                    $tutor_id = $tutor['id'];
                    $subjects = $conn->query("SELECT DISTINCT subject FROM tutor_subjects WHERE tutor_id = $tutor_id");
                    $subjectsList = [];
                    while($sub = $subjects->fetch_assoc()) {
                        $subjectsList[] = $sub['subject'];
                    }
                ?>
                    <div class="card tutor-card" data-tutor="<?php echo htmlspecialchars($tutor['name']); ?>" 
                         data-subjects="<?php echo htmlspecialchars(implode(',', $subjectsList)); ?>"
                         data-rating="<?php echo $tutor['rating']; ?>">
                        
                        <div class="tutor-info">
                            <div class="tutor-avatar">
                                <?php 
                                $initials = implode('', array_map(fn($w) => $w[0], explode(' ', $tutor['name'])));
                                echo strtoupper(substr($initials, 0, 2));
                                ?>
                            </div>
                            <div class="tutor-details">
                                <h3><?php echo htmlspecialchars($tutor['name']); ?></h3>
                                <div class="rating">
                                    <?php 
                                    $rating = round($tutor['rating'], 1);
                                    for($i = 0; $i < 5; $i++) {
                                        if($i < floor($rating)) {
                                            echo '<span class="star">⭐</span>';
                                        } else {
                                            echo '<span class="star" style="opacity: 0.3;">⭐</span>';
                                        }
                                    }
                                    echo " " . $rating;
                                    ?>
                                </div>
                            </div>
                        </div>

                        <p style="color: var(--text-light); margin-bottom: 1rem; height: 50px; overflow: hidden;">
                            <?php echo htmlspecialchars($tutor['bio'] ?: 'Experienced tutor'); ?>
                        </p>

                        <div class="subject-tags" style="margin-bottom: 1rem;">
                            <?php 
                            foreach(array_slice($subjectsList, 0, 3) as $subject) {
                                echo '<span class="tag">' . htmlspecialchars($subject) . '</span>';
                            }
                            if(count($subjectsList) > 3) {
                                echo '<span class="tag">+' . (count($subjectsList) - 3) . ' more</span>';
                            }
                            ?>
                        </div>

                        <a href="tutors.php?view=<?php echo $tutor['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center; margin-bottom: 0.5rem;">View Profile</a>
                        
                        <?php if($user && $user['type'] === 'student'): ?>
                            <button onclick="scheduleSession(<?php echo $tutor['id']; ?>)" class="btn btn-success" style="width: 100%; text-align: center;">Book Session</button>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <?php else: ?>
            <!-- TUTOR PROFILE VIEW -->
            <?php if($tutor_profile): ?>
                <a href="tutors.php" style="color: var(--primary); text-decoration: none; font-weight: 600; margin-bottom: 2rem; display: inline-block;">← Back to All Tutors</a>

                <div class="grid grid-2" style="gap: 2rem;">
                    <!-- LEFT COLUMN - PROFILE INFO -->
                    <div>
                        <div class="card" style="text-align: center;">
                            <div class="tutor-avatar" style="width: 120px; height: 120px; font-size: 3rem; margin: 0 auto 1.5rem;">
                                <?php 
                                $initials = implode('', array_map(fn($w) => $w[0], explode(' ', $tutor_profile['name'])));
                                echo strtoupper(substr($initials, 0, 2));
                                ?>
                            </div>

                            <h1 style="font-size: 2rem; color: var(--dark); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($tutor_profile['name']); ?></h1>

                            <div class="rating" style="font-size: 1.2rem; margin-bottom: 1rem;">
                                <?php 
                                $rating = round($tutor_profile['rating'], 1);
                                for($i = 0; $i < 5; $i++) {
                                    if($i < floor($rating)) {
                                        echo '<span class="star">⭐</span>';
                                    } else {
                                        echo '<span class="star" style="opacity: 0.3;">⭐</span>';
                                    }
                                }
                                echo " " . $rating . " (Great Tutor)";
                                ?>
                            </div>

                            <p style="color: var(--text); margin-bottom: 1.5rem; font-size: 1.1rem;"><?php echo htmlspecialchars($tutor_profile['bio'] ?: 'Experienced and dedicated tutor'); ?></p>

                            <div style="border-top: 1px solid var(--border); padding-top: 1.5rem;">
                                <p style="color: var(--text-light); margin-bottom: 0.5rem;"><strong>📞 Phone:</strong> <?php echo htmlspecialchars($tutor_profile['phone'] ?? 'Not provided'); ?></p>
                                <p style="color: var(--text-light); margin-bottom: 0.5rem;"><strong>📧 Email:</strong> <?php echo htmlspecialchars($tutor_profile['email']); ?></p>
                                <p style="color: var(--text-light);"><strong>📅 Member Since:</strong> <?php echo date('M Y', strtotime($tutor_profile['created_at'])); ?></p>
                            </div>

                            <?php if($user && $user['type'] === 'student'): ?>
                                <button onclick="scheduleSession(<?php echo $tutor_profile['id']; ?>)" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 1rem;">Book a Session</button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN - SUBJECTS & REVIEWS -->
                    <div>
                        <!-- SUBJECTS -->
                        <div class="card" style="margin-bottom: 2rem;">
                            <h2 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 1.5rem;">📚 Subjects & Expertise</h2>
                            
                            <div style="display: grid; gap: 1rem;">
                                <?php while($subject = $tutor_subjects->fetch_assoc()): ?>
                                    <div style="padding: 1rem; border-left: 4px solid var(--primary); background: rgba(99, 102, 241, 0.05);">
                                        <h4 style="color: var(--dark); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($subject['subject']); ?></h4>
                                        <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 0.3rem;">
                                            <strong>Experience:</strong> <?php echo $subject['experience_years']; ?> years
                                        </p>
                                        <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 0.3rem;">
                                            <strong>Rate:</strong> <span style="color: var(--primary); font-weight: 600;">₹<?php echo $subject['hourly_rate']; ?>/hour</span>
                                        </p>
                                        <p style="color: var(--text-light); font-size: 0.9rem;">
                                            <strong>Qualification:</strong> <?php echo htmlspecialchars($subject['qualification']); ?>
                                        </p>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>

                        <!-- REVIEWS -->
                        <div class="card">
                            <h2 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 1.5rem;">⭐ Student Reviews</h2>
                            
                            <?php if($tutor_reviews && $tutor_reviews->num_rows > 0): ?>
                                <div style="display: grid; gap: 1rem;">
                                    <?php while($review = $tutor_reviews->fetch_assoc()): ?>
                                        <div style="padding: 1rem; border-bottom: 1px solid var(--border);">
                                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                                <strong style="color: var(--dark);"><?php echo htmlspecialchars($review['student_name']); ?></strong>
                                                <small style="color: var(--text-light);"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                                            </div>
                                            <div style="color: var(--accent); margin-bottom: 0.5rem;">
                                                <?php for($i = 0; $i < $review['rating']; $i++) echo '⭐'; ?>
                                            </div>
                                            <p style="color: var(--text); font-size: 0.95rem;"><?php echo htmlspecialchars($review['comment']); ?></p>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: ?>
                                <p style="color: var(--text-light); text-align: center; padding: 2rem;">No reviews yet. Be the first to review!</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <p style="color: var(--text-light); font-size: 1.1rem;">Tutor not found</p>
                    <a href="tutors.php" class="btn btn-primary" style="margin-top: 1rem;">Back to All Tutors</a>
                </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- SCHEDULE SESSION MODAL -->
    <div id="scheduleModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Schedule a Session</h2>
                <button class="close" onclick="closeModal('scheduleModal')">&times;</button>
            </div>
            <form method="POST" action="schedule-session.php" data-validate>
                <input type="hidden" id="tutorIdInput" name="tutor_id">
                
                <div class="form-group">
                    <label for="session-date">Date</label>
                    <input type="date" id="session-date" name="session_date" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="session-start">Start Time</label>
                        <input type="time" id="session-start" name="start_time" required>
                    </div>
                    <div class="form-group">
                        <label for="session-end">End Time</label>
                        <input type="time" id="session-end" name="end_time" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="session-subject">Subject</label>
                    <input type="text" id="session-subject" name="subject" placeholder="e.g., Mathematics, English" required>
                </div>

                <div class="form-group">
                    <label for="session-notes">Notes (Optional)</label>
                    <textarea id="session-notes" name="notes" placeholder="Any special requests or topics to cover"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Request Session</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>