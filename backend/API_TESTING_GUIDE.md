# Stockly API Testing Guide

This guide provides comprehensive examples for testing all Stockly API endpoints using curl commands and other testing tools.

## Prerequisites

- API base URL: `http://localhost:8000/api/v1` (or your deployed URL)
- Valid user credentials
- curl installed on your system
- Optional: Postman, Insomnia, or similar API testing tool

## Authentication Flow

### 1. Login and Get Token

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "manager@demostore.com",
    "password": "Manager123!"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": "123e4567-e89b-12d3-a456-426614174000",
      "name": "Store Manager",
      "email": "manager@demostore.com",
      "role": "manager",
      "company_id": "123e4567-e89b-12d3-a456-426614174001",
      "branch_id": "123e4567-e89b-12d3-a456-426614174002"
    },
    "token": "1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz567890"
  },
  "message": "Login successful"
}
```

**Save the token for subsequent requests:**
```bash
export TOKEN="1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz567890"
```

### 2. Get Current User Info

```bash
curl -X GET http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 3. Logout

```bash
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Product Management

### 1. List All Products

```bash
curl -X GET "http://localhost:8000/api/v1/products?page=1&per_page=10" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Search Products

```bash
curl -X GET "http://localhost:8000/api/v1/products/search?q=widget" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 3. Find Product by Barcode

```bash
curl -X GET "http://localhost:8000/api/v1/products/barcode/find?barcode=1234567890123" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 4. Create New Product

```bash
curl -X POST http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "sku": "PROD-001",
    "barcode": "1234567890123",
    "barcode_type": "EAN13",
    "name": "Premium Widget",
    "description": "High-quality widget for professional use",
    "unit": "piece",
    "tax_category_id": "123e4567-e89b-12d3-a456-426614174004",
    "is_active": true
  }'
```

### 5. Get Specific Product

```bash
curl -X GET http://localhost:8000/api/v1/products/123e4567-e89b-12d3-a456-426614174003 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 6. Update Product

```bash
curl -X PUT http://localhost:8000/api/v1/products/123e4567-e89b-12d3-a456-426614174003 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Premium Widget Pro",
    "description": "Enhanced high-quality widget for professional use",
    "is_active": true
  }'
```

### 7. Delete Product

```bash
curl -X DELETE http://localhost:8000/api/v1/products/123e4567-e89b-12d3-a456-426614174003 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Product Image Management

### 1. Upload Product Image

```bash
curl -X POST http://localhost:8000/api/v1/products/123e4567-e89b-12d3-a456-426614174003/images \
  -H "Authorization: Bearer $TOKEN" \
  -F "image=@/path/to/product-image.jpg" \
  -F "is_main=true"
```

### 2. Set Main Image

```bash
curl -X PUT http://localhost:8000/api/v1/products/123e4567-e89b-12d3-a456-426614174003/images/123e4567-e89b-12d3-a456-426614174005/main \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 3. Delete Product Image

```bash
curl -X DELETE http://localhost:8000/api/v1/products/123e4567-e89b-12d3-a456-426614174003/images/123e4567-e89b-12d3-a456-426614174005 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Sales Management

### 1. List All Sales

```bash
curl -X GET "http://localhost:8000/api/v1/sales?page=1&per_page=10&status=completed" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Create New Sale

```bash
curl -X POST http://localhost:8000/api/v1/sales \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "items": [
      {
        "product_id": "123e4567-e89b-12d3-a456-426614174003",
        "quantity": 2,
        "unit_price": 50.00,
        "total_price": 100.00
      },
      {
        "product_id": "123e4567-e89b-12d3-a456-426614174011",
        "quantity": 1,
        "unit_price": 25.00,
        "total_price": 25.00
      }
    ],
    "discount": 10.00,
    "tax_amount": 15.00,
    "status": "completed"
  }'
```

### 3. Get Specific Sale

```bash
curl -X GET http://localhost:8000/api/v1/sales/123e4567-e89b-12d3-a456-426614174006 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 4. Cancel Sale

```bash
curl -X POST http://localhost:8000/api/v1/sales/123e4567-e89b-12d3-a456-426614174006/cancel \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 5. Get Sales by Date Range

```bash
curl -X GET "http://localhost:8000/api/v1/sales/date-range?start_date=2024-01-01&end_date=2024-01-31" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Supply Management

### 1. List All Supplies

```bash
curl -X GET "http://localhost:8000/api/v1/supplies?page=1&per_page=10" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Create New Supply

```bash
curl -X POST http://localhost:8000/api/v1/supplies \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": "123e4567-e89b-12d3-a456-426614174003",
    "supplier_id": "123e4567-e89b-12d3-a456-426614174009",
    "quantity": 100,
    "unit_cost": 25.00,
    "received_date": "2024-01-15",
    "status": "received"
  }'
```

### 3. Get Specific Supply

```bash
curl -X GET http://localhost:8000/api/v1/supplies/123e4567-e89b-12d3-a456-426614174008 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 4. Update Supply

```bash
curl -X PUT http://localhost:8000/api/v1/supplies/123e4567-e89b-12d3-a456-426614174008 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "quantity": 150,
    "unit_cost": 22.50,
    "status": "received"
  }'
```

### 5. Delete Supply

```bash
curl -X DELETE http://localhost:8000/api/v1/supplies/123e4567-e89b-12d3-a456-426614174008 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 6. Search Supplies

```bash
curl -X GET "http://localhost:8000/api/v1/supplies/search?q=widget" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Branch Management

### 1. List All Branches

```bash
curl -X GET http://localhost:8000/api/v1/branches \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Notification Management

### 1. List All Notifications

```bash
curl -X GET "http://localhost:8000/api/v1/notifications?page=1&per_page=10" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Get Unread Notifications

```bash
curl -X GET http://localhost:8000/api/v1/notifications/unread \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 3. Mark Notification as Read

```bash
curl -X PUT http://localhost:8000/api/v1/notifications/123e4567-e89b-12d3-a456-426614174010/read \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Profile Management

### 1. Get Profile

```bash
curl -X GET http://localhost:8000/api/v1/profile \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Update Profile

```bash
curl -X PUT http://localhost:8000/api/v1/profile \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Smith",
    "email": "john.smith@example.com"
  }'
```

### 3. Change Password

```bash
curl -X POST http://localhost:8000/api/v1/profile/change-password \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "current_password": "Manager123!",
    "new_password": "NewPassword123!",
    "new_password_confirmation": "NewPassword123!"
  }'
```

### 4. Upload Avatar

```bash
curl -X POST http://localhost:8000/api/v1/profile/avatar \
  -H "Authorization: Bearer $TOKEN" \
  -F "avatar=@/path/to/avatar.jpg"
```

### 5. Delete Avatar

```bash
curl -X DELETE http://localhost:8000/api/v1/profile/avatar \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 6. Get Preferences

```bash
curl -X GET http://localhost:8000/api/v1/profile/preferences \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 7. Update Preferences

```bash
curl -X PUT http://localhost:8000/api/v1/profile/preferences \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "theme": "dark",
    "language": "en",
    "notifications": true,
    "timezone": "UTC"
  }'
```

## Settings Management

### 1. List All Settings

```bash
curl -X GET http://localhost:8000/api/v1/settings \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Get Available Settings

```bash
curl -X GET http://localhost:8000/api/v1/settings/available \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 3. Get Specific Setting

```bash
curl -X GET http://localhost:8000/api/v1/settings/theme \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 4. Update Multiple Settings

```bash
curl -X PUT http://localhost:8000/api/v1/settings \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "theme": "dark",
    "language": "en",
    "notifications": true
  }'
```

### 5. Update Single Setting

```bash
curl -X PUT http://localhost:8000/api/v1/settings/theme \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "value": "dark"
  }'
```

### 6. Reset Single Setting

```bash
curl -X DELETE http://localhost:8000/api/v1/settings/theme \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### 7. Reset All Settings

```bash
curl -X DELETE http://localhost:8000/api/v1/settings \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

## Error Testing

### 1. Test Invalid Login

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "invalid@example.com",
    "password": "wrongpassword"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "message": "The provided credentials are incorrect."
}
```

### 2. Test Unauthorized Access

```bash
curl -X GET http://localhost:8000/api/v1/products \
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

### 3. Test Invalid Product Creation

```bash
curl -X POST http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Product"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "sku": ["The sku field is required."],
    "unit": ["The unit field is required."]
  }
}
```

### 4. Test Non-existent Resource

```bash
curl -X GET http://localhost:8000/api/v1/products/00000000-0000-0000-0000-000000000000 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Product not found"
}
```

## Batch Testing Script

Create a shell script for comprehensive API testing:

```bash
#!/bin/bash

# API Testing Script for Stockly
BASE_URL="http://localhost:8000/api/v1"
EMAIL="manager@demostore.com"
PASSWORD="Manager123!"

echo "Starting Stockly API Tests..."

# Login and get token
echo "1. Testing login..."
LOGIN_RESPONSE=$(curl -s -X POST $BASE_URL/auth/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"$EMAIL\",\"password\":\"$PASSWORD\"}")

TOKEN=$(echo $LOGIN_RESPONSE | jq -r '.data.token')
echo "Token: $TOKEN"

if [ "$TOKEN" = "null" ]; then
  echo "Login failed!"
  exit 1
fi

# Test authenticated endpoints
echo "2. Testing authenticated endpoints..."

# Get current user
echo "Testing /auth/me..."
curl -s -X GET $BASE_URL/auth/me \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# List products
echo "Testing /products..."
curl -s -X GET $BASE_URL/products \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# Create product
echo "Testing product creation..."
PRODUCT_RESPONSE=$(curl -s -X POST $BASE_URL/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "sku": "TEST-001",
    "name": "Test Product",
    "unit": "piece",
    "is_active": true
  }')

PRODUCT_ID=$(echo $PRODUCT_RESPONSE | jq -r '.data.id')
echo "Created product ID: $PRODUCT_ID"

# Get created product
echo "Testing product retrieval..."
curl -s -X GET $BASE_URL/products/$PRODUCT_ID \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# List sales
echo "Testing /sales..."
curl -s -X GET $BASE_URL/sales \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# List supplies
echo "Testing /supplies..."
curl -s -X GET $BASE_URL/supplies \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# List branches
echo "Testing /branches..."
curl -s -X GET $BASE_URL/branches \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# List notifications
echo "Testing /notifications..."
curl -s -X GET $BASE_URL/notifications \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# Get profile
echo "Testing /profile..."
curl -s -X GET $BASE_URL/profile \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# Get settings
echo "Testing /settings..."
curl -s -X GET $BASE_URL/settings \
  -H "Authorization: Bearer $TOKEN" | jq '.'

# Logout
echo "Testing logout..."
curl -s -X POST $BASE_URL/auth/logout \
  -H "Authorization: Bearer $TOKEN" | jq '.'

echo "API testing completed!"
```

## Postman Collection

For easier testing, you can import the following Postman collection:

```json
{
  "info": {
    "name": "Stockly API",
    "description": "Complete API collection for Stockly",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "variable": [
    {
      "key": "baseUrl",
      "value": "http://localhost:8000/api/v1",
      "type": "string"
    },
    {
      "key": "token",
      "value": "",
      "type": "string"
    }
  ],
  "auth": {
    "type": "bearer",
    "bearer": [
      {
        "key": "token",
        "value": "{{token}}",
        "type": "string"
      }
    ]
  },
  "item": [
    {
      "name": "Authentication",
      "item": [
        {
          "name": "Login",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"email\": \"manager@demostore.com\",\n  \"password\": \"Manager123!\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/auth/login",
              "host": ["{{baseUrl}}"],
              "path": ["auth", "login"]
            }
          },
          "event": [
            {
              "listen": "test",
              "script": {
                "exec": [
                  "if (pm.response.code === 200) {",
                  "    const response = pm.response.json();",
                  "    if (response.success && response.data.token) {",
                  "        pm.collectionVariables.set('token', response.data.token);",
                  "    }",
                  "}"
                ]
              }
            }
          ]
        },
        {
          "name": "Get Current User",
          "request": {
            "method": "GET",
            "url": {
              "raw": "{{baseUrl}}/auth/me",
              "host": ["{{baseUrl}}"],
              "path": ["auth", "me"]
            }
          }
        },
        {
          "name": "Logout",
          "request": {
            "method": "POST",
            "url": {
              "raw": "{{baseUrl}}/auth/logout",
              "host": ["{{baseUrl}}"],
              "path": ["auth", "logout"]
            }
          }
        }
      ]
    },
    {
      "name": "Products",
      "item": [
        {
          "name": "List Products",
          "request": {
            "method": "GET",
            "url": {
              "raw": "{{baseUrl}}/products?page=1&per_page=10",
              "host": ["{{baseUrl}}"],
              "path": ["products"],
              "query": [
                {
                  "key": "page",
                  "value": "1"
                },
                {
                  "key": "per_page",
                  "value": "10"
                }
              ]
            }
          }
        },
        {
          "name": "Create Product",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"sku\": \"PROD-001\",\n  \"name\": \"Premium Widget\",\n  \"description\": \"High-quality widget\",\n  \"unit\": \"piece\",\n  \"is_active\": true\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/products",
              "host": ["{{baseUrl}}"],
              "path": ["products"]
            }
          }
        },
        {
          "name": "Search Products",
          "request": {
            "method": "GET",
            "url": {
              "raw": "{{baseUrl}}/products/search?q=widget",
              "host": ["{{baseUrl}}"],
              "path": ["products", "search"],
              "query": [
                {
                  "key": "q",
                  "value": "widget"
                }
              ]
            }
          }
        }
      ]
    }
  ]
}
```

## Performance Testing

### Load Testing with Apache Bench

```bash
# Test login endpoint with 100 requests, 10 concurrent
ab -n 100 -c 10 -p login.json -T application/json http://localhost:8000/api/v1/auth/login

# Test products endpoint with authentication
ab -n 100 -c 10 -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/v1/products
```

### Load Testing with wrk

```bash
# Install wrk first
# Test login endpoint
wrk -t12 -c400 -d30s -s login.lua http://localhost:8000/api/v1/auth/login

# Test products endpoint
wrk -t12 -c400 -d30s -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/v1/products
```

## Monitoring and Debugging

### Enable Verbose Output

```bash
curl -v -X GET http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
```

### Check Response Headers

```bash
curl -I -X GET http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer $TOKEN"
```

### Test Rate Limiting

```bash
# Make multiple rapid requests to test rate limiting
for i in {1..10}; do
  curl -X GET http://localhost:8000/api/v1/products \
    -H "Authorization: Bearer $TOKEN" \
    -H "Content-Type: application/json" &
done
wait
```

## Common Issues and Solutions

### 1. Token Expired
**Error:** `401 Unauthorized`
**Solution:** Re-login to get a new token

### 2. Permission Denied
**Error:** `403 Forbidden`
**Solution:** Check user permissions and role assignments

### 3. Validation Errors
**Error:** `422 Validation Error`
**Solution:** Check request body format and required fields

### 4. Resource Not Found
**Error:** `404 Not Found`
**Solution:** Verify the resource ID exists and user has access

### 5. Rate Limit Exceeded
**Error:** `429 Too Many Requests`
**Solution:** Implement exponential backoff or reduce request frequency

## Best Practices

1. **Always handle errors gracefully** in your client applications
2. **Implement retry logic** for transient failures
3. **Cache tokens** and refresh before expiration
4. **Use pagination** for large datasets
5. **Validate input** before sending requests
6. **Monitor API usage** and respect rate limits
7. **Use HTTPS** in production environments
8. **Log API calls** for debugging and monitoring
9. **Test error scenarios** as well as success cases
10. **Keep API documentation updated** with any changes
