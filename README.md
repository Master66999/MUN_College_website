# Intercollege Model United Nations Registration System

A complete, professional MUN registration system built with pure HTML, CSS, JavaScript, PHP, and MySQL.

## 🎯 Features

### Frontend (Main Website)
- Luxury black/gold/white theme
- Responsive design for all devices
- Smooth animations and micro-interactions
- Sections: Hero, About, Committees, Registration, Sponsors, Contact
- Auto-scrolling sponsor slider
- Sticky navigation with smooth scrolling

### Registration System
- **Team-based registration (exactly 4 participants)**
- Real-time form validation
- Payment processing section (₹2000 per team)
- Multiple payment modes (UPI, Card, Net Banking)
- Transaction ID validation
- Success confirmation with animation

### Backend
- Secure PHP form handling
- MySQL database integration
- Prepared statements to prevent SQL injection
- Email confirmation system
- Data validation and sanitization

## 📁 File Structure

```
MUN/
├── index.php          # Main website homepage
├── register.php       # Registration form page
├── style.css          # Complete styling (843 lines)
├── script.js          # JavaScript validation and interactions
├── submit.php         # Backend form processor
├── database.sql       # MySQL database schema
└── README.md          # This file
```

## 🚀 Installation & Setup

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Steps

1. **Clone/Download the files**
   ```
   Place all files in your web server directory
   ```

2. **Setup Database**
   ```sql
   -- Import the database schema
   mysql -u username -p < database.sql
   
   -- Or manually create the database:
   CREATE DATABASE mun_registration;
   USE mun_registration;
   -- Then run the SQL commands from database.sql
   ```

3. **Configure Database Connection**
   Edit `submit.php` and update:
   ```php
   $host = 'localhost';
   $dbname = 'mun_registration';
   $username = 'your_username';
   $password = 'your_password';
   ```

4. **Set Permissions**
   ```bash
   chmod 755 /path/to/MUN/
   chmod 644 /path/to/MUN/*.php
   chmod 644 /path/to/MUN/*.css
   chmod 644 /path/to/MUN/*.js
   ```

5. **Access the Application**
   ```
   Visit: http://localhost/MUN/index.php
   Registration: http://localhost/MUN/register.php
   ```

## 🎨 Design Specifications

### Color Palette
- Primary Black: `#0a0a0a`
- Secondary Black: `#1a1a1a`
- Luxury Gold: `#D4AF37`
- Gold Light: `#FFD700`
- White: `#ffffff`

### Typography
- Headings: Playfair Display
- Body Text: Poppins

### Key Features
- Dark luxury aesthetic
- Gold accents and highlights
- Smooth transitions and animations
- Mobile-responsive design
- Professional form validation

## 🔧 Technical Implementation

### Form Validation (JavaScript)
- Real-time field validation
- Email format checking
- Phone number (10 digits) validation
- Transaction ID validation
- Required field checking
- Payment mode selection enforcement
- Success/error notifications

### Backend Processing (PHP)
- PDO prepared statements
- Data sanitization
- Transaction handling
- Email confirmation (configurable)
- JSON response handling

### Database Structure
- **teams**: Team information and preferences
- **participants**: Individual participant details
- **payments**: Payment tracking
- **committee_assignments**: Committee-country assignments

## 📱 Responsive Design

Fully responsive for:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (320px - 767px)

## 📧 Email Confirmation System

### Automatic Email Features:
- Sends confirmation to **all 4 participants** + college email
- Professional HTML email template
- Team ID and registration details included
- Luxury black/gold themed design
- Duplicate email prevention

### Email Configuration:
1. Edit `email_config.php` to configure SMTP settings
2. Set `EmailConfig::$enable_emails = true` for production
3. Test with `test_email.php` before going live
4. Use test mode during development

### Files Added:
- `email_config.php` - Email configuration and sending functions
- `test_email.php` - Email system testing utility

## 🔒 Security Features

- Prepared statements (SQL injection prevention)
- Input sanitization
- CSRF protection considerations
- Secure password handling (for admin panel expansion)

## 🎯 Usage Instructions

### For Users
1. Visit the main website
2. Navigate to Registration section
3. Fill all required fields (4 participants mandatory)
4. Select committee and country preferences
5. Complete payment information
6. Submit form
7. Receive confirmation

### For Administrators
1. Access database via phpMyAdmin or MySQL CLI
2. Monitor registrations in `teams` and `participants` tables
3. Track payments in `payments` table
4. Generate reports using the `team_registration_summary` view

## 🛠️ Customization Options

### Easy Modifications
- **Colors**: Edit CSS variables in `:root`
- **Fonts**: Update Google Fonts link and CSS
- **Fees**: Modify amount in `submit.php` and form display
- **Committees**: Update dropdown options in registration form
- **Validation**: Adjust rules in `script.js`

### Advanced Customizations
- Add admin panel for registration management
- Integrate actual payment gateways
- Implement user dashboard
- Add certificate generation
- Include social media sharing

## 📞 Support

For issues or questions:
- Check browser console for JavaScript errors
- Verify database connection in `submit.php`
- Ensure all files have proper permissions
- Test with demo mode (database offline)

## 📄 License

This is a complete, ready-to-use system for educational and organizational purposes.

---

**Built with ❤️ for the Model United Nations community**