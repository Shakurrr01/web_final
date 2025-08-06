<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AssetPro - Home</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .motto {
            font-size: 1.3rem;
            color: #218c74;
            margin-bottom: 18px;
            font-style: italic;
        }
        .mission-vision {
            display: flex;
            gap: 32px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .mission-vision > div {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 28px 24px;
            flex: 1 1 320px;
            min-width: 260px;
        }
        .carousel {
            width: 100%;
            max-width: 600px;
            margin: 0 auto 32px auto;
            position: relative;
        }
        .carousel img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(26,138,123,0.7);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 2;
        }
        .carousel-btn.left { left: 10px; }
        .carousel-btn.right { right: 10px; }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="logo">AssetPro</div>
        <nav>
            <a href="home.php" class="active">Home</a>
            <a href="dashboard.php">Assets</a>
            <a href="dashboard_analytics.php">Dashboard</a>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </header>
    <main class="dashboard-main">
        <div class="motto">Empowering Depots: Efficient, Reliable, and Modern Asset Management</div>
        <div class="mission-vision">
            <div>
                <h2 style="color:#1a8a7b;">Our Mission</h2>
                <p>To provide a user-friendly, innovative, and dynamic platform for managing, tracking, and reporting assets, ensuring operational excellence and transparency for depots and organizations.</p>
            </div>
            <div>
                <h2 style="color:#1a8a7b;">Our Vision</h2>
                <p>To be the leading digital solution for asset management, driving efficiency and informed decision-making in every depot and organization we serve.</p>
            </div>
        </div>
        <div class="carousel">
            <button class="carousel-btn left" onclick="prevSlide()">&#8592;</button>
            <img id="carouselImg" src="https://as2.ftcdn.net/v2/jpg/09/16/22/27/1000_F_916222773_AhTMkNoPIiBkFnUxLrbPMrxzSeldm1hV.jpg" alt="AssetPro Carousel">
            <button class="carousel-btn right" onclick="nextSlide()">&#8594;</button>
        </div>
        <div style="color:#888; font-size:1.05rem; text-align:center;">Welcome to AssetPro! Your trusted partner in asset management.</div>
    </main>
    <footer class="main-footer">
        <div class="footer-links">
            <a href="home.php">Home</a> |
            <a href="dashboard.php">Assets</a> |
            <a href="dashboard_analytics.php">Dashboard</a> |
            <a href="logout.php">Logout</a>
        </div>
        <div class="footer-copy">&copy; Inezayase Isabelle 2025</div>
    </footer>
    <script>
        // Simple JS carousel
        const images = [
            'https://as2.ftcdn.net/v2/jpg/09/16/22/27/1000_F_916222773_AhTMkNoPIiBkFnUxLrbPMrxzSeldm1hV.jpg',
            'https://as2.ftcdn.net/v2/jpg/14/96/47/63/1000_F_1496476346_Kip46hc5IwWBXXrC1Pub6r25bYOgjAFH.jpg',
            'https://as1.ftcdn.net/v2/jpg/09/76/00/02/1000_F_976000207_J6hXMwJgSV6ltLHQ0IAzYD5E70KVYGim.jpg'
        ];
        let current = 0;
        function showSlide(idx) {
            current = (idx + images.length) % images.length;
            document.getElementById('carouselImg').src = images[current];
        }
        function prevSlide() { showSlide(current - 1); }
        function nextSlide() { showSlide(current + 1); }
    </script>
</body>
</html> 