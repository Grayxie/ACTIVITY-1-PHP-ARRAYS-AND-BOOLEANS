<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Portal Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* CSS Variables for Purple/Pink Theme */
        :root {
            --primary-purple: #9b59b6;
            --primary-pink: #e91e63;
            --light-purple: #dda0dd;
            --light-pink: #ffb6c1;
            --dark-purple: #6a1b9a;
            --dark-pink: #c2185b;
            --gradient-purple-pink: linear-gradient(135deg, #9b59b6, #e91e63);
            --gradient-light: linear-gradient(135deg, #dda0dd, #ffb6c1);
            --gradient-pastel: linear-gradient(45deg, #fff5f8, #f0f8ff);
            --shadow-purple: rgba(155, 89, 182, 0.3);
            --shadow-pink: rgba(233, 30, 99, 0.3);
        }

        /* Keyframe Animations */
        @keyframes bubbleFloat {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-20px) scale(1.02); }
        }

        @keyframes sparkle {
            0%, 100% { opacity: 0.7; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.05); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Dancing Script', cursive;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Full-Screen Container */
        .full-screen-container {
            min-height: 100vh;
            width: 100vw;
            position: relative;
            background: var(--gradient-pastel);
        }

        .full-screen-container::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(155, 89, 182, 0.1) 35px, rgba(155, 89, 182, 0.1) 70px),
                repeating-linear-gradient(-45deg, transparent, transparent 35px, rgba(233, 30, 99, 0.1) 35px, rgba(233, 30, 99, 0.1) 70px);
            pointer-events: none;
            z-index: -2;
        }

        .full-screen-container::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 15% 25%, rgba(155, 89, 182, 0.15) 0%, transparent 25%),
                radial-gradient(circle at 85% 75%, rgba(233, 30, 99, 0.15) 0%, transparent 25%),
                radial-gradient(circle at 50% 10%, rgba(221, 160, 221, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 20% 90%, rgba(255, 182, 193, 0.1) 0%, transparent 20%);
            pointer-events: none;
            z-index: -1;
            animation: bubbleFloat 8s ease-in-out infinite;
        }

        /* Main Container Styles */
        .dashboard-container {
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 1;
        }

        /* Header Sections */
        .dashboard-header {
            text-align: center;
            padding: 40px 20px;
            background: var(--gradient-purple-pink);
            border-radius: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px var(--shadow-purple);
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
        }

        .page-title {
            font-family: 'Pacifico', cursive;
            font-size: clamp(2.5rem, 5vw, 4rem);
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 10px;
            animation: sparkle 3s ease-in-out infinite;
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        /* Task Sections */
        .task-section {
            margin: 30px 0;
            animation: fadeInUp 0.8s ease-out;
        }

        .task-title {
            background: var(--gradient-purple-pink);
            color: white;
            padding: 25px;
            border-radius: 25px;
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: bold;
            box-shadow: 0 10px 20px var(--shadow-purple);
            font-family: 'Pacifico', cursive;
        }

        /* Dashboard Specific Styles */
        .welcome-card {
            background: var(--gradient-light);
            border: 3px solid var(--primary-purple);
            border-radius: 25px;
            padding: 40px;
            margin: 20px 0;
            box-shadow: 0 20px 40px var(--shadow-purple);
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        .welcome-header h2 {
            font-family: 'Pacifico', cursive;
            font-size: 2.5rem;
            color: var(--dark-purple);
            margin-bottom: 15px;
        }

        .login-message {
            font-size: 1.3rem;
            color: var(--primary-purple);
            margin-bottom: 25px;
        }

        .user-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .status-badge, .premium-badge {
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: bold;
            color: white;
            box-shadow: 0 5px 10px var(--shadow-purple);
            animation: bubbleFloat 4s ease-in-out infinite;
        }

        .status-badge {
            background: var(--gradient-purple-pink);
        }

        .premium-badge {
            background: linear-gradient(135deg, #ffd700, #ff6347);
        }

        .access-card {
            background: rgba(255, 255, 255, 0.9);
            border: 3px solid var(--primary-purple);
            border-radius: 25px;
            padding: 40px;
            margin: 20px 0;
            box-shadow: 0 20px 40px var(--shadow-purple);
            backdrop-filter: blur(10px);
            animation: slideInRight 0.8s ease-out;
        }

        .access-card h3 {
            font-family: 'Pacifico', cursive;
            color: var(--primary-purple);
            font-size: 1.8rem;
            margin-bottom: 25px;
            text-align: center;
        }

        .features-list .feature-item {
            background: var(--gradient-light);
            color: var(--dark-purple);
            padding: 20px;
            border-radius: 15px;
            margin: 15px 0;
            border: 2px solid var(--primary-purple);
            font-size: 1.2rem;
            box-shadow: 0 5px 10px var(--shadow-purple);
            transition: all 0.3s ease;
        }

        .features-list .feature-item:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 20px var(--shadow-pink);
        }

        .features-list .feature-item.admin {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            color: white;
        }

        .features-list .feature-item.moderator {
            background: linear-gradient(135deg, #4fc3f7, #29b6f6);
            color: white;
        }

        .features-list .feature-item.member {
            background: var(--gradient-purple-pink);
            color: white;
        }

        .features-list .feature-item.premium {
            background: linear-gradient(135deg, #ffd700, #ff6347);
            color: white;
        }

        .features-list .feature-item.guest {
            background: linear-gradient(135deg, #78909c, #90a4ae);
            color: white;
        }

        .notification-card {
            background: var(--gradient-light);
            border: 3px solid var(--primary-pink);
            border-radius: 25px;
            padding: 40px;
            margin: 20px 0;
            box-shadow: 0 20px 40px var(--shadow-pink);
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        .notification-card h3 {
            font-family: 'Pacifico', cursive;
            color: var(--primary-purple);
            font-size: 1.8rem;
            margin-bottom: 25px;
        }

        .notification-setting {
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .notification-setting.email {
            background: linear-gradient(135deg, #e8f5e8, #f0fff0);
            border: 3px solid #4caf50;
        }

        .notification-setting.sms {
            background: linear-gradient(135deg, #e3f2fd, #f0f8ff);
            border: 3px solid #2196f3;
        }

        .notification-setting.both {
            background: linear-gradient(135deg, #f3e5f5, #faf0ff);
            border: 3px solid var(--primary-purple);
        }

        .notification-setting.none {
            background: linear-gradient(135deg, #ffebee, #fff5f5);
            border: 3px solid #f44336;
        }

        .notification-setting.invalid {
            background: linear-gradient(135deg, #fff3e0, #fffaf0);
            border: 3px solid #ff9800;
        }

        .notification-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .notification-setting h4 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            font-family: 'Pacifico', cursive;
        }

        .notification-setting p {
            font-size: 1.2rem;
        }

        .notification-setting.email .notification-icon,
        .notification-setting.email h4 {
            color: #2e7d32;
        }

        .notification-setting.email p {
            color: #388e3c;
        }

        .notification-setting.sms .notification-icon,
        .notification-setting.sms h4 {
            color: #1565c0;
        }

        .notification-setting.sms p {
            color: #1976d2;
        }

        .notification-setting.both .notification-icon,
        .notification-setting.both h4 {
            color: #6a1b9a;
        }

        .notification-setting.both p {
            color: #7b1fa2;
        }

        .notification-setting.none .notification-icon,
        .notification-setting.none h4 {
            color: #c62828;
        }

        .notification-setting.none p {
            color: #d32f2f;
        }

        .notification-setting.invalid .notification-icon,
        .notification-setting.invalid h4 {
            color: #ef6c00;
        }

        .notification-setting.invalid p {
            color: #ef6c00;
        }

        /* Footer Sections */
        .footer-section {
            background: var(--gradient-purple-pink);
            text-align: center;
            padding: 30px;
            color: white;
            font-family: 'Pacifico', cursive;
            font-size: 1.5rem;
            border-radius: 25px;
            margin-top: 40px;
            box-shadow: 0 15px 30px var(--shadow-purple);
            animation: fadeInUp 0.8s ease-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }
            
            .user-badges {
                flex-direction: column;
                align-items: center;
            }
            
            .back-button {
                position: relative;
                margin-bottom: 20px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-header {
                padding: 20px 10px;
            }
            
            .task-title {
                font-size: 1.4rem;
                padding: 20px;
            }
            
            .welcome-card, .access-card, .notification-card {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="full-screen-container">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <a href="index.html" class="back-button">
                    <i class="fas fa-arrow-left"></i> Back to Portal
                </a>
                <h1 class="page-title">
                    <i class="fas fa-tachometer-alt"></i>
                    Community Portal Dashboard
                    <i class="fas fa-tachometer-alt"></i>
                </h1>
            </div>

<?php
echo '<div class="task-section" id="task1">';
echo '<div class="task-title">';
echo '<i class="fas fa-user-circle"></i>';
echo 'Task 1: Personal Welcome Center';
echo '</div>';

$username = "gabbitot";
$role = "member";
$isActive = true;
$isPremium = true;
$lastLoginDaysAgo = 1;

$welcomeMessage = ($role === "administrator") ? "Welcome, Administrator!" : "Welcome, " . $username . "!";
$loginMessage = ($lastLoginDaysAgo <= 1) ? "You logged in recently." : "It's been a while since your last visit.";

echo '<div class="welcome-card">';
echo '<div class="welcome-header">';
echo '<h2><i class="fas fa-hand-sparkles"></i> ' . $welcomeMessage . '</h2>';
echo '<p class="login-message">' . $loginMessage . '</p>';
echo '</div>';
echo '<div class="user-badges">';
echo '<div class="status-badge">';
echo '<i class="fas fa-check-circle"></i>';
echo 'Active User';
echo '</div>';
if ($isPremium) {
    echo '<div class="premium-badge">';
    echo '<i class="fas fa-crown"></i>';
    echo 'Premium Member';
    echo '</div>';
}
echo '</div>';
echo '</div>';
echo '</div>';

echo '<div class="task-section" id="task2">';
echo '<div class="task-title">';
echo '<i class="fas fa-key"></i>';
echo 'Task 2: Your Access Level';
echo '</div>';

echo '<div class="access-card">';
echo '<h3><i class="fas fa-unlock"></i> Available Features:</h3>';
echo '<div class="features-list">';

if (!$isActive) {
    echo '<div class="feature-item inactive">';
    echo '<i class="fas fa-exclamation-triangle"></i>';
    echo 'Account is inactive. Please contact support.';
    echo '</div>';
} else {
    if ($role === "administrator") {
        echo '<div class="feature-item admin">';
        echo '<i class="fas fa-crown"></i>';
        echo 'Full administrative access granted.';
        echo '</div>';
        echo '<div class="feature-item admin">';
        echo '<i class="fas fa-cogs"></i>';
        echo 'Access to all features and admin panel.';
        echo '</div>';
    } else if ($role === "moderator") {
        echo '<div class="feature-item moderator">';
        echo '<i class="fas fa-shield-alt"></i>';
        echo 'Moderator access granted.';
        echo '</div>';
        echo '<div class="feature-item moderator">';
        echo '<i class="fas fa-tools"></i>';
        echo 'Access to Forum Posts, Profile Editor, and Moderation Tools.';
        echo '</div>';
        if ($isPremium) {
            echo '<div class="feature-item premium">';
            echo '<i class="fas fa-star"></i>';
            echo 'Premium moderation features unlocked!';
            echo '</div>';
        }
    } else if ($role === "member") {
        echo '<div class="feature-item member">';
        echo '<i class="fas fa-users"></i>';
        echo 'Access to Forum Posts and Profile Editor.';
        echo '</div>';
        if ($isPremium) {
            echo '<div class="feature-item premium">';
            echo '<i class="fas fa-gem"></i>';
            echo 'Premium content library unlocked!';
            echo '</div>';
        }
    } else {
        echo '<div class="feature-item guest">';
        echo '<i class="fas fa-user"></i>';
        echo 'Guest access only. Please register for more features.';
        echo '</div>';
    }
}
echo '</div>';
echo '</div>';
echo '</div>';

echo '<div class="task-section" id="task3">';
echo '<div class="task-title">';
echo '<i class="fas fa-bell"></i>';
echo 'Task 3: Notification Settings';
echo '</div>';

$notificationPreference = "email";

echo '<div class="notification-card">';
echo '<h3><i class="fas fa-cog"></i> Current Settings:</h3>';

switch ($notificationPreference) {
    case "email":
        echo '<div class="notification-setting email">';
        echo '<div class="notification-icon">';
        echo '<i class="fas fa-envelope"></i>';
        echo '</div>';
        echo '<h4>Email notifications are enabled.</h4>';
        echo '<p>You\'ll receive updates via email!</p>';
        echo '</div>';
        break;
    case "sms":
        echo '<div class="notification-setting sms">';
        echo '<div class="notification-icon">';
        echo '<i class="fas fa-sms"></i>';
        echo '</div>';
        echo '<h4>SMS notifications are enabled.</h4>';
        echo '<p>You\'ll receive text messages!</p>';
        echo '</div>';
        break;
    case "both":
        echo '<div class="notification-setting both">';
        echo '<div class="notification-icon">';
        echo '<i class="fas fa-bell"></i>';
        echo '</div>';
        echo '<h4>Both email and SMS notifications are enabled.</h4>';
        echo '<p>You\'ll get all updates!</p>';
        echo '</div>';
        break;
    case "none":
        echo '<div class="notification-setting none">';
        echo '<div class="notification-icon">';
        echo '<i class="fas fa-bell-slash"></i>';
        echo '</div>';
        echo '<h4>All notifications are disabled.</h4>';
        echo '<p>Quiet mode is on.</p>';
        echo '</div>';
        break;
    default:
        echo '<div class="notification-setting invalid">';
        echo '<div class="notification-icon">';
        echo '<i class="fas fa-exclamation-circle"></i>';
        echo '</div>';
        echo '<h4>Invalid notification preference. Please check your settings.</h4>';
        echo '</div>';
        break;
}
echo '</div>';
echo '</div>';

echo '<div class="footer-section">';
echo '<i class="fas fa-heart"></i>';
echo 'Thanks for using Community Portal!';
echo '<i class="fas fa-heart"></i>';
echo '</div>';
echo '</div>';
echo '</div>';
?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.feature-item, .back-button, .user-badges > div');
            items.forEach(item => {
                item.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    ripple.style.position = 'absolute';
                    ripple.style.borderRadius = '50%';
                    ripple.style.background = 'rgba(255, 255, 255, 0.3)';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple-animation 0.6s linear';
                    ripple.style.pointerEvents = 'none';
                    this.appendChild(ripple);
                    
                    const style = document.createElement('style');
                    style.textContent = `
                        @keyframes ripple-animation {
                            to {
                                transform: scale(4);
                                opacity: 0;
                            }
                        }
                    `;
                    document.head.appendChild(style);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });
    </script>
</body>
</html>