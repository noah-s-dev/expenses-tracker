# 💰 Personal Expense Tracker

A comprehensive web-based expense tracking application that helps users manage their personal finances, categorize expenses, and generate detailed reports.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.1.3
- **Charts**: Chart.js 3.9.1
- **Icons**: Bootstrap Icons 1.7.2
- **Server**: Apache/Nginx with mod_rewrite
- **Security**: CSRF protection, password hashing, session management

## 📋 Project Overview

The Personal Expense Tracker is a full-featured web application designed to help individuals and families track their daily expenses, categorize spending, and gain insights into their financial habits. Built with modern web technologies, it provides an intuitive interface for managing personal finances with robust security features.

## ✨ Key Features

### Core Functionality
- **User Authentication**: Secure login/registration system with password hashing
- **Expense Management**: Add, edit, delete, and categorize expenses
- **Category System**: Pre-defined and custom categories with color coding
- **Dashboard**: Overview of monthly spending with key metrics
- **Reports**: Detailed expense analysis and visualizations

### Advanced Features
- **Multi-User Support**: Individual user accounts with data isolation
- **Date Filtering**: Filter expenses by date ranges
- **Search & Filter**: Find specific expenses quickly
- **Export Capabilities**: Download expense data for external analysis
- **Responsive Design**: Works seamlessly on all devices

### Security Features
- **CSRF Protection**: Prevents cross-site request forgery attacks
- **Session Management**: Secure user sessions with timeout
- **Input Validation**: Comprehensive data sanitization and validation
- **SQL Injection Prevention**: Prepared statements and parameterized queries

## 👥 User Roles

### Regular User
- Create and manage personal expense records
- View personal spending analytics
- Manage personal expense categories
- Generate personal expense reports
- Update personal profile information

### Administrator (Future Enhancement)
- Manage all users and their data
- System-wide analytics and reporting
- Category management for all users
- System configuration and maintenance

## 🏗️ Project Structure

```
expenses-tracker/
├── assets/
│   └── css/
│       └── style.css              # Custom styles and themes
├── config/
│   └── database.php               # Database configuration
├── includes/
│   ├── Database.php               # Database connection class
│   ├── functions.php              # Utility functions
│   └── session.php                # Session management
├── pages/
│   ├── dashboard.php              # Main dashboard
│   ├── expenses.php               # Expense listing
│   ├── add_expense.php            # Add new expense
│   ├── edit_expense.php           # Edit expense
│   ├── delete_expense.php         # Delete expense
│   ├── categories.php             # Category management
│   ├── add_category.php           # Add new category
│   ├── edit_category.php          # Edit category
│   ├── delete_category.php        # Delete category
│   ├── reports.php                # Expense reports
│   ├── profile.php                # User profile
│   ├── login.php                  # User authentication
│   ├── register.php               # User registration
│   └── logout.php                 # User logout
├── sql/
│   ├── setup.sql                  # Database schema
│   └── sample_data.sql            # Sample data for testing
├── .htaccess                      # Apache configuration
├── index.php                      # Application entry point
└── README.md                      # This file
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (Apache)

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/expenses-tracker.git
   cd expenses-tracker
   ```

2. **Configure Database**
   - Create a new MySQL database
   - Update `config/database.php` with your database credentials
   - Ensure the database user has appropriate permissions

3. **Set Up Database Schema**
   ```bash
   # Option 1: Using MySQL command line
   mysql -u username -p database_name < sql/setup.sql
   
   # Option 2: Using phpMyAdmin
   # Import sql/setup.sql into your database
   ```

4. **Add Sample Data (Optional)**
   ```bash
   mysql -u username -p database_name < sql/sample_data.sql
   ```

5. **Configure Web Server**
   
   **For Apache:**
   - Point your web server to the project directory
   - Ensure mod_rewrite is enabled for Apache
   - Set appropriate file permissions
   
   **If installing in a subdirectory (e.g., `http://localhost/project_name`):**
   - Open the `.htaccess` file in the project root
   - Uncomment the `RewriteBase` line and set it to your project directory:
     ```apache
     RewriteBase /project_name
     ```
   - Replace `project_name` with your actual project folder name
   
   **For root installation (e.g., `http://localhost`):**
   - The `.htaccess` file is already configured correctly
   - No additional changes needed

6. **Test the Application**
   - Navigate to your project URL (e.g., `http://localhost/project_name` or `http://localhost`)
   - Register a new account or use demo credentials
   - Verify all functionality works correctly
   
   **Note:** The application uses relative paths for redirects, so it will work correctly whether installed in the root directory or a subdirectory, as long as the `.htaccess` file is properly configured.

### Demo Credentials
- **Username**: `demo_user`
- **Password**: `demo123`

## 📱 Usage

### Getting Started
1. **Registration**: Create a new account with your details
2. **Login**: Access your personalized dashboard
3. **Add Categories**: Set up expense categories that match your spending habits
4. **Record Expenses**: Start tracking your daily expenses
5. **Review Reports**: Analyze your spending patterns and trends

### Daily Workflow
1. **Add Expenses**: Record expenses as they occur
2. **Categorize**: Assign appropriate categories to each expense
3. **Review**: Check your dashboard for spending overview
4. **Analyze**: Use reports to understand spending patterns
5. **Adjust**: Modify categories and track recurring expenses

### Best Practices
- **Regular Updates**: Record expenses daily for accurate tracking
- **Consistent Categories**: Use consistent category names for better analysis
- **Detailed Descriptions**: Add notes to expenses for future reference
- **Regular Reviews**: Check reports monthly to identify spending trends

## 🎯 Intended Use

### Personal Finance Management
- Track daily, weekly, and monthly expenses
- Monitor spending patterns and identify areas for improvement
- Set and track budget goals
- Prepare for tax season with organized expense records

### Family Budgeting
- Manage household expenses across multiple categories
- Track shared expenses and individual spending
- Plan for major purchases and savings goals
- Teach financial literacy to family members

### Small Business (Future Enhancement)
- Track business-related expenses
- Generate expense reports for accounting
- Monitor business spending patterns
- Prepare financial statements

### Educational Purposes
- Learn about personal finance management
- Understand expense tracking concepts
- Practice web development with a real-world application
- Study PHP and MySQL implementation patterns

## 🔒 Security Considerations

### Data Protection
- All user data is isolated by user ID
- Passwords are securely hashed using PHP's password_hash()
- Sessions are managed securely with timeout protection
- CSRF tokens prevent unauthorized form submissions

### Privacy
- No user data is shared between accounts
- All database queries use prepared statements
- Input validation prevents malicious data entry
- Session data is stored securely

---

# 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---