# API Documentation

This document provides the documentation for the available API endpoints.

## Get All Locations

- **Method:** `GET`
- **URL:** `/` or `/evchargers`
- **Description:** Retrieves a list of all EV charger locations.
- **Example:**
  ```bash
  curl http://your-domain/evchargers
  ```

## Get Location by ID

- **Method:** `GET`
- **URL:** `/evchargers/{id}`
- **Description:** Retrieves a single EV charger location by its ID.
- **Example:**
  ```bash
  curl http://your-domain/evchargers/1
  ```

## Search by Address

- **Method:** `GET`
- **URL:** `/evchargers/search/address/{address}`
- **Description:** Searches for locations by address (English, Traditional Chinese, or Simplified Chinese).
- **Example:**
  ```bash
  curl http://your-domain/evchargers/search/address/Peak%20Rd
  ```

## Search by District

- **Method:** `GET`
- **URL:** `/evchargers/search/district/{district}`
- **Description:** Searches for locations by district (English, Traditional Chinese, or Simplified Chinese).
- **Example:**
  ```bash
  curl http://your-domain/evchargers/search/district/Central
  ```

## Search by Location Name

- **Method:** `GET`
- **URL:** `/evchargers/search/location/{location}`
- **Description:** Searches for locations by name (English, Traditional Chinese, or Simplified Chinese).
- **Example:**
  ```bash
  curl http://your-domain/evchargers/search/location/Galleria
  ```

## Search by Full Address

- **Method:** `GET`
- **URL:** `/evchargers/search/full-address/{fullAddress}`
- **Description:** Searches for locations by a full address string, which can include district, location, and address.
- **Example:**
  ```bash
  curl http://your-domain/evchargers/search/full-address/Peak%20Galleria
  ```

## Search by Radius

- **Method:** `GET`
- **URL:** `/evchargers/search/radius/{latitude}/{longitude}/{radius}`
- **Description:** Searches for locations within a given radius (in kilometers) of a latitude/longitude point.
- **Example:**
  ```bash
  curl http://your-domain/evchargers/search/radius/22.270535/114.149439/5
  ```

## Get Distinct Districts

- **Method:** `GET`
- **URL:** `/evchargers/districts`
- **Description:** Retrieves a list of all unique districts in English, Traditional Chinese, and Simplified Chinese.

## Get Distinct Locations

- **Method:** `GET`
- **URL:** `/evchargers/locations`
- **Description:** Retrieves a list of all unique location names in English, Traditional Chinese, and Simplified Chinese.

## Create a New Location

- **Method:** `POST`
- **URL:** `/evchargers`
- **Description:** Creates a new EV charger location.
- **Body (JSON):** An object containing the location details. `latitude`, `longitude`, and `address_en` are required.

## Update a Location

- **Method:** `PUT`
- **URL:** `/evchargers/{id}`
- **Description:** Updates an existing location.
- **Body (JSON):** An object containing the fields to update.

## Delete a Location

- **Method:** `DELETE`
- **URL:** `/evchargers/{id}`
- **Description:** Deletes a location.