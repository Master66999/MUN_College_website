# PCU MUN 2026 - Asset Documentation

## 📁 Project Structure Overview

```
mun/MUN_finals/
├── Core HTML Files
├── CSS Stylesheets
├── JavaScript Files
├── React Components
├── Configuration Files
└── Media Assets
```

## 🖼️ CSS Files

### **Main Stylesheets**

| File | Purpose | Used In |
|------|---------|---------|
| `style.css` | Legacy main stylesheet with loader animations, basic layout | Multiple pages |
| `style2.css` | Primary stylesheet with modern designs, typography, colors | `index.php`, `about.php`, `contact.php` |
| `navbar.css` | Navigation bar styles, dropdown menus, mobile responsive | All pages with navigation |
| `hero.css` | Dedicated hero section styles (legacy) | `hero.html` |

### **Key CSS Code Examples:**

**🎨 Color Variables (from style2.css):**
```css
:root {
    --primary-black: #0a0a0a;
    --luxury-gold: #D4AF37;
    --gold-light: #E6C055;
    --white: #FFFFFF;
    --light-gray: #CCCCCC;
}
```

**📱 Responsive Breakpoints:**
```css
/* Mobile First Approach */
@media (max-width: 480px) {  /* Extra small devices */
    .hero-title {
        font-size: 2.5rem;
    }
}

@media (max-width: 768px) {  /* Tablets */
    .nav-menu {
        display: none;
    }
    .mobile-menu {
        display: block;
    }
}

@media (min-width: 1025px) { /* Large desktops */
    .container {
        max-width: 1400px;
    }
}
```

**✨ Animation Keyframes:**
```css
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes glow-pulse {
    0% { opacity: 0.1; transform: scale(1); }
    100% { opacity: 0.4; transform: scale(1.2); }
}
```

**🎨 Glassmorphism Effect:**
```css
.glass-effect {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
}
```

### **CSS Features Included:**
- **Color Scheme**: `#0a0a0a` (matte black), `#D4AF37` (gold), `#E6C055` (light gold)
- **Typography**: Inter, Montserrat, Cinzel fonts
- **Animations**: Loader sequences, hover effects, transitions
- **Responsive Design**: Mobile-first approach with media queries
- **Components**: Cards, buttons, forms, carousels

## 🧩 JavaScript Files

### **Core JavaScript**

| File | Purpose | Used In |
|------|---------|---------|
| `script.js` | Main application logic, form handling, utilities | Multiple pages |
| `script2.js` | Enhanced functionality, cookie management, loaders | `index.php` (primary) |
| `navbar.js` | Navigation behavior, mobile menu, scroll effects | All pages |
| `cookie_utils.js` | Cookie management functions, user preferences | All pages |
| `cookie_utils.php` | Server-side cookie handling | PHP integration |

### **Key JavaScript Code Examples:**

**🍪 Cookie Management (cookie_utils.js):**
```javascript
function setCookie(name, value, days) {
    const expires = new Date();
    expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
    document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/`;
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}
```

**📱 Mobile Navigation (navbar.js):**
```javascript
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburgerMenu');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMobileMenu');
    
    // Toggle mobile menu
    hamburger.addEventListener('click', function() {
        mobileMenu.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });
    
    // Close mobile menu
    closeMenu.addEventListener('click', function() {
        mobileMenu.style.display = 'none';
        document.body.style.overflow = 'auto';
    });
});
```

**✨ Smooth Scroll Behavior:**
```javascript
// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
```

**🔄 Form Validation:**
```javascript
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('error');
            isValid = false;
        } else {
            input.classList.remove('error');
        }
    });
    
    return isValid;
}
```

**🎯 Intersection Observer (for animations):**
```javascript
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
});
```

### **Specialized Components**

| File | Purpose | Technology | Used In |
|------|---------|------------|---------|
| `HeroSection.jsx` | Modern React hero component with animations | React + Tailwind + Framer Motion | `index.php` (integrated) |
| `HeroSectionMount.jsx` | Framer Motion loader for hero section | React | Dynamic mounting |
| `CommitteeCarousel2.js` | React committee carousel component | React | Committees section |
| `SocialQuickAccessBar2.js` | Social media quick access component | React | Footer/Side panels |

### **React Component Code Examples:**

**⚛️ Hero Section Component (HeroSection.jsx):**
```jsx
function HeroSection() {
    const motion = window.Motion && window.Motion.motion;
    const MotionSection = motion ? motion.section : 'section';
    const MotionDiv = motion ? motion.div : 'div';
    const MotionH1 = motion ? motion.h1 : 'h1';
    
    return motion ? (
        <MotionSection
            className="relative min-h-screen bg-[#0a0a0a] flex flex-col"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ duration: 0.5 }}
        >
            {/* Golden glow effect */}
            <MotionDiv
                className="absolute inset-0 flex items-center justify-center"
                animate={{
                    scale: [1, 1.08, 1],
                    opacity: [0.6, 0.85, 0.6],
                }}
                transition={{
                    duration: 4,
                    repeat: Infinity,
                    ease: 'easeInOut',
                }}
            >
                <div className="w-[800px] h-[800px] rounded-full bg-[radial-gradient(circle,rgba(212,175,55,0.15)_0%,transparent_70%)]" />
            </MotionDiv>
            
            {/* Content */}
            <div className="relative z-10 flex-1 flex flex-col items-center justify-center text-center">
                <MotionH1
                    className="text-6xl font-bold text-white"
                    initial={{ y: 30, opacity: 0 }}
                    animate={{ y: 0, opacity: 1 }}
                    transition={{ delay: 0.3 }}
                >
                    The Most Prestigious Model United Nations in 2026
                </MotionH1>
            </div>
        </MotionSection>
    ) : (
        <section className="relative min-h-screen bg-[#0a0a0a]">
            <div className="absolute inset-0 flex items-center justify-center">
                <div className="w-[800px] h-[800px] rounded-full bg-[radial-gradient(circle,rgba(212,175,55,0.15)_0%,transparent_70%)]" />
            </div>
            <div className="relative z-10 flex items-center justify-center h-full">
                <h1 className="text-6xl font-bold text-white text-center">
                    The Most Prestigious Model United Nations in 2026
                </h1>
            </div>
        </section>
    );
}
```

**🔄 Committee Carousel Component:**
```jsx
function CommitteeCarousel() {
    const [currentCommittee, setCurrentCommittee] = React.useState(0);
    const committees = [
        { name: "UNSC", description: "United Nations Security Council" },
        { name: "UNHRC", description: "UN Human Rights Council" },
        { name: "ECOSOC", description: "Economic and Social Council" }
    ];
    
    const nextCommittee = () => {
        setCurrentCommittee((prev) => (prev + 1) % committees.length);
    };
    
    const prevCommittee = () => {
        setCurrentCommittee((prev) => (prev - 1 + committees.length) % committees.length);
    };
    
    return (
        <div className="relative max-w-4xl mx-auto">
            <div className="overflow-hidden">
                <div 
                    className="flex transition-transform duration-500"
                    style={{ transform: `translateX(-${currentCommittee * 100}%)` }}
                >
                    {committees.map((committee, index) => (
                        <div key={index} className="w-full flex-shrink-0 p-8">
                            <div className="glass-card p-8 rounded-xl text-center">
                                <h3 className="text-2xl font-bold text-gold mb-4">
                                    {committee.name}
                                </h3>
                                <p className="text-gray-300">
                                    {committee.description}
                                </p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
            
            {/* Navigation Arrows */}
            <button 
                onClick={prevCommittee}
                className="absolute left-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 p-3 rounded-full"
            >
                ←
            </button>
            <button 
                onClick={nextCommittee}
                className="absolute right-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 p-3 rounded-full"
            >
                →
            </button>
        </div>
    );
}
```

**📱 Social Quick Access Bar:**
```jsx
function SocialQuickAccessBar() {
    const socialLinks = [
        { name: "Facebook", icon: "fab fa-facebook-f", url: "#" },
        { name: "Twitter", icon: "fab fa-twitter", url: "#" },
        { name: "Instagram", icon: "fab fa-instagram", url: "#" },
        { name: "LinkedIn", icon: "fab fa-linkedin-in", url: "#" }
    ];
    
    return (
        <div className="fixed right-6 bottom-6 flex flex-col gap-3 z-50">
            {socialLinks.map((link, index) => (
                <a
                    key={index}
                    href={link.url}
                    className="w-12 h-12 bg-gold text-black rounded-full flex items-center justify-center hover:scale-110 transition-transform shadow-lg"
                    aria-label={link.name}
                >
                    <i className={link.icon}></i>
                </a>
            ))}
        </div>
    );
}
```

### **Utility Scripts**

| File | Purpose |
|------|---------|
| `single_member_submit.php` | Single member registration processing |
| `submit.php` | General form submission handler |
| `contact_handler.php` | Contact form processing |
| `resend_email.php` | Email verification/resend functionality |
| `test_email.php` | Email testing utility |

## 🛠️ Configuration Files

### **PHP Configuration**
- `db_connection.php` - Database connection setup
- `email_config.php` - Email SMTP configuration
- `PHPMailer.php` - PHP email library
- `SMTP.php` - SMTP protocol handling

### **Key PHP Code Examples:**

**🔗 Database Connection (db_connection.php):**
```php
<?php
$host = 'localhost';
$dbname = 'mun_database';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```

**📧 Email Configuration (email_config.php):**
```php
<?php
require_once 'PHPMailer.php';
require_once 'SMTP.php';

function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer\PHPMailer\PHPMailer();
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com';
        $mail->Password   = 'your-app-password';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('mun@pcu.edu', 'PCU MUN 2026');
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>
```

**🍪 Cookie Management (cookie_utils.php):**
```php
<?php
function setSecureCookie($name, $value, $days = 30) {
    $expires = time() + ($days * 24 * 60 * 60);
    setcookie($name, $value, [
        'expires' => $expires,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
}

function getCookieValue($name) {
    return isset($_COOKIE[$name]) ? $_COOKIE[$name] : null;
}

function deleteCookie($name) {
    setcookie($name, '', time() - 3600, '/');
}
?>
```

**📊 Form Processing (submit.php):**
```php
<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($phone)) {
        http_response_code(400);
        echo json_encode(['error' => 'All fields are required']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid email format']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO registrations (name, email, phone, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $phone]);
        
        // Send confirmation email
        // sendEmail($email, "Registration Confirmation", "Thank you for registering...");
        
        echo json_encode(['success' => true, 'message' => 'Registration successful!']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
```

### **SQL Setup**
- `final_database_setup.sql` - Complete database schema
- `contact_database_setup.sql` - Contact form database setup

**📋 Sample Database Schema:**
```sql
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    college VARCHAR(150),
    committee_preference VARCHAR(100),
    experience_level ENUM('Beginner', 'Intermediate', 'Advanced'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE committees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT DEFAULT 50,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### **Documentation**
- `email_setup_guide.txt` - Email configuration guide
- `README.md` - Project overview

## 🔧 External Dependencies

### **CDN Libraries** (Loaded in HTML)

**⚛️ React Libraries:**
```html
<!-- React Core -->
<script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>

<!-- Framer Motion for Animations -->
<script>
import('https://esm.sh/framer-motion@11').then(function(mod) {
    window.Motion = { motion: mod.motion };
    // Initialize components that depend on Framer Motion
});
</script>
```

**🎨 Styling Frameworks:**
```html
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    theme: {
        extend: {
            borderRadius: { '20px': '20px' },
            colors: {
                'gold-dark': '#D4AF37',
                'gold-light': '#E6C055'
            }
        }
    }
}
</script>
```

**🔤 Typography:**
```html
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
```

**✨ Icons & Utilities:**
```html
<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Fallback for older browsers -->
<script>
// Feature detection for modern JS features
if (!window.IntersectionObserver) {
    // Load polyfill
    const script = document.createElement('script');
    script.src = 'https://polyfill.io/v3/polyfill.min.js?features=IntersectionObserver';
    document.head.appendChild(script);
}
</script>
```

### **CSS Frameworks**
- **Tailwind CSS** - Utility-first CSS framework
- **Custom CSS** - Hand-crafted designs and animations

### **Dependency Loading Strategy:**

**🚀 Critical Path Optimization:**
```html
<!-- Preload critical assets -->
<link rel="preload" href="style2.css" as="style">
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" as="style">

<!-- Async loading for non-critical scripts -->
<script src="script2.js" defer></script>
<script src="navbar.js" defer></script>
```

**🛡️ Error Handling:**
```javascript
// CDN Fallback System
function loadScript(src, fallbackSrc) {
    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = src;
        script.onload = resolve;
        script.onerror = () => {
            if (fallbackSrc) {
                const fallbackScript = document.createElement('script');
                fallbackScript.src = fallbackSrc;
                fallbackScript.onload = resolve;
                fallbackScript.onerror = reject;
                document.head.appendChild(fallbackScript);
            } else {
                reject(new Error(`Failed to load ${src}`));
            }
        };
        document.head.appendChild(script);
    });
}

// Usage example
loadScript(
    'https://unpkg.com/react@18/umd/react.production.min.js',
    './local/react.production.min.js' // fallback
).catch(console.error);
```

## 📱 Page-Specific Asset Loading

### **index.php** (Main Landing Page)
**Loads:**
- `style2.css` - Primary styles
- `navbar.css` - Navigation
- React libraries (CDN)
- `cookie_utils.js` - Cookie management
- `script2.js` - Main functionality
- `navbar.js` - Navigation behavior
- **Components:** HeroSection, CommitteeCarousel2, SocialQuickAccessBar2

### **about.php** 
**Loads:**
- `style2.css` 
- `navbar.css`
- `script2.js`
- `cookie_utils.js`

### **contact.php**
**Loads:**
- `style2.css` 
- `navbar.css`
- `script2.js`
- `cookie_utils.js`
- `contact_handler.php` (backend)

### **register.php**
**Loads:**
- `style2.css`
- Form validation scripts
- `single_member_submit.php` (backend)

## 🎨 Design System

### **Color Palette**
```css
--primary-black: #0a0a0a
--luxury-gold: #D4AF37
--gold-light: #E6C055
--white: #FFFFFF
--light-gray: #CCCCCC
```

### **Typography Scale**
- **Headings**: Cinzel (serif) - Bold, elegant
- **Body**: Montserrat/Inter (sans-serif) - Clean, modern
- **Special**: Playfair Display (for certain sections)

### **Animation Library**
- **Framer Motion** - For React component animations
- **CSS Animations** - For loaders, hover effects
- **Keyframe Animations** - Custom sequences

## 📱 Responsive Breakpoints

```css
/* Mobile First */
@media (max-width: 480px)  /* Extra small devices */
@media (max-width: 768px)  /* Tablets */
@media (max-width: 1024px) /* Small desktops */
@media (min-width: 1025px) /* Large desktops */
```

## 🔍 Asset Optimization Notes

### **Performance Considerations:**
- CSS minified in production
- JavaScript bundled where possible
- CDN assets cached by browser
- Lazy loading for images
- Critical CSS inlined for above-fold content

### **Maintenance Tips:**
- Update CDN versions periodically
- Test cross-browser compatibility
- Monitor asset loading performance
- Keep backup of working versions
- Document custom CSS variables

## 🚀 Deployment Checklist

- [ ] All CSS files minified
- [ ] JavaScript files compressed
- [ ] CDN fallbacks implemented
- [ ] Mobile responsiveness tested
- [ ] Cross-browser compatibility verified
- [ ] Performance metrics optimized
- [ ] Backup files secured

---
*Last Updated: February 4, 2026*
*Project: PCU's Model United Nations 2026*