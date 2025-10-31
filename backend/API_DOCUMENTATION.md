# Stockly API Documentation

## Overview

The Stockly API provides comprehensive endpoints for managing inventory, sales, supplies, and user operations in a multi-tenant retail management system. This RESTful API follows industry standards and provides secure, scalable access to all business operations.

## Base Information

- **Base URL**: `https://your-domain.com/api/v1`
- **API Version**: v1
- **Authentication**: Bearer Token (Sanctum)
- **Content Type**: `application/json`
- **Response Format**: JSON

## Authentication

All protected endpoints require authentication using Bearer tokens obtained through the login endpoint.

### Login
```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": "uuid",
      "name": "John Doe",
      "email": "user@example.com",
      "role": "manager",
      "company_id": "uuid",
      "branch_id": "uuid"
    },
    "token": "1|abc123..."
  },
  "message": "Login successful"
}
```

### Using the Token
Include the token in the Authorization header for all protected requests:
```http
Authorization: Bearer 1|abc123...
```

## Error Handling

All API responses follow a consistent format:

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "message": "Operation successful"
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

### HTTP Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

## API Endpoints

### Authentication

#### Login
```http
POST /api/v1/auth/login
```

**Request Body:**
```json
{
  "email": "string (required)",
  "password": "string (required)"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "user": {
      "id": "uuid",
      "name": "string",
      "email": "string",
      "role": "string",
      "company_id": "uuid",
      "branch_id": "uuid"
    },
    "token": "string"
  },
  "message": "Login successful"
}
```

#### Logout
```http
POST /api/v1/auth/logout
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Logout successful"
}
```

#### Get Current User
```http
GET /api/v1/auth/me
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "user": {
      "id": "uuid",
      "name": "string",
      "email": "string",
      "role": "string",
      "company_id": "uuid",
      "branch_id": "uuid",
      "company": {
        "id": "uuid",
        "name": "string"
      },
      "branch": {
        "id": "uuid",
        "name": "string",
        "location": "string"
      }
    }
  }
}
```

### Products

#### List Products
```http
GET /api/v1/products
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (optional): Page number for pagination
- `per_page` (optional): Items per page (default: 15)
- `search` (optional): Search term
- `is_active` (optional): Filter by active status

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "sku": "string",
      "barcode": "string",
      "barcode_type": "Code128|EAN13|QR",
      "name": "string",
      "description": "string",
      "unit": "string",
      "is_active": true,
      "tax_category": {
        "id": "uuid",
        "code": "string",
        "rate_percent": 15.0,
        "description": "string"
      },
      "images": [
        {
          "id": "uuid",
          "url": "string",
          "is_main": true
        }
      ],
      "current_price": {
        "selling_price": 100.00,
        "cost_price": 80.00,
        "effective_from": "2024-01-01T00:00:00Z"
      },
      "stock": [
        {
          "branch_id": "uuid",
          "qty_on_hand": 50,
          "qty_reserved": 5,
          "available_qty": 45,
          "average_cost": 80.00
        }
      ],
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Products retrieved successfully"
}
```

#### Get Product
```http
GET /api/v1/products/{id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "sku": "string",
    "barcode": "string",
    "barcode_type": "Code128|EAN13|QR",
    "name": "string",
    "description": "string",
    "unit": "string",
    "is_active": true,
    "tax_category": { ... },
    "images": [ ... ],
    "current_price": { ... },
    "stock": [ ... ],
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Product retrieved successfully"
}
```

#### Create Product
```http
POST /api/v1/products
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "sku": "string (required, unique)",
  "barcode": "string (optional, unique)",
  "barcode_type": "Code128|EAN13|QR (optional)",
  "name": "string (required)",
  "description": "string (optional)",
  "unit": "string (required)",
  "tax_category_id": "uuid (optional)",
  "is_active": true
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "sku": "string",
    "barcode": "string",
    "barcode_type": "Code128|EAN13|QR",
    "name": "string",
    "description": "string",
    "unit": "string",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Product created successfully"
}
```

#### Update Product
```http
PUT /api/v1/products/{id}
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:** Same as create product

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "sku": "string",
    "barcode": "string",
    "barcode_type": "Code128|EAN13|QR",
    "name": "string",
    "description": "string",
    "unit": "string",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Product updated successfully"
}
```

#### Delete Product
```http
DELETE /api/v1/products/{id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Product deleted successfully"
}
```

#### Search Products
```http
GET /api/v1/products/search?q={search_term}
Authorization: Bearer {token}
```

**Query Parameters:**
- `q` (required): Search query

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "sku": "string",
      "name": "string",
      "description": "string",
      "unit": "string",
      "is_active": true
    }
  ],
  "message": "Search results retrieved successfully"
}
```

#### Find Product by Barcode
```http
GET /api/v1/products/barcode/find?barcode={barcode}
Authorization: Bearer {token}
```

**Query Parameters:**
- `barcode` (required): Barcode to search for

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "sku": "string",
    "barcode": "string",
    "name": "string",
    "description": "string",
    "unit": "string",
    "is_active": true
  },
  "message": "Product found"
}
```

### Product Images

#### Upload Product Image
```http
POST /api/v1/products/{product_id}/images
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
- `image` (required): Image file
- `is_main` (optional): Set as main image (boolean)

**Response:** `201 Created`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "url": "string",
    "is_main": true,
    "created_at": "2024-01-01T00:00:00Z"
  },
  "message": "Image uploaded successfully"
}
```

#### Delete Product Image
```http
DELETE /api/v1/products/{product_id}/images/{image_id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Image deleted successfully"
}
```

#### Set Main Image
```http
PUT /api/v1/products/{product_id}/images/{image_id}/main
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Main image updated successfully"
}
```

### Sales

#### List Sales
```http
GET /api/v1/sales
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (optional): Page number for pagination
- `per_page` (optional): Items per page (default: 15)
- `status` (optional): Filter by status (pending, completed, cancelled)
- `start_date` (optional): Filter from date
- `end_date` (optional): Filter to date

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "total_amount": 150.00,
      "discount": 10.00,
      "tax_amount": 15.00,
      "subtotal": 125.00,
      "status": "completed",
      "user": {
        "id": "uuid",
        "name": "string",
        "email": "string",
        "role": "string"
      },
      "branch": {
        "id": "uuid",
        "name": "string",
        "location": "string"
      },
      "items": [
        {
          "id": "uuid",
          "product_id": "uuid",
          "quantity": 2,
          "unit_price": 50.00,
          "total_price": 100.00,
          "product": {
            "id": "uuid",
            "name": "string",
            "sku": "string",
            "unit": "string"
          }
        }
      ],
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Sales retrieved successfully"
}
```

#### Get Sale
```http
GET /api/v1/sales/{id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "total_amount": 150.00,
    "discount": 10.00,
    "tax_amount": 15.00,
    "subtotal": 125.00,
    "status": "completed",
    "user": { ... },
    "branch": { ... },
    "items": [ ... ],
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Sale retrieved successfully"
}
```

#### Create Sale
```http
POST /api/v1/sales
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "items": [
    {
      "product_id": "uuid (required)",
      "quantity": "number (required, min: 0.01)",
      "unit_price": "number (required, min: 0)",
      "total_price": "number (required, min: 0)"
    }
  ],
  "discount": "number (optional, min: 0)",
  "tax_amount": "number (optional, min: 0)",
  "status": "pending|completed|cancelled (optional, default: completed)"
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "total_amount": 150.00,
    "discount": 10.00,
    "tax_amount": 15.00,
    "subtotal": 125.00,
    "status": "completed",
    "items": [ ... ],
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Sale created successfully"
}
```

#### Cancel Sale
```http
POST /api/v1/sales/{id}/cancel
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "status": "cancelled",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Sale cancelled successfully"
}
```

#### Get Sales by Date Range
```http
GET /api/v1/sales/date-range?start_date={date}&end_date={date}
Authorization: Bearer {token}
```

**Query Parameters:**
- `start_date` (required): Start date (YYYY-MM-DD)
- `end_date` (required): End date (YYYY-MM-DD)

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "total_amount": 150.00,
      "status": "completed",
      "created_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Sales retrieved successfully"
}
```

### Supplies

#### List Supplies
```http
GET /api/v1/supplies
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "product_id": "uuid",
      "supplier_id": "uuid",
      "quantity": 100,
      "unit_cost": 25.00,
      "total_cost": 2500.00,
      "received_date": "2024-01-01",
      "status": "received",
      "product": {
        "id": "uuid",
        "name": "string",
        "sku": "string"
      },
      "supplier": {
        "id": "uuid",
        "name": "string",
        "contact_email": "string"
      },
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Supplies retrieved successfully"
}
```

#### Get Supply
```http
GET /api/v1/supplies/{id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "product_id": "uuid",
    "supplier_id": "uuid",
    "quantity": 100,
    "unit_cost": 25.00,
    "total_cost": 2500.00,
    "received_date": "2024-01-01",
    "status": "received",
    "product": { ... },
    "supplier": { ... },
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Supply retrieved successfully"
}
```

#### Create Supply
```http
POST /api/v1/supplies
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "product_id": "uuid (required)",
  "supplier_id": "uuid (required)",
  "quantity": "number (required, min: 0.01)",
  "unit_cost": "number (required, min: 0)",
  "received_date": "date (required)",
  "status": "pending|received|cancelled (optional, default: pending)"
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "product_id": "uuid",
    "supplier_id": "uuid",
    "quantity": 100,
    "unit_cost": 25.00,
    "total_cost": 2500.00,
    "received_date": "2024-01-01",
    "status": "pending",
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Supply created successfully"
}
```

#### Update Supply
```http
PUT /api/v1/supplies/{id}
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:** Same as create supply

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "product_id": "uuid",
    "supplier_id": "uuid",
    "quantity": 100,
    "unit_cost": 25.00,
    "total_cost": 2500.00,
    "received_date": "2024-01-01",
    "status": "received",
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Supply updated successfully"
}
```

#### Delete Supply
```http
DELETE /api/v1/supplies/{id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Supply deleted successfully"
}
```

#### Search Supplies
```http
GET /api/v1/supplies/search?q={search_term}
Authorization: Bearer {token}
```

**Query Parameters:**
- `q` (required): Search query

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "product_id": "uuid",
      "supplier_id": "uuid",
      "quantity": 100,
      "unit_cost": 25.00,
      "total_cost": 2500.00,
      "status": "received"
    }
  ],
  "message": "Search results retrieved successfully"
}
```

### Branches

#### List Branches
```http
GET /api/v1/branches
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "name": "string",
      "location": "string",
      "contact_phone": "string",
      "contact_email": "string",
      "is_active": true,
      "company_id": "uuid",
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Branches retrieved successfully"
}
```

### Notifications

#### List Notifications
```http
GET /api/v1/notifications
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (optional): Page number for pagination
- `per_page` (optional): Items per page (default: 15)
- `unread_only` (optional): Show only unread notifications

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "title": "string",
      "message": "string",
      "type": "info|warning|error|success",
      "is_read": false,
      "data": {},
      "created_at": "2024-01-01T00:00:00Z",
      "read_at": null
    }
  ],
  "message": "Notifications retrieved successfully"
}
```

#### Get Unread Notifications
```http
GET /api/v1/notifications/unread
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "title": "string",
      "message": "string",
      "type": "info|warning|error|success",
      "is_read": false,
      "data": {},
      "created_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Unread notifications retrieved successfully"
}
```

#### Mark Notification as Read
```http
PUT /api/v1/notifications/{id}/read
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "is_read": true,
    "read_at": "2024-01-01T00:00:00Z"
  },
  "message": "Notification marked as read"
}
```

### Profile Management

#### Get Profile
```http
GET /api/v1/profile
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "name": "string",
    "email": "string",
    "role": "string",
    "company_id": "uuid",
    "branch_id": "uuid",
    "avatar_url": "string",
    "preferences": {
      "theme": "light|dark",
      "language": "en|es|fr",
      "notifications": true
    },
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Profile retrieved successfully"
}
```

#### Update Profile
```http
PUT /api/v1/profile
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "string (optional)",
  "email": "string (optional, email format)"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "name": "string",
    "email": "string",
    "role": "string",
    "company_id": "uuid",
    "branch_id": "uuid",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Profile updated successfully"
}
```

#### Change Password
```http
POST /api/v1/profile/change-password
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "current_password": "string (required)",
  "new_password": "string (required, min: 8)",
  "new_password_confirmation": "string (required)"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Password changed successfully"
}
```

#### Upload Avatar
```http
POST /api/v1/profile/avatar
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
- `avatar` (required): Image file

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "avatar_url": "string"
  },
  "message": "Avatar uploaded successfully"
}
```

#### Delete Avatar
```http
DELETE /api/v1/profile/avatar
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Avatar deleted successfully"
}
```

#### Get Preferences
```http
GET /api/v1/profile/preferences
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "theme": "light|dark",
    "language": "en|es|fr",
    "notifications": true,
    "timezone": "UTC"
  },
  "message": "Preferences retrieved successfully"
}
```

#### Update Preferences
```http
PUT /api/v1/profile/preferences
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "theme": "light|dark (optional)",
  "language": "en|es|fr (optional)",
  "notifications": "boolean (optional)",
  "timezone": "string (optional)"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "theme": "light|dark",
    "language": "en|es|fr",
    "notifications": true,
    "timezone": "UTC"
  },
  "message": "Preferences updated successfully"
}
```

### Settings

#### List Settings
```http
GET /api/v1/settings
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "key": "string",
      "value": "string|number|boolean|object",
      "type": "string|number|boolean|json",
      "description": "string",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Settings retrieved successfully"
}
```

#### Get Available Settings
```http
GET /api/v1/settings/available
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "key": "string",
      "type": "string|number|boolean|json",
      "description": "string",
      "default_value": "string|number|boolean|object"
    }
  ],
  "message": "Available settings retrieved successfully"
}
```

#### Get Setting
```http
GET /api/v1/settings/{key}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "key": "string",
    "value": "string|number|boolean|object",
    "type": "string|number|boolean|json",
    "description": "string",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Setting retrieved successfully"
}
```

#### Update Settings
```http
PUT /api/v1/settings
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "key1": "value1",
  "key2": "value2"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "key": "string",
      "value": "string|number|boolean|object",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Settings updated successfully"
}
```

#### Update Setting
```http
PUT /api/v1/settings/{key}
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "value": "string|number|boolean|object"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "key": "string",
    "value": "string|number|boolean|object",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Setting updated successfully"
}
```

#### Reset Setting
```http
DELETE /api/v1/settings/{key}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Setting reset to default"
}
```

#### Reset All Settings
```http
DELETE /api/v1/settings
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "All settings reset to defaults"
}
```

### Stock Management

#### List Stock
```http
GET /api/v1/stock
Authorization: Bearer {token}
```

**Query Parameters:**
- `branch_id` (optional): Filter by branch ID
- `product_id` (optional): Filter by product ID
- `threshold` (optional): Low stock threshold (default: 10). Used when no filters provided.

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "company_id": "uuid",
      "branch_id": "uuid",
      "product_id": "uuid",
      "qty_on_hand": 50.00,
      "qty_reserved": 5.00,
      "available_qty": 45.00,
      "average_cost": 25.50,
      "product": {
        "id": "uuid",
        "sku": "SKU001",
        "name": "Product Name",
        "unit": "piece",
        "is_active": true
      },
      "branch": {
        "id": "uuid",
        "name": "Main Branch",
        "location": "Nairobi"
      },
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Stock retrieved successfully"
}
```

**Note:** If both `branch_id` and `product_id` are provided, returns a single stock item. If neither is provided, returns low stock items.

#### Get Stock Movements
```http
GET /api/v1/stock/movements
Authorization: Bearer {token}
```

**Query Parameters:**
- `product_id` (optional): Filter by product ID
- `branch_id` (optional): Filter by branch ID (defaults to user's branch)

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "product_id": "uuid",
      "supply_id": "uuid",
      "branch_id": "uuid",
      "type": "addition",
      "quantity": 10.00,
      "previous_qty": 40.00,
      "new_qty": 50.00,
      "user_id": "uuid",
      "product": {
        "id": "uuid",
        "sku": "SKU001",
        "name": "Product Name",
        "unit": "piece"
      },
      "branch": {
        "id": "uuid",
        "name": "Main Branch",
        "location": "Nairobi"
      },
      "user": {
        "id": "uuid",
        "name": "John Doe",
        "email": "john@example.com"
      },
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Stock movements retrieved successfully"
}
```

**Stock Movement Types:**
- `addition`: Stock added (e.g., from supply)
- `subtraction`: Stock removed (e.g., from sale)
- `adjustment`: Manual stock adjustment
- `sale`: Stock sold
- `return`: Stock returned
- `transfer`: Stock transferred between branches

#### Get Low Stock Items
```http
GET /api/v1/stock/low-stock
Authorization: Bearer {token}
```

**Query Parameters:**
- `threshold` (optional): Low stock threshold (default: 10)

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "company_id": "uuid",
      "branch_id": "uuid",
      "product_id": "uuid",
      "qty_on_hand": 8.00,
      "qty_reserved": 2.00,
      "available_qty": 6.00,
      "average_cost": 25.50,
      "product": {
        "id": "uuid",
        "sku": "SKU001",
        "name": "Product Name",
        "unit": "piece",
        "is_active": true
      },
      "branch": {
        "id": "uuid",
        "name": "Main Branch",
        "location": "Nairobi"
      },
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  ],
  "message": "Low stock items retrieved successfully"
}
```

#### Adjust Stock
```http
POST /api/v1/stock/adjust
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "branch_id": "uuid (required)",
  "product_id": "uuid (required)",
  "quantity": "number (required)",
  "type": "addition|subtraction|adjustment (required)",
  "reason": "string (optional, max: 500)"
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "product_id": "uuid",
    "branch_id": "uuid",
    "type": "adjustment",
    "quantity": 5.00,
    "previous_qty": 45.00,
    "new_qty": 50.00,
    "user_id": "uuid",
    "product": {
      "id": "uuid",
      "sku": "SKU001",
      "name": "Product Name",
      "unit": "piece"
    },
    "branch": {
      "id": "uuid",
      "name": "Main Branch",
      "location": "Nairobi"
    },
    "user": {
      "id": "uuid",
      "name": "John Doe",
      "email": "john@example.com"
    },
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Stock adjusted successfully"
}
```

**Note:** 
- For `addition`, quantity should be positive
- For `subtraction`, quantity should be negative
- For `adjustment`, quantity can be positive or negative (sets to new quantity)
- Users can only adjust stock for their assigned branch unless they have `view_company_data` permission

### Dashboard

#### Get Dashboard Summary
```http
GET /api/v1/dashboard/summary
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "today_sales": {
      "count": 15,
      "revenue": 12500.00
    },
    "low_stock_count": 8,
    "recent_activity_count": 23,
    "total_products": 156,
    "branch_id": "uuid",
    "branch_name": "Main Branch"
  },
  "message": "Dashboard summary retrieved successfully"
}
```

**Note:** 
- Data is scoped to user's company and branch based on permissions
- `today_sales` shows sales count and revenue for today
- `low_stock_count` shows items with quantity <= 10
- `recent_activity_count` shows sales in the last 7 days
- `total_products` shows active products count

## Rate Limiting

The API implements rate limiting to ensure fair usage:

- **Authentication endpoints**: 5 requests per minute per IP
- **General API endpoints**: 60 requests per minute per user
- **File upload endpoints**: 10 requests per minute per user

Rate limit headers are included in responses:
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```

## Pagination

List endpoints support pagination with the following parameters:

- `page`: Page number (default: 1)
- `per_page`: Items per page (default: 15, max: 100)

**Pagination Response:**
```json
{
  "success": true,
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 10,
    "per_page": 15,
    "total": 150,
    "from": 1,
    "to": 15
  },
  "links": {
    "first": "https://api.example.com/v1/products?page=1",
    "last": "https://api.example.com/v1/products?page=10",
    "prev": null,
    "next": "https://api.example.com/v1/products?page=2"
  },
  "message": "Data retrieved successfully"
}
```

## Multi-tenancy

The API implements multi-tenancy with automatic data isolation:

- All data is automatically filtered by `company_id`
- Users can only access data from their assigned company
- Branch-level isolation is applied where applicable
- Super admins can access all data across companies

## Permissions

The API uses role-based access control with the following permission levels:

### Product Permissions
- `view_products`: View product information
- `create_product`: Create new products
- `edit_product`: Update existing products
- `delete_product`: Delete products

### Sales Permissions
- `view_sales`: View sales transactions
- `create_sale`: Create new sales
- `edit_sale`: Cancel or modify sales

### Supply Permissions
- `view_supplies`: View supply information
- `create_supply`: Create new supplies
- `edit_supply`: Update existing supplies
- `delete_supply`: Delete supplies

### Stock Permissions
- `view_products`: View stock information (inherited from product permissions)
- `edit_product`: Adjust stock (inherited from product permissions)

### Admin Permissions
- `view_all_data`: Access data across all companies
- `manage_users`: Manage user accounts
- `manage_settings`: Manage system settings

## Webhooks

The API supports webhooks for real-time notifications:

### Available Events
- `product.created`
- `product.updated`
- `product.deleted`
- `sale.created`
- `sale.cancelled`
- `supply.received`
- `stock.low`

### Webhook Payload
```json
{
  "event": "product.created",
  "data": {
    "id": "uuid",
    "name": "string",
    "sku": "string"
  },
  "timestamp": "2024-01-01T00:00:00Z"
}
```

## SDKs and Libraries

Official SDKs are available for:

- **JavaScript/Node.js**: `npm install @stockly/api-client`
- **PHP**: `composer require stockly/api-client`
- **Python**: `pip install stockly-api-client`
- **Flutter/Dart**: `dart pub add stockly_api_client`

## Support

For API support and questions:

- **Documentation**: https://docs.stockly.com
- **Support Email**: api-support@stockly.com
- **Status Page**: https://status.stockly.com
- **GitHub Issues**: https://github.com/stockly/api-issues

## Changelog

### Version 1.0.0 (2024-01-01)
- Initial API release
- Authentication with Sanctum
- Product management
- Sales processing
- Supply management
- Profile management
- Settings management
- Notification system
- Stock management endpoints
- Dashboard summary endpoint
