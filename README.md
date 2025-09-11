# Property Website - WordPress Theme

A professional WordPress theme designed for real estate and property websites.

## 🏠 Features

- **Responsive Design** - Works on all devices
- **Custom Property Post Type** - Manage properties easily
- **ACF Integration** - Dynamic content management
- **Sticky Header** - Smooth scroll animations
- **Contact Forms** - Built-in contact functionality
- **Mobile Optimized** - Perfect mobile experience

## 📋 Requirements

- WordPress 5.0+
- PHP 7.4+
- Advanced Custom Fields (ACF) Plugin

## 🚀 Installation

1. Upload theme to `/wp-content/themes/propertytheme/`
2. Install & activate ACF plugin
3. Activate the theme from WordPress admin
4. Follow `ACF_FIELDS_GUIDE.txt` to setup dynamic fields

## 📁 Theme Structure

```
propertytheme/
├── css/
│   └── custom.css          # Main stylesheet
├── js/
│   └── custom.js           # JavaScript functionality
├── images/                 # Theme images
├── inc/                    # Theme functions
├── template-parts/         # Template parts
├── functions.php           # Theme functions
├── index.php              # Main template
├── front-page.php         # Homepage template
├── page-contact-us.php    # Contact page template
├── header.php             # Header template
├── footer.php             # Footer template
└── style.css              # Theme stylesheet
```

## 🎯 Dynamic Content Management

This theme uses ACF (Advanced Custom Fields) for easy content management:

- **Global Options** - Header logo, contact info, social links
- **Homepage Sections** - Hero, about, properties, statistics
- **Property Management** - Custom post type with fields
- **Contact Information** - Dynamic contact details

See `ACF_FIELDS_GUIDE.txt` for complete setup instructions.

## 🎨 Customization

### Colors
Main theme colors can be modified in `custom.css`:
- Primary: `#B5986E` (Gold)
- Secondary: `#24194A` (Dark Purple)
- Background: `#F3ECE3` (Light Beige)

### JavaScript Features
- Sticky header with smooth transitions
- Mobile menu animations
- Button hover effects
- Language switching functionality

## 📱 Mobile Features

- Responsive navigation menu
- Touch-friendly buttons
- Optimized images
- Mobile-first design approach

## 🔧 Development

### Local Development
1. **Install XAMPP/WAMP**
   - Download and install XAMPP/WAMP
   - Start Apache and MySQL services

2. **Setup Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create new database (e.g., `homelite_properties`)
   - Note database name, username (root), password (blank/your password)

3. **Install WordPress**
   - Download WordPress from wordpress.org
   - Extract to your web directory (e.g., `C:\xampp\htdocs\propertysite`)
   - Run installation: http://localhost/propertysite
   - Complete WordPress installation with database details

4. **Clone/Add Theme**
   - Clone this repository OR
   - Download and extract theme to `wp-content/themes/propertytheme/`

5. **Configure Theme**
   - Login to WordPress admin
   - Install & activate "Advanced Custom Fields (ACF)" plugin
   - Activate "Property Theme" from Appearance → Themes
   - Follow `ACF_FIELDS_GUIDE.txt` to setup all dynamic fields

6. **Final Setup**
   - Go to Settings → Permalinks → Save (to refresh rewrite rules)
   - Add sample content using ACF fields guide
   - Your property website is ready!

### Git Workflow
```bash
git add .
git commit -m "Your commit message"
git push origin main
```

## 📞 Support

For theme support and customization:
- Check `ACF_FIELDS_GUIDE.txt` for field setup
- Review WordPress documentation
- Contact theme developer

## 📝 Changelog

### v1.0.0 (Current)
- Initial theme release
- Property post type
- ACF integration
- Responsive design
- Contact forms
- Mobile optimization

## 📄 License

This theme is licensed under GPL v2 or later.

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Submit pull request

---

**Built with ❤️ for property professionals**