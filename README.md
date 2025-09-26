# ☕ Coffee Bliss - Full Stack Web Application

A modern coffee shop website with user authentication, built with PHP, MySQL, HTML, CSS, and JavaScript.

## 🚀 Features

- **User Authentication**: Secure login and registration system
- **Session Management**: Proper session handling with database storage
- **Responsive Design**: Works on desktop and mobile devices
- **Dashboard**: User dashboard with analytics and coffee management
- **Security**: Password hashing, CSRF protection, and secure sessions
- **Database Integration**: MySQL with PDO for secure database operations

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for Apache)

## 🛠️ Installation & Setup

### Local Development

1. **Clone/Download the project** to your web server directory (e.g., `htdocs`, `www`, etc.)

2. **Set up environment variables** (optional for local development):
   ```bash
   export DB_HOST=127.0.0.1
   export DB_USERNAME=root
   export DB_PASSWORD=
   export DB_DATABASE=coffee_bliss_db
   export DB_PORT=3306
   ```

3. **Initialize the database**:
   Navigate to `http://localhost/your-project/admin/init_database.php` in your browser to create the database and tables automatically.

4. **Default login credentials**:
   - **Email**: `admin@coffeebliss.com`
   - **Password**: `admin123`

### Coolify Deployment

For deployment on Coolify platform:

1. **Set environment variables** in Coolify dashboard:
   ```
   APP_ENV=production
   DB_DATABASE=default
   DB_HOST=your-db-host
   DB_PASSWORD=your-db-password
   DB_PORT=3306
   DB_USERNAME=root
   ```

2. **Deploy the application** - Coolify will automatically handle the deployment

3. **Initialize database** - After deployment, visit `your-domain.com/admin/init_database.php` to set up the database

## 📁 Project Structure

```
coffee-bliss/
├── admin/
│   └── init_database.php      # Database initialization script
├── config/
│   ├── database.php           # Database configuration
│   └── init_db.sql           # SQL schema file
├── image/                     # Static images
├── includes/
│   └── auth.php              # Authentication functions
├── index.php                 # Homepage
├── login.php                 # Login page
├── signup.php                # Registration page  
├── dashboard.php             # User dashboard
├── logout.php                # Logout handler
├── style.css                 # Styles
├── script.js                 # JavaScript
├── .htaccess                 # Apache configuration
└── README.md                 # This file
```

## 🗄️ Database Schema

### Users Table
- `id` - Primary key
- `full_name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `created_at` - Account creation timestamp
- `updated_at` - Last update timestamp

### Sessions Table
- `id` - Session ID
- `user_id` - Foreign key to users table
- `created_at` - Session creation timestamp
- `expires_at` - Session expiration timestamp

## 🔐 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **Session Security**: Database-backed sessions with expiration
- **SQL Injection Protection**: PDO prepared statements
- **XSS Protection**: Input sanitization and output escaping
- **CSRF Protection**: Form validation and secure redirects

## 🌟 Usage

1. **Registration**: New users can sign up with their name, email, and password
2. **Login**: Existing users can log in with their credentials
3. **Dashboard**: Access to coffee analytics, flavors, orders, and more
4. **Logout**: Secure logout that cleans up sessions

## 🔧 Configuration

The application uses environment variables for configuration:

- `DB_HOST`: Database host (default: 127.0.0.1)
- `DB_USERNAME`: Database username (default: root)
- `DB_PASSWORD`: Database password (default: empty)
- `DB_DATABASE`: Database name (default: splitwise_db)
- `DB_PORT`: Database port (default: 3306)

## 🚨 Important Notes

1. **Change default credentials** after first login
2. **Set strong environment variables** for production
3. **Enable HTTPS** in production
4. **Regular security updates** recommended
5. **Backup database** regularly

## 🐛 Troubleshooting

### Database Connection Issues
- Verify database credentials
- Check if MySQL service is running
- Ensure database exists

### Permission Issues
- Check file permissions (755 for directories, 644 for files)
- Ensure web server can read/write session files

### .htaccess Issues
- Verify mod_rewrite is enabled
- Check Apache configuration

## 📝 License

This project is open source and available under the MIT License.

## 🤝 Support

For support and questions, please contact the development team or create an issue in the project repository.

---

**Enjoy your Coffee Bliss experience! ☕**
