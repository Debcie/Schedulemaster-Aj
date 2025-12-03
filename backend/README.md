Aj's Todo List — PHP + MySQL backend

Files in this folder:
- `api.php`  — Simple REST API (GET/POST/PUT/DELETE)
- `init_db.sql` — SQL to create `ajtodolist` DB and `tasks` table

Quick setup (XAMPP on Windows / Linux):
1. Copy this folder's `api.php` into your XAMPP `htdocs` directory, e.g. `C:\xampp\htdocs\AjTodo\api.php` (or keep inside a folder).
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) and run `init_db.sql` (SQL tab) to create database and table, or run from terminal:

   ```bash
   mysql -u root < init_db.sql
   ```

3. By default `api.php` uses DB host `127.0.0.1`, user `root`, password `''` and DB `ajtodolist` — change these in `api.php` if your XAMPP config differs.

4. Place the client `AjTodoList-Fixed.html` in the same htdocs folder (or move the whole project into htdocs). Open the client via HTTP, e.g.:

   `http://localhost/AjTodoList-Fixed.html`

5. In the app header, enable the **Server** toggle to switch from localStorage to the PHP backend. Actions (create/edit/delete/move) will then call the API.

Notes & Troubleshooting:
- CORS: `api.php` allows all origins for development. For production, restrict origins.
- If your MySQL `root` has a password, update `$DB_PASS` in `api.php`.
- Ensure `api.php` path matches `API_BASE` in the HTML. If you put `api.php` at `http://localhost/AjTodo/api.php`, set `API_BASE = '/AjTodo/api.php'` in the client.
