<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if(!$user || $user['type'] !== 'student') {
    header('Location: login.php');
    exit;
}

$student_id = $user['id'];
$profile = $auth->getUserProfile($student_id);

// Get scheduled sessions
$schedules = $conn->query("
    SELECT s.*, u.name as tutor_name, u.rating 
    FROM schedules s
    JOIN users u ON s.tutor_id = u.id
    WHERE s.student_id = $student_id
    ORDER BY s.scheduled_date DESC
");

// Get available tutors for recommendations
$tutors = $conn->query("
    SELECT u.*, COUNT(DISTINCT ts.subject) as subject_count, AVG(r.rating) as avg_rating
    FROM users u
    LEFT JOIN tutor_subjects ts ON u.id = ts.tutor_id
    LEFT JOIN reviews r ON u.id = r.tutor_id
    WHERE u.user_type = 'tutor'
    GROUP BY u.id
    ORDER BY u.rating DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - TutorFinder</title>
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
                <li><a href="dashboard-student.php" class="active">📊 Dashboard</a></li>
                <li><a href="tutors.php">👨‍🏫 Find Tutors</a></li>
                <li><a href="#" onclick="openModal('scheduleModal')">📅 My Sessions</a></li>
                <li><a href="reels.php">🎥 Revision Reels</a></li>
                <li><a href="#" onclick="editProfile()">👤 My Profile</a></li>
                <li><a href="#" onclick="logout()">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="content-header">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p>Manage your tutoring sessions and find expert tutors</p>
            </div>

            <!-- STATISTICS -->
            <div class="grid grid-4" style="margin-bottom: 3rem;">
                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--primary); margin-bottom: 0.5rem;">📚</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php 
                        $scheduled_count = $conn->query("SELECT COUNT(*) as count FROM schedules WHERE student_id = $student_id")->fetch_assoc();
                        echo $scheduled_count['count']; 
                        ?>
                    </div>
                    <p style="color: var(--text-light);">Scheduled Sessions</p>
                </div>

                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--success); margin-bottom: 0.5rem;">✅</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php 
                        $completed_count = $conn->query("SELECT COUNT(*) as count FROM schedules WHERE student_id = $student_id AND status = 'completed'")->fetch_assoc();
                        echo $completed_count['count']; 
                        ?>
                    </div>
                    <p style="color: var(--text-light);">Completed Sessions</p>
                </div>

                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--warning); margin-bottom: 0.5rem;">⏳</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php 
                        $pending_count = $conn->query("SELECT COUNT(*) as count FROM schedules WHERE student_id = $student_id AND status = 'pending'")->fetch_assoc();
                        echo $pending_count['count']; 
                        ?>
                    </div>
                    <p style="color: var(--text-light);">Pending Confirmations</p>
                </div>

                <div class="card text-center">
                    <div style="font-size: 2.5rem; color: var(--accent); margin-bottom: 0.5rem;">⭐</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--dark);">
                        <?php echo round($profile['rating'], 1); ?>
                    </div>
                    <p style="color: var(--text-light);">Your Rating</p>
                </div>
            </div>

            <!-- UPCOMING SESSIONS -->
            <section style="margin-bottom: 3rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="font-size: 1.8rem; color: var(--dark);">📅 Your Sessions</h2>
                    <a href="tutors.php" class="btn btn-primary">Book New Session</a>
                </div>

                <?php if($schedules && $schedules->num_rows > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>Tutor</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($schedule = $schedules->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($schedule['tutor_name']); ?></strong></td>
                                        <td><?php echo date('M d, Y', strtotime($schedule['scheduled_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($schedule['start_time'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $schedule['status']; ?>">
                                                <?php echo ucfirst($schedule['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;" 
                                                    onclick="cancelSchedule(<?php echo $schedule['id']; ?>)">Cancel</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="card" style="text-align: center; padding: 3rem;">
                        <p style="color: var(--text-light); font-size: 1.1rem;">No sessions scheduled yet</p>
                        <a href="tutors.php" class="btn btn-primary" style="margin-top: 1rem;">Find a Tutor</a>
                    </div>
                <?php endif; ?>
            </section>

            <!-- RECOMMENDED TUTORS -->
            <section>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="font-size: 1.8rem; color: var(--dark);">👨‍🏫 Recommended Tutors</h2>
                    <a href="tutors.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">View All</a>
                </div>

                <div class="grid grid-3">
                    <?php while($tutor = $tutors->fetch_assoc()): ?>
                        <div class="card tutor-card">
                            <div class="tutor-info">
                                <div class="tutor-avatar">
                                    <?php 
                                    $initials = implode('', array_map(fn($w) => $w[0] ?? '', explode(' ', $tutor['name'])));
                                    echo strtoupper(substr($initials, 0, 2));
                                    ?>
                                </div>
                                <div class="tutor-details">
                                    <h3><?php echo htmlspecialchars($tutor['name']); ?></h3>
                                    <div class="rating">
                                        <?php 
                                        $rating = round($tutor['rating'] ?? 0, 1);
                                        for($i = 0; $i < 5; $i++) {
                                            if($i < floor($rating)) {
                                                echo '<span class="star">⭐</span>';
                                            }
                                        }
                                        echo " " . $rating;
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <p style="color: var(--text-light); margin-bottom: 1rem; font-size: 0.9rem;">
                                <?php echo htmlspecialchars(substr($tutor['bio'] ?: 'Experienced tutor', 0, 80) . '...'); ?>
                            </p>

                            <a href="tutors.php?view=<?php echo $tutor['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">View Profile</a>
                        </div>
                    <?php endwhile; ?>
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