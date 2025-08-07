# Digital Borrowing Manager

A simple, efficient web application for tracking borrowed items in small teams, clubs, or classrooms. Built with PHP, MySQL, Bootstrap, and vanilla JavaScript - no paid APIs required!

## 🌟 Features

- **📝 Add Items**: Record borrowed items with borrower details and due dates
- **📊 Dashboard**: View all items with status indicators and statistics
- **🔄 Return Items**: Mark items as returned with one click
- **🗑️ Delete Records**: Remove item records when no longer needed
- **⚠️ Overdue Detection**: Automatic highlighting of overdue items
- **🔍 Search & Filter**: Find items by name, borrower, or status
- **📱 Responsive Design**: Works perfectly on desktop and mobile devices
- **🎨 Modern UI**: Clean, intuitive interface built with Bootstrap 5

## 🛠️ Tech Stack

### Frontend
- HTML5
- CSS3 with custom styling
- Bootstrap 5 for responsive design
- Vanilla JavaScript for interactivity
- Bootstrap Icons

### Backend
- PHP (no framework required)
- MySQL/MariaDB database
- PDO for secure database operations

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Web server (Apache/Nginx)
- Modern web browser

## 🚀 Installation

### Option 1: Local Development (XAMPP/WAMP/Laragon)

1. **Download and install** XAMPP, WAMP, or Laragon
2. **Clone or download** this project to your web server directory:
   \`\`\`
   # For XAMPP
   C:\xampp\htdocs\borrow-manager\
   
   # For WAMP
   C:\wamp64\www\borrow-manager\
   \`\`\`

3. **Start your web server** and MySQL service

4. **Create the database**:
   - Open phpMyAdmin (usually at http://localhost/phpmyadmin)
   - Import the `database/borrow_manager.sql` file
   - Or run the SQL commands manually

5. **Configure database connection**:
   - Open `db.php`
   - Update the database credentials if needed:
     \`\`\`php
     $host = 'localhost';
     $dbname = 'borrow_manager';
     $username = 'root';        // Your MySQL username
     $password = '';            // Your MySQL password
     \`\`\`

6. **Access the application**:
   - Open your browser and go to `http://localhost/borrow-manager`

### Option 2: Production Server

1. Upload all files to your web server
2. Create a MySQL database and import the SQL schema
3. Update `db.php` with your production database credentials
4. Ensure proper file permissions are set
5. Access your domain to start using the application

## 📁 Project Structure

\`\`\`
borrow-manager/
├── index.php                → Main dashboard
├── add_item.php             → Add new borrowed item
├── return_item.php          → Mark item as returned
├── delete_item.php          → Delete item record
├── db.php                   → Database connection
├── templates/
│   ├── header.php           → Common header layout
│   └── footer.php           → Common footer layout
├── assets/
│   ├── css/style.css        → Custom styles
│   └── js/main.js           → JavaScript functionality
├── database/
│   └── borrow_manager.sql   → Database schema
└── README.md                → This file
\`\`\`

## 💾 Database Schema

The application uses a single table `borrowed_items` with the following structure:

| Field | Type | Description |
|-------|------|-------------|
| id | INT (Primary Key) | Unique identifier |
| item_name | VARCHAR(100) | Name of the borrowed item |
| borrower_name | VARCHAR(100) | Name of the person who borrowed it |
| contact_info | VARCHAR(150) | Email or phone (optional) |
| due_date | DATE | When the item should be returned |
| status | ENUM | 'borrowed' or 'returned' |
| created_at | TIMESTAMP | When the record was created |
| returned_at | TIMESTAMP | When the item was returned (nullable) |

## 🎯 Usage Guide

### Adding a New Item
1. Click "Add New Item" from the dashboard
2. Fill in the item details:
   - **Item Name**: Be descriptive (e.g., "MacBook Pro Charger")
   - **Borrower Name**: Full name of the person
   - **Contact Info**: Email or phone (optional but recommended)
   - **Due Date**: When the item should be returned
3. Click "Add Item" to save

### Managing Items
- **View All Items**: The dashboard shows all items with their current status
- **Filter Items**: Use the filter buttons to show only borrowed, returned, or overdue items
- **Search**: Use the search bar to find specific items or borrowers
- **Sort**: Choose how to sort items (newest, oldest, due soon, alphabetical)

### Returning Items
1. Find the item on the dashboard
2. Click the "Mark Returned" button
3. Confirm the action
4. The item status will update to "Returned"

### Overdue Items
- Items past their due date are automatically highlighted in red
- The system shows how many days overdue each item is
- Use the "Overdue" filter to see all overdue items at once

## 🎨 Customization

### Styling
- Edit `assets/css/style.css` to customize colors, fonts, and layout
- The app uses CSS custom properties for easy theme customization:
  \`\`\`css
  :root {
      --primary-color: #0d6efd;
      --success-color: #198754;
      --warning-color: #ffc107;
      --danger-color: #dc3545;
  }
  \`\`\`

### Functionality
- Modify `assets/js/main.js` to add new JavaScript features
- Update PHP files to add new functionality or change business logic
- Extend the database schema if you need additional fields

## 🔒 Security Features

- **SQL Injection Protection**: Uses PDO prepared statements
- **XSS Prevention**: All user input is properly escaped
- **Input Validation**: Both client-side and server-side validation
- **Error Handling**: Proper error logging and user-friendly messages

## 🌟 Bonus Features Ideas

Here are some enhancements you could add:

- **User Authentication**: Add login system for multiple users
- **Email Reminders**: Send automatic reminders for due items
- **Export Data**: Add CSV export functionality
- **Item Categories**: Organize items by type or department
- **Photo Upload**: Allow photos of borrowed items
- **Barcode Scanning**: Use device camera to scan item barcodes
- **Return History**: Track return patterns and statistics
- **Mobile App**: Create a companion mobile app

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
- Check your database credentials in `db.php`
- Ensure MySQL service is running
- Verify the database exists and is accessible

**Items Not Displaying**
- Check if the database has data
- Verify the SQL queries are working
- Look for PHP errors in your server logs

**Styling Issues**
- Ensure Bootstrap CSS is loading properly
- Check for conflicts in custom CSS
- Verify all asset paths are correct

**JavaScript Not Working**
- Check browser console for errors
- Ensure Bootstrap JS is loading
- Verify custom JavaScript file is included

## 📞 Support

If you encounter any issues or have questions:

1. Check the troubleshooting section above
2. Review the code comments for guidance
3. Test with sample data to isolate issues
4. Check your web server and PHP error logs

## 📄 License

This project is open source and available under the MIT License. Feel free to modify and distribute as needed for your organization.

## 🤝 Contributing

Contributions are welcome! Feel free to:
- Report bugs
- Suggest new features
- Submit pull requests
- Improve documentation

---

**Happy borrowing management!** 📚⚡🔧
