# REST API Reconstruction Plan: Migrating to Slim Framework

This document outlines the plan to refactor the existing vanilla PHP REST API into a more structured and maintainable application using the Slim Framework.

## 1. Project Setup with Composer

We will use Composer, the dependency manager for PHP, to set up the new project structure and manage dependencies.

```bash
# 1. Create a new project directory
mkdir slim-api
cd slim-api

# 2. Initialize a Composer project
composer init

# 3. Add Slim Framework as a dependency
composer require slim/slim:"4.*"
composer require slim/psr7
```

## 2. New Directory Structure

The new project will have a more organized structure:

```
/slim-api
|-- /public
|   |-- index.php       # Single entry point for all requests
|-- /src
|   |-- /Controllers
|   |   |-- FacilityController.php
|   |-- /Services
|   |   |-- Database.php
|-- /vendor             # Composer dependencies
|-- .env                # Environment variables
|-- composer.json
```

## 3. Configuration

We will continue using a `.env` file for configuration, but we will load it using a more robust library like `vlucas/phpdotenv`.

- The database credentials from `db.php` will be moved into the `.env` file.
- We will create a `src/Services/Database.php` class to manage the database connection and provide it to controllers where needed (Dependency Injection).

## 4. Routing

The routing logic from `index.php` will be replaced by Slim's powerful routing component. Routes will be defined clearly in `public/index.php`.

**Example:**

```php
// public/index.php

use Slim\Factory\AppFactory;
use App\Controllers\FacilityController;

// ... app setup ...

$app->get('/facilities/district/{id}', [FacilityController::class, 'getByDistrict']);
$app->put('/facilities/{id}', [FacilityController::class, 'update']);
$app->delete('/facilities/{id}', [FacilityController::class, 'delete']);

$app->run();
```

## 5. Controllers

The logic currently in `FacilityService.php` will be moved into a dedicated controller class, `src/Controllers/FacilityController.php`. Each method in the service (GET, PUT, DELETE) will become a method in the controller, responsible for handling specific requests.

**Example:**

```php
// src/Controllers/FacilityController.php

class FacilityController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getByDistrict(Request $request, Response $response, array $args) {
        $districtID = $args['id'];
        // ... database logic ...
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    // ... other methods for update, delete etc.
}
```

## 6. Database Interaction

Instead of using `require_once 'db.php'` and a global `$conn` variable, we will use a dependency container to inject the database connection (`PDO` instance) into the controllers. This makes the application more modular and easier to test.

## 7. Execution Steps

1.  **Set up the new project** using Composer.
2.  **Create the new directory structure.**
3.  **Migrate configuration** to `.env` and create the `Database` service.
4.  **Refactor `index.php`** to set up the Slim app and define routes.
5.  **Refactor `FacilityService.php`** into the new `FacilityController.php`, adapting the logic to use Slim's Request and Response objects.
6.  **Test** the new API endpoints.

This reconstruction will result in a modern, scalable, and professional API that is easier to extend and maintain.
