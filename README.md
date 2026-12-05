# Quijano Library: Roles and Authorization

## 1. Authentication and authorization

Last week, the project answered “Who is signed in?” through `LoginController` and Laravel's authentication system. This week, `BookPolicy` answers “What is this signed-in user allowed to do?” by checking the user's `role`.

## 2. The `role` attribute and `$fillable`

The users table gets a string `role` column with a `user` default, while `app/Models/User.php` deliberately leaves `role` out of `$fillable`. Tinker can set `$user->role = 'admin'` and call `save()` because `$fillable` filters mass assignment such as `User::create($attributes)`; it does not block direct property assignment.

## 3. A 403 versus the login page

The `auth` middleware on the `books.create`, `books.store`, `books.edit`, `books.update`, and `books.destroy` routes redirects a guest to `login`. A signed-in non-admin passes that middleware, then `Gate::authorize()` consults `BookPolicy` and returns 403 when the role check fails.

## 4. Public book browsing

`books.index` and `books.show` remain public, and `BookPolicy::viewAny()` and `view()` return `true` to state that browsing is allowed. The policy's create, update, and delete rules are separate, so reading the ISBN, title, author, genre, and page count does not require permission to change a book.

## 5. One authorization rule

Both `BooksController` and `resources/views/books/index.blade.php` ask the `BookPolicy` rather than implementing a role comparison themselves. Duplicating the comparison in each place could make the screen hide a control while the route allows the action, or show a control that the route refuses, after one copy changes.

## 6. Session lifetime

`SESSION_LIFETIME` is the number of idle minutes before the session expires; it is not a limit on total time since login, and continued activity keeps the session active. There is no warning because the app has no countdown or pre-expiry notification; expiry is discovered on a later request, when the `auth` middleware sends the user to login. In `config/session.php`, `http_only` defaults to `true` so JavaScript cannot read the session cookie, and `same_site` defaults to `lax` to limit sending it with cross-site requests.
