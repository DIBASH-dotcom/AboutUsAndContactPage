<?php
// Contact form handling (optional PHP, if you want to send email via server)
$success = false;
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "desktop555555874@gmail.com"; // Your email
    $subject = "Contact Form Message from $name";
    $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email";

    $success = mail($to, $subject, $body, $headers);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About & Contact Me</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-pn2dI2fLk3..." crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
/* Enhanced responsive design with mobile-first approach and smooth animations */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --primary-color: #007BFF;
  --primary-dark: #0056b3;
  --primary-light: #e7f1ff;
  --text-dark: #222;
  --text-light: #555;
  --text-muted: #999;
  --bg-light: #f2f2f2;
  --bg-white: #fff;
  --border-color: #e0e0e0;
  --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
  --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
  --shadow-lg: 0 8px 24px rgba(0,0,0,0.1);
  --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
  background: var(--bg-light);
  color: var(--text-dark);
  line-height: 1.6;
  overflow-x: hidden;
}

/* Navigation */
nav {
  position: sticky;
  top: 0;
  background: var(--bg-white);
  box-shadow: var(--shadow-sm);
  z-index: 1000;
  padding: 1rem 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
  from {
    transform: translateY(-100%);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.logo {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--primary-color);
  letter-spacing: -0.5px;
}

.hamburger {
  display: none;
  flex-direction: column;
  cursor: pointer;
  gap: 0.35rem;
}

.hamburger span {
  width: 1.5rem;
  height: 0.2rem;
  background: var(--text-dark);
  border-radius: 0.1rem;
  transition: var(--transition);
}

.hamburger.active span:nth-child(1) {
  transform: rotate(45deg) translate(0.5rem, 0.5rem);
}

.hamburger.active span:nth-child(2) {
  opacity: 0;
}

.hamburger.active span:nth-child(3) {
  transform: rotate(-45deg) translate(0.4rem, -0.4rem);
}

.nav-menu {
  display: flex;
  list-style: none;
  gap: 2rem;
}

.nav-menu a {
  text-decoration: none;
  color: var(--text-dark);
  font-weight: 500;
  font-size: 0.95rem;
  position: relative;
  transition: var(--transition);
}

.nav-menu a::after {
  content: '';
  position: absolute;
  bottom: -0.25rem;
  left: 0;
  width: 0;
  height: 0.15rem;
  background: var(--primary-color);
  transition: var(--transition);
}

.nav-menu a:hover::after {
  width: 100%;
}

/* Container */
.container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 1.5rem;
}

/* Headings */
h1, h2, h3 {
  color: var(--text-dark);
  margin-bottom: 1rem;
  font-weight: 700;
}

h1 {
  font-size: clamp(1.75rem, 5vw, 2.5rem);
}

h2 {
  font-size: clamp(1.5rem, 4vw, 2rem);
}

h3 {
  font-size: clamp(1.1rem, 3vw, 1.4rem);
}

/* About Section */
.about {
  background: var(--bg-white);
  margin: 2rem 0;
  padding: clamp(1.5rem, 5vw, 2.5rem);
  border-radius: 1rem;
  box-shadow: var(--shadow-md);
  animation: fadeInUp 0.6s ease-out;
  text-align: center;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(2rem);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.about img {
  display: block;
  margin: 0 auto 1.5rem;
  width: clamp(100px, 20vw, 180px);
  height: clamp(100px, 20vw, 180px);
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--primary-color);
  box-shadow: var(--shadow-md);
  transition: var(--transition);
}

.about img:hover {
  transform: scale(1.05);
  box-shadow: var(--shadow-lg);
}

.about p {
  font-size: clamp(0.95rem, 2vw, 1.05rem);
  color: var(--text-light);
  line-height: 1.8;
  max-width: 600px;
  margin: 0 auto;
}

/* Contact Section */
.contact-section {
  background: var(--bg-white);
  margin: 2rem 0;
  padding: clamp(1.5rem, 5vw, 2.5rem);
  border-radius: 1rem;
  box-shadow: var(--shadow-md);
  animation: fadeInUp 0.6s ease-out 0.1s both;
}

.contact-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: clamp(1.5rem, 5vw, 2.5rem);
  margin-top: 2rem;
}

.contact-info, .contact-form {
  animation: fadeInUp 0.6s ease-out 0.2s both;
}

.contact-info p {
  font-size: clamp(0.95rem, 2vw, 1rem);
  color: var(--text-light);
  margin-bottom: 1.5rem;
  line-height: 1.7;
}

.contact-item {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  margin: 1.25rem 0;
  transition: var(--transition);
}

.contact-item:hover {
  transform: translateX(0.25rem);
}

.contact-item i {
  font-size: 1.4rem;
  color: var(--primary-color);
  width: 2rem;
  text-align: center;
  flex-shrink: 0;
  margin-top: 0.25rem;
}

.contact-item div {
  flex: 1;
}

.contact-item span:first-child {
  font-weight: 600;
  display: block;
  color: var(--text-dark);
  font-size: 0.95rem;
}

.contact-item span:last-child {
  color: var(--text-light);
  font-size: 0.9rem;
  display: block;
  margin-top: 0.25rem;
}

/* Social Icons */
.social-icons, .footer-social {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-top: 1.5rem;
  flex-wrap: wrap;
}

.social-icons a, .footer-social a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 2.5rem;
  height: 2.5rem;
  background: var(--primary-light);
  color: var(--primary-color);
  border-radius: 50%;
  text-decoration: none;
  font-size: 1.1rem;
  transition: var(--transition);
  border: 2px solid transparent;
}

.social-icons a:hover, .footer-social a:hover {
  background: var(--primary-color);
  color: var(--bg-white);
  transform: translateY(-0.25rem);
  box-shadow: var(--shadow-md);
}

/* Form */
form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

input, textarea {
  padding: clamp(0.75rem, 2vw, 1rem);
  border-radius: 0.5rem;
  border: 1.5px solid var(--border-color);
  font-size: 1rem;
  width: 100%;
  font-family: inherit;
  transition: var(--transition);
  background: var(--bg-white);
  color: var(--text-dark);
}

input:focus, textarea:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px var(--primary-light);
  transform: translateY(-0.1rem);
}

input::placeholder, textarea::placeholder {
  color: var(--text-muted);
}

button {
  padding: clamp(0.75rem, 2vw, 1rem);
  background: var(--primary-color);
  color: var(--bg-white);
  border: none;
  border-radius: 0.5rem;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
  touch-action: manipulation;
}

button::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  transition: width 0.6s, height 0.6s;
}

button:hover {
  background: var(--primary-dark);
  box-shadow: var(--shadow-md);
  transform: translateY(-0.15rem);
}

button:active::before {
  width: 300px;
  height: 300px;
}

/* Footer */
footer {
  background: var(--text-dark);
  color: var(--bg-white);
  padding: clamp(2rem, 5vw, 3rem) 1.5rem;
  margin-top: 3rem;
  animation: fadeInUp 0.6s ease-out 0.3s both;
}

footer .container {
  text-align: center;
}

footer p {
  font-size: clamp(0.9rem, 2vw, 1rem);
  margin-bottom: 1.5rem;
  color: rgba(255, 255, 255, 0.8);
}

.copyright {
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 0.85rem;
  color: rgba(255, 255, 255, 0.6);
}

/* Scroll to Top Button */
.scroll-top {
  position: fixed;
  bottom: 2rem;
  right: 1.5rem;
  background: var(--primary-color);
  color: var(--bg-white);
  width: 3rem;
  height: 3rem;
  border-radius: 50%;
  cursor: pointer;
  display: none;
  z-index: 999;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  box-shadow: var(--shadow-lg);
  transition: var(--transition);
  border: none;
  padding: 0;
}

.scroll-top:hover {
  background: var(--primary-dark);
  transform: translateY(-0.25rem) scale(1.1);
  box-shadow: var(--shadow-lg);
}

.scroll-top.show {
  display: flex;
  animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(1rem);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Success Message */
.success-message {
  position: fixed;
  top: 1.5rem;
  right: 1.5rem;
  background: #28a745;
  color: var(--bg-white);
  padding: 1rem 1.5rem;
  border-radius: 0.5rem;
  display: none;
  z-index: 1001;
  box-shadow: var(--shadow-lg);
  animation: slideInRight 0.4s ease-out;
  font-weight: 500;
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(2rem);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.success-message.show {
  display: block;
}

/* Mobile Responsive */
@media (max-width: 768px) {
  nav {
    padding: 1rem;
  }

  .logo {
    font-size: 1.1rem;
  }

  .hamburger {
    display: flex;
  }

  .nav-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--bg-white);
    flex-direction: column;
    gap: 0;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
    box-shadow: var(--shadow-md);
  }

  .nav-menu.active {
    max-height: 300px;
  }

  .nav-menu li {
    border-bottom: 1px solid var(--border-color);
  }

  .nav-menu a {
    display: block;
    padding: 1rem 1.5rem;
    font-size: 1rem;
  }

  .nav-menu a::after {
    display: none;
  }

  .contact-content {
    grid-template-columns: 1fr;
    gap: 2rem;
  }

  .container {
    padding: 1rem;
  }

  .about, .contact-section {
    padding: 1.5rem;
    margin: 1.5rem 0;
  }

  .social-icons, .footer-social {
    gap: 0.75rem;
  }

  .social-icons a, .footer-social a {
    width: 2.25rem;
    height: 2.25rem;
    font-size: 1rem;
  }

  .scroll-top {
    bottom: 1.5rem;
    right: 1rem;
    width: 2.75rem;
    height: 2.75rem;
    font-size: 1rem;
  }

  .success-message {
    top: 1rem;
    right: 1rem;
    left: 1rem;
    padding: 0.875rem 1.25rem;
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .container {
    padding: 0.75rem;
  }

  nav {
    padding: 0.75rem;
  }

  .logo {
    font-size: 1rem;
  }

  .about, .contact-section {
    padding: 1.25rem;
    margin: 1rem 0;
  }

  .about img {
    width: 100px;
    height: 100px;
  }

  .contact-item {
    gap: 0.75rem;
  }

  .contact-item i {
    font-size: 1.2rem;
    width: 1.5rem;
  }

  input, textarea, button {
    font-size: 16px;
  }

  .scroll-top {
    width: 2.5rem;
    height: 2.5rem;
    font-size: 0.9rem;
  }

  footer {
    padding: 1.5rem 0.75rem;
  }
}

@media (min-width: 1200px) {
  .container {
    max-width: 1100px;
  }

  .contact-content {
    gap: 3rem;
  }
}
</style>
</head>
<body>

<nav>
  <div class="logo">Letter Generator</div>
  <div class="hamburger" id="hamburger">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <ul class="nav-menu" id="navMenu">
    <li><a href="./index.php">Home</a></li>
    <li><a href="./About.php">About Us</a></li>
    <li><a href="./Contact.php">Contact Us</a></li>
  </ul>
</nav>

<div class="container">
  <div class="about">
    <img src="./images/dibash.png" alt="Dibash Magar">
    <h1>About Me</h1>
    <p>Hello! I'm Dibash Magar, the creator of this Letter Generator app. I built this tool to help users quickly create professional and personal letters without the stress of formatting or writer's block. My goal is to make letter writing simple, efficient, and reliable. You can trust this app because it's personally maintained and continuously improved to suit your needs.</p>
  </div>

  <section id="contact" class="contact-section">
    <h2>Get In Touch</h2>
    <div class="contact-content">
      <div class="contact-info">
        <h3>Contact Information</h3>
        <p>Feel free to reach out to me for any opportunities, collaborations, or just to say hello!</p>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <div>
            <span>Phone</span>
            <span>+977 9800000000</span>
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <div>
            <span>Email</span>
            <span>desktop555555874@gmail.com</span>
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <span>Location</span>
            <span>Kathmandu, Nepal</span>
          </div>
        </div>
        <div class="social-icons">
          <a href="https://www.linkedin.com/in/dibash-magar-4b76222ba/" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="https://github.com/DIBASH-dotcom" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
          <a href="https://www.facebook.com/dibashmagar.mafar" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/exodia140/" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <div class="contact-form">
        <h3>Send Me a Message</h3>
        <?php if($success) { echo '<div class="success-message show">Message sent successfully! Thank you!</div>'; } ?>
        <form method="POST" action="">
          <input type="text" name="name" placeholder="Your Name" required>
          <input type="email" name="email" placeholder="Your Email" required>
          <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
          <button type="submit" name="submit">Send Message</button>
        </form>
      </div>
    </div>
  </section>
</div>

<footer>
  <div class="container">
    <p>Connect with me on social media</p>
    <div class="footer-social">
      <a href="https://www.linkedin.com/in/dibash-magar-4b76222ba/" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      <a href="https://github.com/DIBASH-dotcom" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
      <a href="https://www.facebook.com/dibashmagar.mafar" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="https://www.instagram.com/exodia140/" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
    </div>
    <div class="copyright">
      <p>&copy; 2025 Dibash Magar. All rights reserved.</p>
    </div>
  </div>
</footer>

<button class="scroll-top" id="scrollTop" aria-label="Scroll to top"><i class="fas fa-arrow-up"></i></button>

<script>
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');
const scrollTopBtn = document.getElementById('scrollTop');
const successMessage = document.querySelector('.success-message');

// Hamburger menu toggle
hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('active');
  navMenu.classList.toggle('active');
});

// Close menu when link is clicked
document.querySelectorAll('.nav-menu a').forEach(link => {
  link.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
  });
});

// Close menu when clicking outside
document.addEventListener('click', (e) => {
  if (!e.target.closest('nav')) {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
  }
});

// Scroll to top functionality with smooth behavior
window.addEventListener('scroll', () => {
  if (window.scrollY > 300) {
    scrollTopBtn.classList.add('show');
  } else {
    scrollTopBtn.classList.remove('show');
  }
});

scrollTopBtn.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

// Auto-hide success message after 4 seconds
if (successMessage) {
  setTimeout(() => {
    successMessage.classList.remove('show');
  }, 4000);
}

// Intersection Observer for fade-in animations on scroll
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

document.querySelectorAll('.about, .contact-section').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(20px)';
  el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
  observer.observe(el);
});
</script>

</body>
</html>
