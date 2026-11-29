🎵 Vibely – Music Admin Dashboard (Laravel)

Vibely is an admin dashboard for a music streaming platform, built with Laravel 12. It provides a clean, responsive back-office interface for managing songs, artists, albums, categories, users, messages and notifications.

Status: The UI and page routing are complete. The CRUD forms (add / edit / delete) are currently front-end modals and are not yet connected to database models.

✨ Features
Dashboard: overview stats, plays-per-month, top artists, recent songs and latest messages
Songs: list view with add / edit / delete modals
Artists: artist management UI
Albums: album management UI
Categories: genre / category management UI
Users: user management UI
Messages: inbox view with message and delete actions
Notifications: notification list page
Settings: admin profile, change password, site settings and preferences
Responsive layout: collapsible sidebar drawer on small screens, top bar with search and notification badge
Reusable Blade partials: shared header, sidebar and footer includes
🛠️ Tech Stack
Layer	Technology
Backend	PHP 8.2+, Laravel 12
Frontend	Blade templates, Bootstrap 5.3, Font Awesome 6
Build tool	Vite 7, Tailwind CSS 4
Database	SQLite (default)
Testing	Pest 3
Local env	XAMPP / php artisan serve
📁 Project Structure
Vibely_app/
├── app/Http/Controllers/     # Dashboard, Songs, Artist, Albums, Categories,
│                             # Users, Messages, Notification, Settings
├── resources/views/          # Blade pages (dashboard, songs, albums, ...)
│   └── includes/             # header, sidebar, footer partials
├── public/assets/            # css/, js/, images/ (custom styles & logo)
├── routes/web.php            # Web routes
├── database/                 # Migrations, factories, seeders
└── tests/                    # Pest tests
🔗 Routes
URL	Route name	Page
/	home	Dashboard
/songs	songs	Songs
/artist	artist	Artists
/album	albums	Albums
/category	categories	Categories
/users	users	Users
/message	messages	Messages
/notify	notification	Notifications
/settings	settings	Settings
⚙️ Requirements
PHP 8.2 or higher
Composer
Node.js and npm
XAMPP (optional) or any PHP-capable local server
🚀 Installation
Clone the repository
bash
git clone https://github.com/fenil139/vibely-app-laravel.git
cd vibely-app-laravel
Install PHP dependencies
bash
composer install
Create your environment file
bash
copy .env.example .env      # Windows
# cp .env.example .env      # macOS / Linux
Generate the application key
bash
php artisan key:generate
Set up the database (SQLite by default)
bash
type nul > database\database.sqlite      # Windows
# touch database/database.sqlite         # macOS / Linux
php artisan migrate
Install and build front-end assets
bash
npm install
npm run build
Start the development server
bash
php artisan serve

Open http://127.0.0.1:8000 in your browser.

Or run the one-line setup: composer run setup For live development with Vite, queue and logs: composer run dev

Running with XAMPP

Place the project in C:\xampp\htdocs\, start Apache, and visit http://localhost/Vibely_app/public.

🧪 Running Tests
bash
composer test
🗺️ Roadmap
[ ] Create models and migrations for songs, artists, albums, categories and messages
[ ] Connect CRUD modals to controllers with validation
[ ] Admin authentication (login / logout)
[ ] Audio file and cover image uploads
[ ] Real-time dashboard statistics
[ ] Working search
🔒 Security Notes
Never commit your .env file. It is already listed in .gitignore.
Set APP_DEBUG=false in production.
👤 Author

Fenil – @fenil139

📄 License

This project is open-sourced software licensed under the MIT license.