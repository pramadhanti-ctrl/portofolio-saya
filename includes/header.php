<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $pageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
        /* ============================================================
           GLOBAL RESET
           ============================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            overflow-x: hidden;
            width: 100%;
            background: #f8f9fc;
            padding-top: 80px;
        }
        
        /* ============================================================
           NAVBAR - FULL WIDTH & ELEGAN
           ============================================================ */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 1px 30px rgba(0, 0, 0, 0.04);
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            z-index: 1000;
            padding: 0;
            transition: all 0.3s ease;
        }
        
        .navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }
        
        /* ============================================================
           LOGO - TANPA TITIK, NAMA LENGKAP
           ============================================================ */
        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #0F172A;
            text-decoration: none;
            letter-spacing: -0.3px;
            transition: color 0.3s ease;
        }
        
        .logo:hover {
            color: #6C5CE7;
        }
        
        /* ============================================================
           NAV MENU
           ============================================================ */
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .nav-menu ul {
            display: flex;
            gap: 32px;
            list-style: none;
        }
        
        .nav-menu ul li a {
            font-size: 14px;
            font-weight: 500;
            color: #64748B;
            transition: all 0.3s ease;
            position: relative;
            padding: 4px 0;
            text-decoration: none;
            letter-spacing: 0.3px;
        }
        
        .nav-menu ul li a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #6C5CE7;
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .nav-menu ul li a:hover::after,
        .nav-menu ul li a.active::after {
            width: 100%;
        }
        
        .nav-menu ul li a:hover,
        .nav-menu ul li a.active {
            color: #0F172A;
        }
        
        .btn-download {
            background: #0F172A;
            color: white;
            padding: 10px 28px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
            letter-spacing: 0.3px;
        }
        
        .btn-download:hover {
            background: #6C5CE7;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(108, 92, 231, 0.3);
        }
        
        /* Hamburger Menu - Mobile */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
            background: none;
            border: none;
        }
        
        .hamburger span {
            width: 28px;
            height: 2px;
            background: #0F172A;
            border-radius: 2px;
            transition: all 0.3s ease;
            display: block;
        }
        
        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }
        
        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }
        
        /* ============================================================
           MAIN CONTENT
           ============================================================ */
        .main-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 50px !important;
            width: 100%;
            overflow-x: hidden;
        }
        
        /* ============================================================
           RESPONSIVE
           ============================================================ */
        @media (max-width: 992px) {
            .navbar-inner {
                padding: 0 30px;
                height: 70px;
            }
            
            .logo {
                font-size: 20px;
            }
            
            .nav-menu ul {
                gap: 24px;
            }
            
            .nav-menu ul li a {
                font-size: 13px;
            }
            
            .main-content {
                padding: 0 35px !important;
            }
            
            html, body {
                padding-top: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .navbar-inner {
                padding: 0 20px;
                height: 65px;
            }
            
            .logo {
                font-size: 18px;
            }
            
            .hamburger {
                display: flex;
            }
            
            .nav-menu {
                position: absolute;
                top: 65px;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                padding: 20px 30px;
                flex-direction: column;
                gap: 15px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
                border-bottom: 1px solid rgba(0, 0, 0, 0.03);
                display: none;
                animation: slideDown 0.3s ease;
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .nav-menu ul {
                flex-direction: column;
                gap: 12px;
                width: 100%;
            }
            
            .nav-menu ul li a {
                font-size: 15px;
                display: block;
                padding: 8px 0;
            }
            
            .btn-download {
                width: 100%;
                justify-content: center;
                padding: 12px;
                font-size: 14px;
            }
            
            .main-content {
                padding: 0 20px !important;
            }
            
            html, body {
                padding-top: 65px;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-inner {
                padding: 0 16px;
                height: 60px;
            }
            
            .logo {
                font-size: 16px;
            }
            
            .nav-menu {
                top: 60px;
                padding: 16px 20px;
            }
            
            .nav-menu ul li a {
                font-size: 14px;
                padding: 6px 0;
            }
            
            .btn-download {
                font-size: 13px;
                padding: 10px;
            }
            
            .main-content {
                padding: 0 16px !important;
            }
            
            html, body {
                padding-top: 60px;
            }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<!-- ============================================================
   NAVBAR - FULL WIDTH
   ============================================================ -->
<nav class="navbar">
    <div class="navbar-inner">
        <a href="?page=home" class="logo">Adrian Rizky</a>
        
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="?page=home" class="<?= $page == 'home' ? 'active' : '' ?>">Home</a></li>
                <li><a href="?page=about" class="<?= $page == 'about' ? 'active' : '' ?>">About</a></li>
                <li><a href="?page=services" class="<?= $page == 'services' ? 'active' : '' ?>">Services</a></li>
                <li><a href="?page=projects" class="<?= $page == 'projects' ? 'active' : '' ?>">Projects</a></li>
                <li><a href="?page=contact" class="<?= $page == 'contact' ? 'active' : '' ?>">Contact</a></li>
            </ul>
            <a href="#" class="btn-download">
                Download CV <i class="fa-solid fa-arrow-down-long"></i>
            </a>
        </div>
    </div>
</nav>

<!-- ============================================================
   MAIN CONTENT
   ============================================================ -->
<div class="main-content"></div>