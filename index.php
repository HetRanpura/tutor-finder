<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TutorFinder - Find Your Perfect Home Tutor</title>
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

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Learn From Expert Tutors</h1>
            <p>Connect with experienced home tutors and master your subjects with personalized learning paths</p>
            
            <?php if(!$user): ?>
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
                    <a href="tutors.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Find a Tutor</a>
                    <a href="signup.php" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1.1rem;">Become a Tutor</a>
                </div>
            <?php else: ?>
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
                    <a href="tutors.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Browse Tutors</a>
                    <a href="<?php echo $user['type'] === 'student' ? 'dashboard-student.php' : 'dashboard-tutor.php'; ?>" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1.1rem;">My Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section style="padding: 4rem 2rem; background: white;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <h2 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 1rem;">Why Choose TutorFinder?</h2>
                <p style="font-size: 1.2rem; color: var(--text-light);">Everything you need for effective learning</p>
            </div>

            <div class="grid grid-3">
                <div class="card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">👨‍🏫</div>
                    <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Expert Tutors</h3>
                    <p style="color: var(--text-light);">Connect with experienced and qualified tutors across all subjects and exam boards</p>
                </div>

                <div class="card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📅</div>
                    <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Flexible Scheduling</h3>
                    <p style="color: var(--text-light);">Book sessions at times that suit your schedule with instant confirmation</p>
                </div>

                <div class="card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🎥</div>
                    <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Revision Reels</h3>
                    <p style="color: var(--text-light);">Quick revision videos for last-minute exam preparation and concept clarity</p>
                </div>

                <div class="card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">⭐</div>
                    <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Verified Ratings</h3>
                    <p style="color: var(--text-light);">Read genuine reviews from other students to find the perfect match</p>
                </div>

                <div class="card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💬</div>
                    <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Direct Communication</h3>
                    <p style="color: var(--text-light);">Easy messaging and profile management for seamless coordination</p>
                </div>

                <div class="card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
                    <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Personalized Learning</h3>
                    <p style="color: var(--text-light);">Customized lesson plans tailored to your learning pace and goals</p>
                </div>
            </div>
        </div>
    </section>

    <!-- STATISTICS SECTION -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
        <div class="container">
            <div class="grid grid-4">
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 900; margin-bottom: 0.5rem;">500+</div>
                    <p>Expert Tutors</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 900; margin-bottom: 0.5rem;">2500+</div>
                    <p>Active Students</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 900; margin-bottom: 0.5rem;">10K+</div>
                    <p>Sessions Completed</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 900; margin-bottom: 0.5rem;">4.8★</div>
                    <p>Average Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TOP TUTORS SECTION -->
    <section style="padding: 4rem 2rem; background: var(--light);">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 1rem;">Our Top Tutors</h2>
                <p style="font-size: 1.2rem; color: var(--text-light);">Learn from the best educators</p>
            </div>

            <div class="grid grid-3">
                <?php
                // Fetch top tutors
                $result = $conn->query("SELECT u.*, AVG(r.rating) as avg_rating 
                                       FROM users u 
                                       LEFT JOIN reviews r ON u.id = r.tutor_id 
                                       WHERE u.user_type = 'tutor' 
                                       GROUP BY u.id 
                                       ORDER BY u.rating DESC 
                                       LIMIT 6");
                
                if($result && $result->num_rows > 0) {
                    while($tutor = $result->fetch_assoc()) {
                        $tutorId = $tutor['id'];
                        $subjects = $conn->query("SELECT DISTINCT subject FROM tutor_subjects WHERE tutor_id = $tutorId");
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

                    <p style="color: var(--text-light); margin-bottom: 1rem;"><?php echo htmlspecialchars($tutor['bio'] ?: 'Experienced tutor'); ?></p>

                    <div class="subject-tags">
                        <?php 
                        foreach(array_slice($subjectsList, 0, 3) as $subject) {
                            echo '<span class="tag">' . htmlspecialchars($subject) . '</span>';
                        }
                        ?>
                    </div>

                    <a href="tutors.php?view=<?php echo $tutor['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">View Profile</a>
                </div>
                <?php
                    }
                }
                ?>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="tutors.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Browse All Tutors</a>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%); color: white; text-align: center;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Ready to Excel in Your Studies?</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">Join thousands of students already learning with our expert tutors</p>
            
            <?php if(!$user): ?>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="signup.php?type=student" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Sign Up as Student</a>
                    <a href="signup.php?type=tutor" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1.1rem;">Become a Tutor</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- FOOTER -->
    <footer style="background: var(--dark); color: white; padding: 2rem; text-align: center;">
        <div class="container">
            <p>&copy; 2026 TutorFinder. All rights reserved. | Empowering Education</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>