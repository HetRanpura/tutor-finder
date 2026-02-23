<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if(!$user || $user['type'] !== 'tutor') {
    header('Location: login.php');
    exit;
}

$tutor_id = $user['id'];
$profile = $auth->getUserProfile($tutor_id);

// Get subjects taught
$subjects = $conn->query("SELECT * FROM tutor_subjects WHERE tutor_id = $tutor_id");

// Get scheduled sessions
$schedules = $conn->query("
    SELECT s.*, u.name as student_name, u.email, u.phone
    FROM schedules s
    JOIN users u ON s.student_id = u.id
    WHERE s.tutor_id = $tutor_id
    ORDER BY s.scheduled_date DESC
");

// Get reels
$reels = $conn->query("SELECT * FROM reels WHERE tutor_id = $tutor_id ORDER BY created_at DESC");

// Get reviews
$reviews = $conn->query("
    SELECT r.*, u.name as student_name
    FROM reviews r
    JOIN users u ON r.student_id = u.id
    WHERE r.tutor_id = $tutor_id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutor Dashboard - TutorFinder</title>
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
            </nav>
            <div class="auth-buttons">
                <span style="color: white; margin-right: 1rem;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <button class="btn btn-secondary" onclick="logout()">Logout</button>
            </div>
        </div>
    </header>

    <!-- DASHBOARD -->
    <div class="dashboard">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="dashboard-tutor.php" class="active">📊 Dashboard</a></li>
                <li><a href="#" onclick="openModal('scheduleModal')">📅 My Sessions</a></li>
                <li><a href="#" onclick="openModal('reelsModal')">🎥 My Reels</a></li>
                <li><a href="#" onclick="editProfile()">👤 My Profile</a></li>
                <li><a href="#" onclick="logout()">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="content-header">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p>Manage your students, sessions, and revision reels</p>
            </div>

            <!-- STATISTICS -->
            <div class="grid grid-4" style="margin-bottom: 3rem;">
                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--primary); margin-bottom: 0.5rem;">👥</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php 
                        $student_count = $conn->query("SELECT COUNT(DISTINCT student_id) as count FROM schedules WHERE tutor_id = $tutor_id")->fetch_assoc();
                        echo $student_count['count']; 
                        ?>
                    </div>
                    <p style="color: var(--text-light);">Students</p>
                </div>

                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--success); margin-bottom: 0.5rem;">✅</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php 
                        $completed_count = $conn->query("SELECT COUNT(*) as count FROM schedules WHERE tutor_id = $tutor_id AND status = 'completed'")->fetch_assoc();
                        echo $completed_count['count']; 
                        ?>
                    </div>
                    <p style="color: var(--text-light);">Sessions Completed</p>
                </div>

                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--accent); margin-bottom: 0.5rem;">🎥</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php 
                        $reels_count = $conn->query("SELECT COUNT(*) as count FROM reels WHERE tutor_id = $tutor_id")->fetch_assoc();
                        echo $reels_count['count']; 
                        ?>
                    </div>
                    <p style="color: var(--text-light);">Reels Created</p>
                </div>

                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 0.5rem;">⭐</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php echo round($profile['rating'], 1); ?>
                    </div>
                    <p style="color: var(--text-light);">Your Rating</p>
                </div>
            </div>

            <!-- SUBJECTS -->
            <section style="margin-bottom: 3rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="font-size: 1.8rem; color: var(--dark);">📚 Subjects You Teach</h2>
                    <button class="btn btn-primary" onclick="openModal('addSubjectModal')">+ Add Subject</button>
                </div>

                <div class="grid grid-3">
                    <?php while($subject = $subjects->fetch_assoc()): ?>
                        <div class="card">
                            <h3 style="color: var(--dark); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($subject['subject']); ?></h3>
                            <p style="color: var(--text-light); margin-bottom: 0.5rem;">
                                <strong>Experience:</strong> <?php echo $subject['experience_years']; ?> years
                            </p>
                            <p style="color: var(--text-light); margin-bottom: 1rem;">
                                <strong>Rate:</strong> ₹<?php echo $subject['hourly_rate']; ?>/hour
                            </p>
                            <p style="color: var(--text-light); font-size: 0.9rem;">
                                <strong>Qualification:</strong> <?php echo htmlspecialchars($subject['qualification']); ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <!-- UPCOMING SESSIONS -->
            <section style="margin-bottom: 3rem;">
                <h2 style="font-size: 1.8rem; color: var(--dark); margin-bottom: 2rem;">📅 Upcoming Sessions</h2>

                <?php if($schedules && $schedules->num_rows > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($schedule = $schedules->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($schedule['student_name']); ?></strong><br>
                                            <small style="color: var(--text-light);"><?php echo htmlspecialchars($schedule['email']); ?></small>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($schedule['scheduled_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($schedule['start_time'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $schedule['status']; ?>">
                                                <?php echo ucfirst($schedule['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if($schedule['status'] === 'pending'): ?>
                                                <button class="btn btn-success" style="padding: 0.5rem 0.8rem; font-size: 0.9rem;" 
                                                        onclick="updateScheduleStatus(<?php echo $schedule['id']; ?>, 'confirmed')">Confirm</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="card" style="text-align: center; padding: 3rem;">
                        <p style="color: var(--text-light); font-size: 1.1rem;">No sessions scheduled yet</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- STUDENT REVIEWS -->
            <section>
                <h2 style="font-size: 1.8rem; color: var(--dark); margin-bottom: 2rem;">⭐ Student Reviews</h2>

                <div class="grid grid-2">
                    <?php 
                    if($reviews && $reviews->num_rows > 0):
                        while($review = $reviews->fetch_assoc()): 
                    ?>
                        <div class="card">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                <div>
                                    <h4 style="color: var(--dark); margin-bottom: 0.25rem;"><?php echo htmlspecialchars($review['student_name']); ?></h4>
                                    <div style="color: var(--accent);">
                                        <?php for($i = 0; $i < $review['rating']; $i++) echo '⭐'; ?>
                                    </div>
                                </div>
                                <small style="color: var(--text-light);"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                            </div>
                            <p style="color: var(--text);"><?php echo htmlspecialchars($review['comment']); ?></p>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div class="card" style="text-align: center; padding: 2rem;">
                            <p style="color: var(--text-light);">No reviews yet. Great sessions will bring reviews!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <!-- EDIT PROFILE MODAL -->
    <div id="editProfileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Profile</h2>
                <button class="close" onclick="closeModal('editProfileModal')">&times;</button>
            </div>
            <form id="profileForm" method="POST" action="update-profile.php" data-validate>
                <div class="form-group">
                    <label for="edit-name">Name</label>
                    <input type="text" id="edit-name" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="edit-phone">Phone</label>
                    <input type="tel" id="edit-phone" name="phone" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="edit-bio">Bio</label>
                    <textarea id="edit-bio" name="bio"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>