# PHP_Laravel12_Get_Route_List


---

## Step 1: Install Laravel 12

```bash
composer create-project laravel/laravel PHP_Laravel12_Get_Route_List "12.*"
```

**Explanation:**  
This command installs a fresh Laravel 12 project in a folder named **PHP_Laravel12_Get_Route_List**.  
It contains all the default Laravel folders, configuration files, and dependencies needed to build your application.

---

## Step 2: Navigate to Project Directory

```bash
cd PHP_Laravel12_Get_Route_List
```

**Explanation:**  
Moves into your newly created Laravel project so you can run Artisan commands and manage the application.

---

## Step 3: Run the Development Server

```bash
php artisan serve
```

**Explanation:**  
Starts Laravel’s built-in development server.  
You can now open:

```
http://127.0.0.1:8000
```

to see the default Laravel welcome page.

---

## Step 4: Create a Simple Route

File: `routes/web.php`

```php
// Define a simple GET route that returns a text message
Route::get('simple-route', function () {
    return 'This is Simple Route Example ';
});
```

**Explanation:**  
A simple route that responds with plain text when accessed.  
Open:

```
http://localhost:8000/simple-route
```

to view the output.

---

## Step 5: Route Returning a View

Create view: `resources/views/index.blade.php`

```html
<h1>This is Simple Route Example </h1>
```

Add route in `routes/web.php`:

```php
// Define a route that directly returns the Blade view 'index'
Route::view('my-route', 'index');
```

**Explanation:**  
`Route::view()` returns a Blade file without needing a controller.  
Access:

```
http://localhost:8000/my-route
```

---

## Step 6: Route Using a Controller

### Create Controller

```bash
php artisan make:controller TestController
```

**Explanation:**  
Generates a controller class inside `app/Http/Controllers`.

### Controller Method

File: `app/Http/Controllers/TestController.php`

```php
<?php

namespace App\Http\Controllers;

class TestController extends Controller
{
    // This method returns the 'index' Blade view
    public function index()
    {
        return view('index'); // Render resources/views/index.blade.php
    }
}
```

### Add Controller Route

File: `routes/web.php`

```php
// Route that calls the index method of TestController
Route::get('my-route', [TestController::class, 'index']);
```

**Explanation:**  
This route calls the `index()` method inside the controller and displays the view.  
Visit:

```
http://localhost:8000/my-route
```

---

## Step 7: Route with Parameter

### Create Controller

```bash
php artisan make:controller UserController
```

### Add Method

File: `app/Http/Controllers/UserController.php`

```php
<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    // Accepts a dynamic URL parameter 'id'
    public function show($id)
    {
        return 'User ID: ' . $id; // Example output: User ID: 21
    }
}
```

### Add Route

File: `routes/web.php`

```php
// Dynamic route passing 'id' parameter to UserController@show
Route::get('users/{id}', [UserController::class, 'show']);
```

**Explanation:**  
A dynamic route where `{id}` is passed to the controller method.  
Example URL:

```
http://localhost:8000/users/21
```

---

## Step 8: Routes with Different HTTP Methods

File: `routes/web.php`

```php
// GET route to fetch users
Route::get('users', [UserController::class, 'index']);

// POST route to create a new user
Route::post('users', [UserController::class, 'post']);

// PUT route to update existing user
Route::put('users/{id}', [UserController::class, 'update']);

// DELETE route to remove a user
Route::delete('users/{id}', [UserController::class, 'delete']);
```

**Explanation:**  
Laravel supports multiple HTTP methods: GET, POST, PUT, DELETE.  
These routes demonstrate how CRUD operations work in REST APIs.

---

## Step 9: List All Routes

```bash
php artisan route:list
```

**Explanation:**  
This command displays a complete list of all registered routes including:

- HTTP methods  
- URIs  
- Route names  
- Controllers/methods  
- Middleware  

It is useful for debugging and verifying route definitions.

---

## Step 10: Run the Server Again

```bash
php artisan serve
```

Open:

```
http://127.0.0.1:8000/my-route
```

<img width="1467" height="459" alt="image" src="https://github.com/user-attachments/assets/ad6f902b-d88b-42fb-aae1-496c129c6295" />
<img width="703" height="270" alt="image" src="https://github.com/user-attachments/assets/4552cd1b-31eb-4804-8ae6-e33ff1df1558" />

