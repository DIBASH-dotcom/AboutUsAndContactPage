<?php
$appName = 'LetterGen';
$year = date('Y');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>About Us — <?php echo $appName; ?></title>
  <style>
    /* ===== Root Variables ===== */
    :root {
      --bg: #f7fafc;
      --card: #ffffff;
      --muted: #6b7280;
      --accent: #2563eb;
      --radius: 14px;
      --shadow: 0 8px 32px rgba(0,0,0,0.05);
    }

    /* ===== Reset & Body ===== */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: "Inter", "Segoe UI", Roboto, sans-serif;
      background: linear-gradient(180deg, var(--bg), #eef2ff);
      color: #0f172a;
      line-height: 1.6;
      min-height: 100vh;
      padding: 20px;
    }

    /* ===== Navbar ===== */
    nav {
      background: var(--card);
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 24px;
      border-radius: var(--radius);
      margin-bottom: 22px;
    }
    .nav-logo {
      font-weight: 700;
      font-size: 20px;
      color: var(--accent);
    }
    .nav-menu {
      display: flex;
      list-style: none;
      gap: 18px;
    }
    .nav-menu a {
      text-decoration: none;
      color: #1e293b;
      font-weight: 500;
      transition: color 0.2s ease;
    }
    .nav-menu a:hover { color: var(--accent); }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }
    .hamburger span {
      width: 24px;
      height: 3px;
      background: #1e293b;
      border-radius: 2px;
      transition: 0.3s;
    }

    /* ===== Container & Card ===== */
    .container { 
      max-width: 960px; 
      margin: 0 auto; 
      padding: 20px;
    }
    .card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 32px;
      margin-bottom: 20px;
    }

    /* ===== Header Section ===== */
    header { 
      display: flex; 
      align-items: center; 
      gap: 16px; 
      flex-wrap: wrap;
      margin-bottom: 24px;
    }
    .logo {
      width: 56px; 
      height: 56px; 
      border-radius: 12px;
      background: linear-gradient(135deg, var(--accent), #7c3aed);
      display: flex; 
      align-items: center; 
      justify-content: center;
      color: white; 
      font-weight: 700; 
      font-size: 22px;
    }
    h1 { font-size: 24px; margin: 0; }
    p.lead { 
      color: var(--muted); 
      margin: 8px 0 16px;
      font-size: 16px;
    }

    /* ===== Features Grid ===== */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 16px;
      margin-top: 22px;
    }
    .feature {
      padding: 18px;
      border-radius: 12px;
      background: linear-gradient(180deg, rgba(37,99,235,0.05), transparent);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .feature:hover { 
      transform: translateY(-3px); 
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .feature h3 { font-size: 16px; margin-bottom: 8px; }
    .feature p { font-size: 14px; color: var(--muted); }

    /* ===== Buttons ===== */
    .actions { 
      display: flex; 
      gap: 10px; 
      margin-top: 22px; 
      flex-wrap: wrap; 
    }
    button {
      border: none;
      padding: 10px 16px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
      font-size: 14px;
    }
    .btn-primary { 
      background: var(--accent); 
      color: #fff; 
    }
    .btn-primary:hover { 
      background: #1e40af; 
      transform: translateY(-1px);
    }
    .btn-ghost {
      background: transparent;
      border: 1px solid #e2e8f0;
      color: var(--accent);
    }
    .btn-ghost:hover { 
      background: #eff6ff; 
      transform: translateY(-1px);
    }

    /* ===== About Content Box ===== */
    .content-box {
      margin-top: 20px;
      padding: 18px;
      border-radius: 12px;
      background: #fbfdff;
      border: 1px solid #e5eaf5;
      line-height: 1.7;
    }
    .content-box p {
      margin-bottom: 12px;
    }
    .content-box p:last-child {
      margin-bottom: 0;
    }

    /* ===== Footer ===== */
    footer {
      margin-top: 30px;
      text-align: center;
      color: var(--muted);
      font-size: 14px;
      padding: 20px;
    }

    /* ===== Mobile Responsive ===== */
    @media (max-width: 700px) {
      .hamburger { display: flex; }
      .nav-menu {
        display: none;
        flex-direction: column;
        gap: 10px;
        position: absolute;
        top: 60px; 
        right: 20px;
        background: var(--card);
        border-radius: 12px;
        box-shadow: var(--shadow);
        padding: 16px;
        z-index: 1000;
      }
      .nav-menu.active { display: flex; }
      
      .container {
        padding: 10px;
      }
      
      .card {
        padding: 20px;
      }
      
      header {
        flex-direction: column;
        text-align: center;
      }
      
      .actions {
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">

    <!-- Navigation Bar -->
    <nav>
      <div class="nav-logo"><?php echo $appName; ?></div>
      <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
      </div>
      <ul class="nav-menu" id="navMenu">
        <li><a href="./index.php">Home</a></li>
        <li><a href="./about.php">About Us</a></li>
        <li><a href="./contact.php">Contact</a></li>
      </ul>
    </nav>

    <!-- Main Card Content -->
    <div class="card">
      <!-- Header Section -->
      <header>
        <div class="logo">LG</div>
        <div>
          <h1>About <?php echo $appName; ?></h1>
          <p class="lead">Fast, reliable, and AI-powered letter writing — for jobs, leave requests, complaints, and more.</p>
        </div>
      </header>

      <!-- Dynamic About Content -->
      <div class="content-box" id="aboutText"></div>

      <!-- Features Grid -->
      <div class="features">
        <div class="feature">
          <h3>What We Do</h3>
          <p>Turn simple prompts into complete, ready-to-send letters — written clearly and naturally by AI.</p>
        </div>
        <div class="feature">
          <h3>Why It Exists</h3>
          <p>To help people write better letters faster — whether you're a student, job seeker, or professional.</p>
        </div>
        <div class="feature">
          <h3>Benefits</h3>
          <p>Save time, ensure clarity, and stay in control with editable letter drafts you can customize instantly.</p>
        </div>
        <div class="feature">
          <h3>Trust & Privacy</h3>
          <p>We prioritize your privacy — your data remains secure at all times. The letters you generate are neither stored in any database nor shared with anyone, ensuring complete confidentiality and control over your information</p>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="actions">
        <button class="btn-primary" onclick="window.location.href='./index.php'">Try LetterGen</button>
        <button class="btn-ghost" onclick="window.location.href='./contact.php'">Contact Us</button>
      </div>
    </div>

    <!-- Footer -->
    <footer>
      &copy; <?php echo $year; ?> <?php echo $appName; ?> | Developed by Dibash Thapa | All rights reserved.
    </footer>

  </div>

  <!-- JavaScript for Interactivity -->
  <script>
    // About content with friendly and formal tones
    const friendly = `
      <p>Welcome to <strong>LetterGen</strong> – your friendly AI assistant for all kinds of letter writing needs!</p>
      <p>We created LetterGen because we know how challenging it can be to find the right words when writing important letters. Whether you're applying for a job, requesting time off, or expressing concerns, we're here to help you communicate clearly and effectively.</p>
      <p>Our AI-powered platform understands context and tone, helping you create professional, personalized letters in minutes instead of hours. No more staring at blank pages or struggling with formatting!</p>
    `;

    const formal = `
      <p><strong>LetterGen</strong> is an advanced AI-powered letter generation platform designed to streamline professional and personal correspondence.</p>
      <p>Our mission is to provide individuals and organizations with efficient, reliable tools for creating high-quality written communications. Through sophisticated natural language processing, we enable users to generate contextually appropriate letters for various situations and requirements.</p>
      <p>The platform maintains strict quality standards while ensuring user privacy and data security. All generated content remains the intellectual property of the user, with no storage or redistribution of personal information or created documents.</p>
    `;

    // DOM Elements
    const aboutEl = document.getElementById('aboutText');
    const navMenu = document.getElementById('navMenu');
    const hamburger = document.getElementById('hamburger');

    // Set initial content to friendly tone
    aboutEl.innerHTML = friendly;

    // Mobile hamburger menu toggle
    hamburger.addEventListener('click', () => {
      navMenu.classList.toggle('active');
      hamburger.classList.toggle('active');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!navMenu.contains(e.target) && !hamburger.contains(e.target)) {
        navMenu.classList.remove('active');
        hamburger.classList.remove('active');
      }
    });
  </script>
</body>
</html>