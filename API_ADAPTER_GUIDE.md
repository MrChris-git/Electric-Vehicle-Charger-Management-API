# API Adapter Guide

This guide explains how to adapt your client application from the old API to the new API.

## Summary of Changes

- The base path for most endpoints has changed from `/facility` to `/locations`.
- The model has changed from `Facility` to `EvChargerLocation`, and the field names have been updated.
- The primary key is now `id` instead of `mapID`.

## Endpoint Migration

### Get All Records

- **Old:** `GET /` (returned `Facility` objects)
- **New:** `GET /` (returns `EvChargerLocation` objects)

**Adaptation:**
Update your code to handle the new field names in the response. For example, `districtID` is now `district_en`, `name_e` is now `location_en`, etc.

### Get by District

- **Old:** `GET /facility/district/{districtID}`
- **New:** `GET /locations/district/{district}`

**Adaptation:**
Update the URL from `/facility/district/...` to `/locations/district/...`. The response objects will have the new field names.

### Get by Map Type

- **Old:** `GET /facility/maptype/{maptype}`
- **New:** This endpoint has been removed.

**Adaptation:**
This endpoint is no longer available. If you need to filter by a specific type of location, you will need to implement a different logic on the client-side or request a new endpoint on the server-side.

### Update a Record

- **Old:** `PUT /facility` with `mapID` in the body.
- **New:** `PUT /locations/{id}` with the `id` in the URL.

**Adaptation:**
- Change the URL from `/facility` to `/locations/{id}`.
- The `id` of the record to update should now be in the URL.
- The request body should contain the new field names (e.g., `district_en`, `location_en`).

**Example:**
To update a record with `id` 1:
- **Old:** `PUT /facility` with body `{"mapID": 1, "name_e": "New Name"}`
- **New:** `PUT /locations/1` with body `{"location_en": "New Name"}`

### Delete a Record

- **Old:** `DELETE /facility/{mapID}`
- **New:** `DELETE /locations/{id}`

**Adaptation:**
- Change the URL from `/facility/{mapID}` to `/locations/{id}`.
- Use the `id` of the record instead of `mapID`.
