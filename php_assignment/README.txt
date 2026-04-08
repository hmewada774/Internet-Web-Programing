================================================================
  PHP & MySQL Web Development — Assignment Solutions
  Complete Source Code Package
================================================================

FOLDER STRUCTURE
----------------
php_assignment/
├── README.txt                         ← You are here
│
├── assignment1_auth/                  ← Q1: User Auth System
│   ├── schema.sql                     ← Run this first in MySQL
│   ├── db_connect.php                 ← Database credentials
│   ├── register.php                   ← Registration form + logic
│   ├── login.php                      ← Login + Session + Cookie
│   ├── dashboard.php                  ← Protected page
│   └── logout.php                     ← Destroy session + cookie
│
├── assignment2_contact/               ← Q2: Contact Form + XML
│   ├── contact.php                    ← Form + mail() + XML save
│   ├── xml_handler.php                ← SimpleXML CRUD functions
│   ├── view_contacts.php              ← Read + display XML data
│   ├── contacts.xml                   ← Auto-created on first submit
│   └── db_connect.php                 ← (placeholder, not used)
│
└── assignment3_ajax/                  ← Q3: AJAX Product Search
    ├── schema.sql                     ← Run this first in MySQL
    ├── db_connect.php                 ← Database credentials
    ├── index.html                     ← Search UI (AJAX frontend)
    └── search.php                     ← JSON API endpoint


================================================================
  QUICK SETUP (XAMPP / WAMP)
================================================================

STEP 1 — Copy files
  Copy the entire php_assignment/ folder into:
    XAMPP → C:\xampp\htdocs\
    WAMP  → C:\wamp64\www\
    Linux → /var/www/html/

STEP 2 — Import databases
  Open phpMyAdmin → http://localhost/phpmyadmin
  
  For Assignment 1:
    Click "New" → Create database: auth_system
    Select auth_system → Import tab
    Upload: assignment1_auth/schema.sql  → Go

  For Assignment 3:
    Click "New" → Create database: product_search
    Select product_search → Import tab
    Upload: assignment3_ajax/schema.sql  → Go

  (Assignment 2 uses XML only — no database needed)

STEP 3 — Update DB credentials (if needed)
  Edit db_connect.php in each assignment folder:
    define('DB_USER', 'root');      ← your MySQL username
    define('DB_PASS', '');          ← your MySQL password

STEP 4 — Open in browser
  Assignment 1: http://localhost/php_assignment/assignment1_auth/register.php
  Assignment 2: http://localhost/php_assignment/assignment2_contact/contact.php
  Assignment 3: http://localhost/php_assignment/assignment3_ajax/index.html


================================================================
  TESTING EACH ASSIGNMENT
================================================================

Assignment 1 — Auth System
  1. Go to register.php → Create an account
  2. Go to login.php → Log in → You should see dashboard
  3. Try login with wrong password → Error should appear
  4. Log out → Try accessing dashboard.php directly → Redirects to login
  5. Log in again with "Remember Me" checked
  6. Close browser, reopen → Should auto-login from cookie

Assignment 2 — Contact + XML
  1. Go to contact.php → Fill and submit the form
  2. Check contacts.xml was created/updated in the folder
  3. Go to view_contacts.php → Your message should appear
  4. Click Delete → Entry should be removed from XML
  5. Note: mail() only works on a live server with an SMTP MTA configured.
     On localhost, the XML save will still work even if mail() fails.

Assignment 3 — AJAX Search
  1. Open index.html in browser
  2. Type in the search box → Products appear instantly (no reload)
  3. Click category buttons → Filters apply via AJAX
  4. Open DevTools (F12) → Network tab
  5. Type a character → See only small JSON requests, NOT full HTML pages
  6. Compare response sizes vs a traditional form reload


================================================================
  KEY CONCEPTS DEMONSTRATED
================================================================

Assignment 1:
  - MySQLi Prepared Statements (prevents SQL injection)
  - password_hash() + password_verify() with bcrypt
  - session_start(), $_SESSION, session_regenerate_id()
  - setcookie() with httponly + samesite flags
  - Login guard pattern (redirect if not authenticated)

Assignment 2:
  - PHP mail() with From/Reply-To headers
  - SimpleXMLElement for creating and reading XML
  - DOMDocument for pretty-printed XML output
  - CRUD operations on flat XML file (no database)
  - htmlspecialchars() for XSS prevention

Assignment 3:
  - fetch() API for asynchronous HTTP requests
  - Debouncing (300ms) to limit request frequency
  - Dynamic SQL with prepared statements
  - JSON encoding with json_encode()
  - MySQL B-tree INDEX on search columns
  - performance.now() for measuring response time


================================================================
  TECHNOLOGIES USED
================================================================
  Backend  : PHP 8.0+
  Database : MySQL 8.0+ (via MySQLi)
  XML      : PHP SimpleXML + DOMDocument
  Frontend : HTML5, CSS3, Vanilla JavaScript (ES6+)
  AJAX     : Fetch API (no jQuery required)
  Server   : Apache (XAMPP/WAMP)
================================================================
