# Small Business Marketplace

## Folders
| Folder | Contents |
|---|---|
| `frontend/` | The pages (HTML), `style.css`, `script.js` and the uploaded images |
| `backend/classes/` | The PHP classes (OOP) |
| `backend/actions/` | One file for each form |
| `backend/database/` | The database file and the admin script |

## How to run on XAMPP
1. Copy the `marketplace` folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `backend/database/marketplace.sql`.
4. Create the admin from the project folder:
   `C:\xampp\php\php.exe backend/database/create_admin.php admin@example.com "Admin#12345"`
5. Open http://localhost/marketplace/frontend/

There is no mail server, so the password reset link is written to `backend/logs/mail.log`.

## OOP concepts
| Concept | Where |
|---|---|
| Inheritance | `Customer`, `BusinessOwner`, `Admin` extend `User`. `Product`, `Service` extend `Listing` |
| Abstraction | `User` and `Listing` are abstract classes |
| Polymorphism | `getHomePage()` and `getTypeName()` |
| Encapsulation | private and protected properties with getters |
