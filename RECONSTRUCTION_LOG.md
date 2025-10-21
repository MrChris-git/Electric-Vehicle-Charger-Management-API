# REST API Reconstruction Log

This file documents the steps taken to migrate the legacy PHP REST API to a Laravel application.

## 1. Database Migration

- **Created a new migration file:** `database/migrations/2025_10_08_100000_create_facilities_table.php`.
- **Defined the schema:** Created the `facilities` table with the following columns:
    - `mapID` (primary key, increments)
    - `districtID` (string)
    - `map_type` (string)
    - `name_e` (string)
    - `address_e` (string)
    - `timestamps`
- **Ran the migration:** Executed `php artisan migrate` to create the table in the database.

## 2. Eloquent Model

- **Created the `Facility` model:** `app/Models/Facility.php`.
- **Configured the model:**
    - Set the table to `facilities`.
    - Set the primary key to `mapID`.
    - Made the `districtID`, `map_type`, `name_e`, and `address_e` fields mass-assignable.

## 3. Controller

- **Created the `FacilityController`:** `app/Http/Controllers/FacilityController.php`.
- **Implemented the business logic:**
    - `getByDistrict($districtID)`: Fetches facilities by `districtID`.
    - `getByMapType($maptype)`: Fetches facilities by `map_type`.
    - `update(Request $request)`: Updates a facility based on the `mapID` in the request body.
    - `destroy($mapID)`: Deletes a facility by its `mapID`.

## 4. Routing

- **Updated `routes/web.php`:** Added the following routes to maintain the original API paths:
    - `GET /facility/district/{districtID}`
    - `GET /facility/maptype/{maptype}`
    - `PUT /facility`
    - `DELETE /facility/{mapID}`
