# Feladat 3: Role-based jogosultságkezelő rendszer

## Leírás
Jogosultságkezelő rendszer, ahol a felhasználóknak különböző szerepköreik (role-ok) vannak, és ezek határozzák meg, hogy milyen műveleteket végezhetnek el.

## Adatbázis beállítása
1. Nyisd meg a `setup.php` fájlt a böngészőben
2. Ez létrehozza az `rbac_system` adatbázist és a szükséges táblákat

## Fájlok:
- `setup.php` - Adatbázis és táblák létrehozása
- `Database.php` - Adatbázis csatlakozás osztály
- `Auth.php` - Jogosultságkezelő osztály (login, hasPermission, getUserRole stb.)
- `middleware.php` - Jogosultság ellenőrzés függvény
- `login.php` - Bejelentkezési form
- `dashboard.php` - Vezérlőpult (szerepkör, jogosultságok, dinamikus menü)
- `posts.php` - Bejegyzések megtekintése (view_post jogosultság)
- `create_post.php` - Új bejegyzés létrehozása (create_post jogosultság)
- `edit_post.php` - Bejegyzés szerkesztése (edit_post jogosultság)
- `delete_post.php` - Bejegyzés törlése (delete_post jogosultság)
- `manage_users.php` - Felhasználók kezelése (manage_users jogosultság)
- `logout.php` - Kijelentkezés

## Teszt bejelentkezések:

### Admin (teljes hozzáférés):
- Username: admin_user
- Password: admin123
- Jogosultságok: create_post, edit_post, delete_post, view_post, manage_users

### Editor (szerkesztés, de nem törlés):
- Username: editor_user
- Password: editor123
- Jogosultságok: create_post, edit_post, view_post

### Viewer (csak megtekintés):
- Username: viewer_user
- Password: viewer123
- Jogosultságok: view_post

## Jogosultságok:
1. **create_post** - Új bejegyzés létrehozása
2. **edit_post** - Bejegyzés szerkesztése
3. **delete_post** - Bejegyzés törlése
4. **view_post** - Bejegyzés megtekintése
5. **manage_users** - Felhasználók és szerepkörök kezelése

## Auth osztály metódusai:
- `login()` - Bejelentkezés
- `hasPermission()` - Jogosultság ellenőrzés
- `getUserRole()` - Felhasználó szerepköre
- `getRolePermissions()` - Szerepkör jogosultságai
- `getUserById()` - Felhasználó adatai
- `getAllUsers()` - Összes felhasználó
- `getAllRoles()` - Összes szerepkör
- `updateUserRole()` - Szerepkör módosítása
- `deleteUser()` - Felhasználó törlése

## Biztonsági megoldások:
- Session-based hitelesítés
- Jogosultság-ellenőrzés minden védett oldalon
- 403 Forbidden válasz jogosulatlan hozzáférés esetén
- Prepared statements az SQL injection megelőzésére
- Dinamikus menü a felhasználó jogosultságai alapján
