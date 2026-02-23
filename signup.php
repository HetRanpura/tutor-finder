<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if($user) {
    header('Location: ' . ($user['type'] === 'student' ? 'dashboard-student.php' : 'dashboard-tutor.php'));
    exit;
}

$message = '';
$error = '';
$user_type = isset($_GET['type']) && in_array($_GET['type'], ['student', 'tutor']) ? $_GET['type'] : '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->register(
        $_POST['name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['password'] ?? '',
        $_POST['confirm_password'] ?? '',
        $_POST['user_type'] ?? '',
        $_POST['phone'] ?? ''
    );
    
    if($result['success']) {
        $message = $result['message'];
        header("refresh:2;url=login.php");
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - TutorFinder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); min-height: 100vh;">
    <!-- HEADER -->
    <header>
        <div class="container">
            <a href="index.php" class="logo">
                <span>📚</span> TutorFinder
            </a>
            <nav>
                <a href="index.php">Home</a>
                <a href="tutors.php">Find Tutors</a>
            </nav>
            <div class="auth-buttons">
                <a href="login.php" class="btn btn-secondary">Login</a>
            </div>
        </div>
    </header>

    <section class="hero-section">
        <div class="container">
            <div style="max-width: 600px; margin: 0 auto;">
                <div class="card" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <h1 style="font-size: 2rem; color: var(--dark); margin-bottom: 0.5rem;">Create Your Account</h1>
                        <p style="color: var(--text-light);">Join TutorFinder and start your learning journey</p>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <?php if($message): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <form method="POST" data-validate>
                        <div class="form-group">
                            <label>I am a:</label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: normal; padding: 1rem; border: 2px solid var(--border); border-radius: 8px; transition: all 0.3s ease;"
                                       id="student-label">
                                    <input type="radio" name="user_type" value="student" 
                                           <?php echo $user_type === 'student' ? 'checked' : ''; ?> 
                                           style="cursor: pointer; width: 20px; height: 20px;" required>
                                    <span>Student</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: normal; padding: 1rem; border: 2px solid var(--border); border-radius: 8px; transition: all 0.3s ease;"
                                       id="tutor-label">
                                    <input type="radio" name="user_type" value="tutor" 
                                           <?php echo $user_type === 'tutor' ? 'checked' : ''; ?> 
                                           style="cursor: pointer; width: 20px; height: 20px;" required>
                                    <span>Tutor</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="9876543210">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
                            <small style="color: var(--text-light); margin-top: 0.5rem; display: block;">
                                Password must be at least 6 characters long
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">Create Account</button>

                        <div style="text-align: center; margin-top: 1.5rem;">
                            <p style="color: var(--text-light);">Already have an account? 
                                <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Login here</a>
                            </p>
                        </div>
                    </form>
                </div>

                <!-- Info Cards -->
                <div class="grid grid-2" style="margin-top: 2rem;">
                    <div class="card" style="text-align: center; background: rgba(255, 255, 255, 0.9);">
                        <div style="font-size: 2rem; margin-bottom: 1rem;">👨‍🎓</div>
                        <h3 style="color: var(--dark); margin-bottom: 0.5rem;">For Students</h3>
                        <p style="color: var(--text-light); font-size: 0.9rem;">Find qualified tutors, schedule sessions, and track your progress</p>
                    </div>

                    <div class="card" style="text-align: center; background: rgba(255, 255, 255, 0.9);">
                        <div style="font-size: 2rem; margin-bottom: 1rem;">👨‍🏫</div>
                        <h3 style="color: var(--dark); margin-bottom: 0.5rem;">For Tutors</h3>
                        <p style="color: var(--text-light); font-size: 0.9rem;">Share your expertise, manage students, and create revision reels</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
    <script>
        // Radio button styling
        document.querySelectorAll('input[name="user_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('[id$="-label"]').forEach(label => {
                    label.style.borderColor = 'var(--border)';
                    label.style.background = 'white';
                });
                if(this.value === 'student') {
                    document.getElementById('student-label').style.borderColor = 'var(--primary)';
                    document.getElementById('student-label').style.background = 'rgba(99, 102, 241, 0.05)';
                } else {
                    document.getElementById('tutor-label').style.borderColor = 'var(--primary)';
                    document.getElementById('tutor-label').style.background = 'rgba(99, 102, 241, 0.05)';
                }
            });
        });
    </script>
</body>
</html>