<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities Portal - Mary Grace E. Tumpang BSIT-204</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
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

        .main-container {
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 1;
        }

        .header-section {
            text-align: center;
            padding: 40px 20px;
            background: var(--gradient-purple-pink);
            border-radius: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px var(--shadow-purple);
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s ease-out;
        }

        .main-title {
            font-family: 'Pacifico', cursive;
            font-size: clamp(2.5rem, 5vw, 4rem);
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 10px;
            animation: sparkle 3s ease-in-out infinite;
        }

        .subtitle {
            font-size: 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
        }

        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin: 40px 0;
            flex: 1;
        }

        .activity-card {
            background: var(--gradient-light);
            border: 3px solid var(--primary-purple);
            border-radius: 25px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 15px 30px var(--shadow-purple);
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .activity-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .activity-card:hover::before {
            opacity: 1;
        }

        .activity-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px var(--shadow-pink);
            background: var(--gradient-purple-pink);
            color: white;
        }

        .activity-icon {
            font-size: 4rem;
            color: var(--primary-purple);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .activity-card:hover .activity-icon {
            color: white;
            transform: scale(1.1);
        }

        .activity-card h2 {
            font-family: 'Pacifico', cursive;
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--dark-purple);
            transition: color 0.3s ease;
        }

        .activity-card:hover h2 {
            color: white;
        }

        .activity-card p {
            font-size: 1.2rem;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            background: var(--gradient-purple-pink);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 8px 16px var(--shadow-purple);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-family: 'Dancing Script', cursive;
        }

        .button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.3s ease;
        }

        .button:hover::before {
            width: 300px;
            height: 300px;
        }

        .button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px var(--shadow-pink);
        }

        /* Features Section */
        .features-section {
            margin-top: 40px;
            text-align: center;
            animation: slideInRight 0.8s ease-out;
        }

        .features-section h3 {
            font-family: 'Pacifico', cursive;
            font-size: 2rem;
            color: var(--primary-purple);
            margin-bottom: 30px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid var(--light-purple);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .feature-item:hover {
            background: var(--gradient-light);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow-purple);
        }

        .feature-item i {
            font-size: 2rem;
            color: var(--primary-purple);
            margin-bottom: 10px;
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 10px;
            }
            
            .activities-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .activity-card {
                padding: 25px;
            }
            
            .main-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .header-section {
                padding: 20px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="full-screen-container">
        <div class="main-container">
            <div class="header-section">
                <h1 class="main-title">
                    <i class="fas fa-star"></i>
                    Activities Portal
                    <i class="fas fa-star"></i>
                </h1>
                <p class="subtitle">by Mary Grace E. Tumpang - BSIT-204</p>
            </div>
            
            <div class="activities-grid">
                <div class="activity-card">
                    <div class="activity-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h2>Activity 1: GadgetGrove Catalog</h2>
                    <p>Explore our amazing product catalog with arrays, featuring wireless gadgets and tech accessories.</p>
                    <a href="act1.php" class="button">
                        <i class="fas fa-play"></i>
                        Launch Catalog
                    </a>
                </div>
                
                <div class="activity-card">
                    <div class="activity-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2>Activity 2: Community Dashboard</h2>
                    <p>Access your personalized dashboard with user roles, notifications, and premium features.</p>
                    <a href="act2.php" class="button">
                        <i class="fas fa-play"></i>
                        Open Dashboard
                    </a>
                </div>
            </div>
            
            <div class="features-section">
                <h3>Portal Features</h3>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-palette"></i>
                        <span>Purple & Pink Theme</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-expand"></i>
                        <span>Full-Screen Layouts</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Responsive Design</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-magic"></i>
                        <span>Animated Elements</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.button, .activity-card');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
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