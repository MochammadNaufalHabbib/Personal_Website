<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Website</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===============================
           CSS VARIABLES & RESET
           =============================== */
        :root {
            --primary-color: #00fff5;
            --secondary-color: #ff00ff;
            --bg-color: #0a0a0a;
            --bg-secondary: #141414;
            --text-color: #ffffff;
            --text-secondary: #b0b0b0;
            --card-bg: #1a1a1a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* ===============================
           NAVIGATION
           =============================== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            font-size: 1rem;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* ===============================
           HERO SECTION
           =============================== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 1rem 2rem;
            background: radial-gradient(ellipse at center, #1a1a2e 0%, var(--bg-color) 70%);
        }

        .hero-content {
            max-width: 600px;
        }

        .hero-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 2rem;
            position: relative;
            overflow: visible;
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color), var(--primary-color));
            z-index: -1;
            animation: glow 3s linear infinite;
        }

        @keyframes glow {
            0% {
                filter: blur(10px);
                opacity: 0.8;
            }
            50% {
                filter: blur(20px);
                opacity: 1;
            }
            100% {
                filter: blur(10px);
                opacity: 0.8;
            }
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--bg-color);
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero .tagline {
            font-size: 1.5rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .hero .subtitle {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 2rem;
        }

        .hero-text {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        /* Social Media Icons */
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .social-icons a {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--card-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .social-icons a:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            box-shadow: 0 0 20px rgba(0, 255, 245, 0.3);
        }

        .social-icons a.instagram:hover {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }

        .social-icons a.whatsapp:hover {
            background: #25D366;
        }

        .social-icons a.tiktok:hover {
            background: #000000;
            border-color: #ff0050;
        }

        .social-icons a.linkedin:hover {
            background: #0077b5;
        }

        /* CTA Button */
        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: var(--bg-color);
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 245, 0.4);
        }

        /* ===============================
           SECTION STYLES
           =============================== */
        section {
            padding: 5rem 5%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: var(--primary-color);
        }

        /* ===============================
           ABOUT SECTION
           =============================== */
        #about {
            background: var(--bg-secondary);
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .about-content p {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .about-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .info-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
        }

        .info-card i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .info-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .info-card p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* ===============================
           SKILLS SECTION
           =============================== */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .skill-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .skill-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            box-shadow: 0 0 20px rgba(0, 255, 245, 0.2);
        }

        .skill-card h3 {
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .skill-tag {
            padding: 0.5rem 1rem;
            background: rgba(0, 255, 245, 0.1);
            border: 1px solid var(--primary-color);
            border-radius: 20px;
            font-size: 0.9rem;
            color: var(--primary-color);
        }

        /* ===============================
           PORTFOLIO SECTION
           =============================== */
        #portfolio {
            background: var(--bg-secondary);
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .portfolio-card {
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .portfolio-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            box-shadow: 0 0 30px rgba(0, 255, 245, 0.2);
        }

        .portfolio-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #1a1a2e, #16213e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--text-secondary);
        }

        .portfolio-content {
            padding: 1.5rem;
        }

        .portfolio-content h3 {
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }

        .portfolio-content p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .portfolio-link {
            color: var(--secondary-color);
            font-weight: 600;
            transition: color 0.3s;
        }

        .portfolio-link:hover {
            color: var(--primary-color);
        }

        /* ===============================
           CONTACT SECTION
           =============================== */
        .contact-content {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }

        .contact-content p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: var(--text-secondary);
        }

        .contact-item i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        .contact-item a {
            transition: color 0.3s;
        }

        .contact-item a:hover {
            color: var(--primary-color);
        }

        /* ===============================
           FOOTER
           =============================== */
        footer {
            padding: 2rem;
            text-align: center;
            background: var(--bg-secondary);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        footer p {
            color: var(--text-secondary);
        }

        /* ===============================
           RESPONSIVE
           =============================== */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero .tagline {
                font-size: 1.2rem;
            }

            .hero-image {
                width: 150px;
                height: 150px;
            }

            section {
                padding: 3rem 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .about-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">Portfolio</a>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#portfolio">Portfolio</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <div class="hero-image">
                <!-- Foto Profil -->
                <img src="https://lh3.googleusercontent.com/pw/AP1GczPI-OdABUcpQQe8tlqGSXJOZ-zfjYZD9x5TFT9GF9feaAp1kTQgi83V_eRaEPJEUhywaZDTpD9J6OAtMEvsFDqpVC93ex5f8UZa9U0qFk4hu7T5yECsPLoNNt-ItliFgk-pjOFIjAP0UysdbSQYH7QF=w610-h915-s-no-gm?authuser=0" alt="Profile Photo">
            </div>
            <h1>Mochammad Naufal Habbib</h1>
            <p class="tagline">Web Developer | I am an undergraduate student in Information Systems</p>
            <p class="hero-text">Hello, It's Me</p>
            
            <!-- Social Media Icons -->
            <div class="social-icons">
                <a href="https://www.instagram.com/nflhbbib_?igsh=YWE0NXM0YWhiYXM5" target="_blank" class="instagram" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://wa.me/qr/KDNCNXF3XIXHN1" target="_blank" class="whatsapp" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.tiktok.com/@nflhbbib" target="_blank" class="tiktok" title="TikTok">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="https://www.linkedin.com/in/naufal-habbib-84814632b?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" class="linkedin" title="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
            
            <a href="#about" class="btn">More About Me</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <h2 class="section-title">About Me</h2>
        <div class="about-content">
            <p>
                I am an undergraduate student majoring in Information Systems with a strong interest 
                in web development and technology innovation. I have experience in building web-based 
                applications using modern web technologies and frameworks.
            </p>
            <p>
                As a web developer, I am skilled in developing responsive and user-friendly websites, 
                managing databases, and implementing efficient system functionality. I enjoy learning new 
                technologies, solving problems, and continuously improving my technical and analytical skills.
            </p>
            
            <div class="about-info">
                <div class="info-card">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Education</h3>
                    <p>Information Systems</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-code"></i>
                    <h3>Experience</h3>
                    <p>Web Development</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-heart"></i>
                    <h3>Interest</h3>
                    <p>Technology & Innovation</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <h2 class="section-title">My Skills</h2>
        <div class="skills-grid">
            <div class="skill-card">
                <h3>Frontend</h3>
                <div class="skill-tags">
                    <span class="skill-tag">HTML</span>
                    <span class="skill-tag">CSS</span>
                    <span class="skill-tag">JavaScript</span>
                    <span class="skill-tag">React</span>
                    <span class="skill-tag">Vue.js</span>
                </div>
            </div>
            <div class="skill-card">
                <h3>Backend</h3>
                <div class="skill-tags">
                    <span class="skill-tag">PHP</span>
                    <span class="skill-tag">Laravel</span>
                    <span class="skill-tag">Node.js</span>
                    <span class="skill-tag">Python</span>
                </div>
            </div>
            <div class="skill-card">
                <h3>Tools & Others</h3>
                <div class="skill-tags">
                    <span class="skill-tag">Git</span>
                    <span class="skill-tag">Docker</span>
                    <span class="skill-tag">Figma</span>
                    <span class="skill-tag">SQL</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio">
        <h2 class="section-title">My Portfolio</h2>
        <div class="portfolio-grid">
            <div class="portfolio-card">
                <div class="portfolio-image">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <div class="portfolio-content">
                    <h3>Project One</h3>
                    <p>A modern web application built with React and Laravel.</p>
                    <a href="#" class="portfolio-link">View Project <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="portfolio-card">
                <div class="portfolio-image">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="portfolio-content">
                    <h3>Project Two</h3>
                    <p>Responsive mobile-first website with modern design.</p>
                    <a href="#" class="portfolio-link">View Project <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="portfolio-card">
                <div class="portfolio-image">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="portfolio-content">
                    <h3>Project Three</h3>
                    <p>E-commerce platform with payment integration.</p>
                    <a href="#" class="portfolio-link">View Project <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <h2 class="section-title">Contact Me</h2>
        <div class="contact-content">
            <p>Feel free to reach out to me for any questions, collaborations, or just to say hello!</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:mochammadnaufalhabbib@gmail.com">mochammadnaufalhabbib@gmail.com</a>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <a href="tel:+6283808136096">083808136096</a>
                </div>
            </div>

            <div class="social-icons">
                <a href="https://www.instagram.com/nflhbbib_" target="_blank" class="instagram" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://wa.me/6283808136096" target="_blank" class="whatsapp" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.tiktok.com/@nflhbbib" target="_blank" class="tiktok" title="TikTok">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="https://www.linkedin.com/in/naufal-habbib-84814632b" target="_blank" class="linkedin" title="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Mochammad Naufal Habbib. All rights reserved.</p>
    </footer>
</body>
</html>
