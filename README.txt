SETUP ON YOUR COMPUTER (XAMPP)
1. Install XAMPP (PHP 8+), then start Apache and MySQL.
2. Copy the therapy-site folder into xampp/htdocs.
3. Open http://localhost/phpmyadmin, choose Import, and select schema.sql.
4. In config.php set SETUP_KEY and, if needed, the database login.
5. Visit http://localhost/therapy-site/setup.php to create the admin account, then delete setup.php.
6. Open http://localhost/therapy-site/

PHOTO
Save her picture as photo.jpg (lowercase) in the therapy-site folder, next to index.php.
A portrait (upright) picture works best.

UPDATING AN EARLIER VERSION
Already imported schema.sql before? Import upgrade.sql once instead. New installs need only schema.sql.

EMAIL
PHP mail() usually does NOT send from XAMPP without SMTP configuration.
Most web hosts support it, but messages may land in spam. For reliable delivery
use PHPMailer with an SMTP account. Bookings always show on the admin page.
To change the notification address, edit NOTIFY_EMAIL in config.php.

BEFORE GOING LIVE
Use HTTPS, a strong database password, and remove schema.sql, README.txt and setup.php
from the server. Add a privacy notice, since you are storing client details.
