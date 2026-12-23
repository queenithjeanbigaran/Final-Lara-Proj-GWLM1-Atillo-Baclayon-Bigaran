# ShelfWise — complete project with Member 2 implementation

This ZIP is based on the `SHELFWISE.zip` project supplied by Rubie Jane Baclayon. It preserves the original Laravel application files and integrates Member 2's four modules.

## Member 2 ownership
- Book categories
- Books
- Member types
- Library members

The implementation follows `docs/erd/shelfwise-erd.png` for Member 2 table fields and relationships. It retains the original app layout, sidebar, forest/gold/sand color tokens, and light/dark theme. Existing authentication, dashboard, and other team modules are preserved.

## Before using
The uploaded source archive did not include Git metadata (`.git`). This ZIP therefore contains the complete project files, not a Git clone or a branch. Use your existing cloned repository for branch/commit/push operations.

## Create/use your branch in the existing clone
```bash
git status
git switch main
git pull origin main
git switch -c dev-member2-Baclayon
```
If the branch already exists, use `git switch dev-member2-Baclayon` instead of creating it again.

## Install into your existing clone
Recommended: make a backup or commit your current work first. Then copy the contents of this ZIP into the root of your cloned repository, allowing the included Member 2 files to merge into their matching folders. The integrated `routes/web.php` and `resources/views/layouts/navigation.blade.php` preserve the original routes and add Member 2 routes/navigation.

Then run from the project root:
```bash
composer install
copy .env.example .env
php artisan key:generate
````
On Windows PowerShell, create the SQLite database if using the default SQLite configuration:
```powershell
New-Item -ItemType File -Force database/database.sqlite
```
Then run:
```bash
php artisan migrate --seed
php artisan db:seed --class=Member2Seeder
npm install
npm run build
php artisan serve
```
The first `php artisan migrate --seed` runs the project's existing default seeders. The explicit `Member2Seeder` command adds Member 2's initial book categories and member types. `firstOrCreate` prevents duplicate seed rows when rerun.

## Member 2 routes
- `/book-categories`
- `/books`
- `/member-types`
- `/library-members`

All four modules provide create, list, edit, update, and delete functionality. Search is available on listing pages and updates as the user types (with standard GET fallback). Listing pages use pagination. Delete endpoints are protected by the existing `can:delete-records` gate, which allows Admin users only.

## Important data rules
- Book categories cannot be deleted while books reference them.
- Member types cannot be deleted while library members reference them.
- Books or members with reservation/borrowing history are protected from deletion when the corresponding Member 3 models/tables exist.
- ISBN, category name, member code, and member email are validated for uniqueness.
- The migrations use `restrictOnDelete` for category/type foreign keys.

## Validate
```bash
php artisan route:list
php artisan migrate:status
php artisan test --filter=Member2RoutesTest
```

Do not push directly to `main`. Commit and push Member 2 work to `dev-member2-Baclayon`, then open a pull request for the group leader.
