# Stockly API Error Handling Guide

This guide provides comprehensive information about error handling in the Stockly API, including error codes, response formats, and best practices for handling errors in client applications.

## Error Response Format

All API errors follow a consistent JSON response format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

## HTTP Status Codes

The API uses standard HTTP status codes to indicate the type of error:

| Status Code | Description | When It Occurs |
|-------------|-------------|----------------|
| `200` | OK | Successful request |
| `201` | Created | Resource created successfully |
| `400` | Bad Request | Invalid request format or parameters |
| `401` | Unauthorized | Authentication required or invalid |
| `403` | Forbidden | Insufficient permissions |
| `404` | Not Found | Resource doesn't exist |
| `422` | Unprocessable Entity | Validation errors |
| `429` | Too Many Requests | Rate limit exceeded |
| `500` | Internal Server Error | Server-side error |

## Authentication Errors

### 401 Unauthorized

**When it occurs:**
- Missing or invalid authentication token
- Expired token
- Invalid credentials during login

**Example Response:**
```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

**Client Handling:**
```javascript
if (response.status === 401) {
  // Redirect to login or refresh token
  redirectToLogin();
}
```

### 403 Forbidden

**When it occurs:**
- User doesn't have permission for the requested action
- Account is deactivated
- Feature is disabled for the user's role

**Example Response:**
```json
{
  "success": false,
  "message": "Account is deactivated"
}
```

**Client Handling:**
```javascript
if (response.status === 403) {
  // Show permission denied message
  showError("You don't have permission to perform this action");
}
```

## Validation Errors

### 422 Unprocessable Entity

**When it occurs:**
- Required fields are missing
- Field values don't meet validation rules
- Data format is incorrect

**Example Response:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": [
      "The email field is required.",
      "The email must be a valid email address."
    ],
    "password": [
      "The password must be at least 8 characters."
    ],
    "sku": [
      "The sku field is required.",
      "The sku has already been taken."
    ]
  }
}
```

**Client Handling:**
```javascript
if (response.status === 422) {
  const errors = response.data.errors;
  
  // Display field-specific errors
  Object.keys(errors).forEach(field => {
    const fieldElement = document.querySelector(`[name="${field}"]`);
    if (fieldElement) {
      fieldElement.classList.add('error');
      showFieldError(fieldElement, errors[field][0]);
    }
  });
}
```

## Resource Errors

### 404 Not Found

**When it occurs:**
- Requested resource doesn't exist
- Resource was deleted
- User doesn't have access to the resource

**Example Response:**
```json
{
  "success": false,
  "message": "Product not found"
}
```

**Client Handling:**
```javascript
if (response.status === 404) {
  // Show not found message or redirect
  showError("The requested resource was not found");
  // Or redirect to a 404 page
  navigateTo404();
}
```

## Rate Limiting Errors

### 429 Too Many Requests

**When it occurs:**
- API rate limit exceeded
- Too many requests in a short time period

**Response Headers:**
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 0
X-RateLimit-Reset: 1640995200
```

**Example Response:**
```json
{
  "success": false,
  "message": "Too many requests. Please try again later."
}
```

**Client Handling:**
```javascript
if (response.status === 429) {
  const resetTime = response.headers['X-RateLimit-Reset'];
  const waitTime = resetTime - Date.now() / 1000;
  
  // Show rate limit message with retry time
  showError(`Rate limit exceeded. Try again in ${waitTime} seconds`);
  
  // Implement exponential backoff
  setTimeout(() => {
    retryRequest();
  }, waitTime * 1000);
}
```

## Server Errors

### 500 Internal Server Error

**When it occurs:**
- Unexpected server-side error
- Database connection issues
- Third-party service failures

**Example Response:**
```json
{
  "success": false,
  "message": "An unexpected error occurred. Please try again later."
}
```

**Client Handling:**
```javascript
if (response.status >= 500) {
  // Show generic error message
  showError("Server error. Please try again later.");
  
  // Log error for debugging
  console.error('Server error:', response.data);
}
```

## Field-Specific Validation Rules

### Product Fields

| Field | Rules | Error Messages |
|-------|-------|----------------|
| `sku` | Required, unique, max 100 chars | "SKU is required", "SKU already exists" |
| `name` | Required, max 255 chars | "Product name is required" |
| `barcode` | Optional, unique, max 100 chars | "Barcode already exists" |
| `barcode_type` | Must be Code128, EAN13, or QR | "Invalid barcode type" |
| `unit` | Required, max 50 chars | "Unit is required" |
| `tax_category_id` | Must be valid UUID | "Invalid tax category" |

### Sale Fields

| Field | Rules | Error Messages |
|-------|-------|----------------|
| `items` | Required array, min 1 item | "Sale items are required", "At least one item is required" |
| `items.*.product_id` | Required UUID, must exist | "Product ID is required", "Product not found" |
| `items.*.quantity` | Required, min 0.01 | "Quantity is required", "Quantity must be greater than 0" |
| `items.*.unit_price` | Required, min 0 | "Unit price is required", "Unit price must be greater than or equal to 0" |
| `items.*.total_price` | Required, min 0 | "Total price is required", "Total price must be greater than or equal to 0" |
| `status` | Must be pending, completed, or cancelled | "Invalid status" |

### Supply Fields

| Field | Rules | Error Messages |
|-------|-------|----------------|
| `product_id` | Required UUID, must exist | "Product ID is required", "Product not found" |
| `supplier_id` | Required UUID, must exist | "Supplier ID is required", "Supplier not found" |
| `quantity` | Required, min 0.01 | "Quantity is required", "Quantity must be greater than 0" |
| `unit_cost` | Required, min 0 | "Unit cost is required", "Unit cost must be greater than or equal to 0" |
| `received_date` | Required date | "Received date is required" |

### User Profile Fields

| Field | Rules | Error Messages |
|-------|-------|----------------|
| `name` | Optional, max 255 chars | "Name is too long" |
| `email` | Optional, valid email format | "Invalid email format" |
| `current_password` | Required for password change | "Current password is required" |
| `new_password` | Required, min 8 chars | "New password is required", "Password must be at least 8 characters" |
| `new_password_confirmation` | Must match new_password | "Password confirmation does not match" |

## Error Handling Best Practices

### 1. Implement Retry Logic

```javascript
async function apiCall(url, options, maxRetries = 3) {
  for (let i = 0; i < maxRetries; i++) {
    try {
      const response = await fetch(url, options);
      
      if (response.ok) {
        return response;
      }
      
      // Don't retry client errors (4xx)
      if (response.status >= 400 && response.status < 500) {
        throw new Error(`Client error: ${response.status}`);
      }
      
      // Retry server errors (5xx)
      if (response.status >= 500 && i < maxRetries - 1) {
        await new Promise(resolve => setTimeout(resolve, Math.pow(2, i) * 1000));
        continue;
      }
      
      throw new Error(`Server error: ${response.status}`);
    } catch (error) {
      if (i === maxRetries - 1) {
        throw error;
      }
      await new Promise(resolve => setTimeout(resolve, Math.pow(2, i) * 1000));
    }
  }
}
```

### 2. Handle Network Errors

```javascript
async function handleApiRequest(url, options) {
  try {
    const response = await fetch(url, options);
    return await response.json();
  } catch (error) {
    if (error.name === 'TypeError' && error.message.includes('fetch')) {
      // Network error
      return {
        success: false,
        message: 'Network error. Please check your connection.'
      };
    }
    throw error;
  }
}
```

### 3. Implement Global Error Handler

```javascript
class ApiErrorHandler {
  static handle(error, response) {
    if (!response) {
      // Network error
      this.showError('Network error. Please check your connection.');
      return;
    }
    
    switch (response.status) {
      case 401:
        this.handleUnauthorized();
        break;
      case 403:
        this.handleForbidden(response.data.message);
        break;
      case 404:
        this.handleNotFound(response.data.message);
        break;
      case 422:
        this.handleValidationError(response.data.errors);
        break;
      case 429:
        this.handleRateLimit(response.headers);
        break;
      case 500:
        this.handleServerError(response.data.message);
        break;
      default:
        this.showError(response.data.message || 'An unexpected error occurred.');
    }
  }
  
  static handleUnauthorized() {
    // Clear stored token
    localStorage.removeItem('token');
    // Redirect to login
    window.location.href = '/login';
  }
  
  static handleForbidden(message) {
    this.showError(message || 'You don\'t have permission to perform this action.');
  }
  
  static handleNotFound(message) {
    this.showError(message || 'The requested resource was not found.');
  }
  
  static handleValidationError(errors) {
    // Handle field-specific validation errors
    Object.keys(errors).forEach(field => {
      const fieldElement = document.querySelector(`[name="${field}"]`);
      if (fieldElement) {
        this.showFieldError(fieldElement, errors[field][0]);
      }
    });
  }
  
  static handleRateLimit(headers) {
    const resetTime = headers['X-RateLimit-Reset'];
    const waitTime = resetTime - Date.now() / 1000;
    this.showError(`Rate limit exceeded. Try again in ${waitTime} seconds.`);
  }
  
  static handleServerError(message) {
    this.showError(message || 'Server error. Please try again later.');
  }
  
  static showError(message) {
    // Show error message to user
    console.error('API Error:', message);
    // Update UI to show error
  }
  
  static showFieldError(fieldElement, message) {
    fieldElement.classList.add('error');
    // Show field-specific error message
  }
}
```

### 4. Implement Loading States

```javascript
class ApiClient {
  constructor() {
    this.loading = false;
  }
  
  async request(url, options = {}) {
    this.setLoading(true);
    
    try {
      const response = await fetch(url, {
        ...options,
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${this.getToken()}`,
          ...options.headers
        }
      });
      
      const data = await response.json();
      
      if (!response.ok) {
        ApiErrorHandler.handle(null, { status: response.status, data });
        return null;
      }
      
      return data;
    } catch (error) {
      ApiErrorHandler.handle(error);
      return null;
    } finally {
      this.setLoading(false);
    }
  }
  
  setLoading(loading) {
    this.loading = loading;
    // Update UI loading state
    document.body.classList.toggle('loading', loading);
  }
  
  getToken() {
    return localStorage.getItem('token');
  }
}
```

### 5. Implement Offline Support

```javascript
class OfflineApiClient {
  constructor() {
    this.isOnline = navigator.onLine;
    this.pendingRequests = [];
    
    window.addEventListener('online', () => {
      this.isOnline = true;
      this.processPendingRequests();
    });
    
    window.addEventListener('offline', () => {
      this.isOnline = false;
    });
  }
  
  async request(url, options = {}) {
    if (!this.isOnline) {
      // Store request for later processing
      this.pendingRequests.push({ url, options });
      return {
        success: false,
        message: 'You are offline. This request will be processed when you are back online.'
      };
    }
    
    return await this.makeRequest(url, options);
  }
  
  async processPendingRequests() {
    while (this.pendingRequests.length > 0) {
      const { url, options } = this.pendingRequests.shift();
      await this.makeRequest(url, options);
    }
  }
}
```

## Error Monitoring and Logging

### 1. Client-Side Error Logging

```javascript
class ErrorLogger {
  static log(error, context = {}) {
    const errorData = {
      message: error.message,
      stack: error.stack,
      timestamp: new Date().toISOString(),
      userAgent: navigator.userAgent,
      url: window.location.href,
      context
    };
    
    // Send to error tracking service
    this.sendToErrorService(errorData);
    
    // Log to console in development
    if (process.env.NODE_ENV === 'development') {
      console.error('API Error:', errorData);
    }
  }
  
  static sendToErrorService(errorData) {
    // Send to Sentry, LogRocket, or similar service
    fetch('/api/errors', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(errorData)
    }).catch(() => {
      // Ignore errors in error logging
    });
  }
}
```

### 2. Server-Side Error Tracking

```php
// In Laravel error handler
public function report(Throwable $exception)
{
    if ($this->shouldReport($exception)) {
        // Log to file
        Log::error($exception->getMessage(), [
            'exception' => $exception,
            'request' => request()->all(),
            'user' => auth()->user()?->id,
            'url' => request()->url(),
            'method' => request()->method(),
        ]);
        
        // Send to external service
        if (config('app.env') === 'production') {
            $this->sendToErrorService($exception);
        }
    }
    
    parent::report($exception);
}
```

## Testing Error Scenarios

### 1. Unit Tests for Error Handling

```javascript
describe('API Error Handling', () => {
  test('handles 401 unauthorized', async () => {
    const mockResponse = {
      status: 401,
      data: { success: false, message: 'Unauthenticated.' }
    };
    
    ApiErrorHandler.handle(null, mockResponse);
    
    expect(localStorage.getItem('token')).toBeNull();
    expect(window.location.href).toBe('/login');
  });
  
  test('handles 422 validation errors', async () => {
    const mockResponse = {
      status: 422,
      data: {
        success: false,
        message: 'Validation failed',
        errors: {
          email: ['The email field is required.'],
          password: ['The password must be at least 8 characters.']
        }
      }
    };
    
    ApiErrorHandler.handle(null, mockResponse);
    
    // Check that field errors are displayed
    const emailField = document.querySelector('[name="email"]');
    expect(emailField.classList.contains('error')).toBe(true);
  });
});
```

### 2. Integration Tests

```javascript
describe('API Integration Tests', () => {
  test('product creation with invalid data', async () => {
    const response = await apiClient.post('/products', {
      name: 'Test Product'
      // Missing required fields
    });
    
    expect(response.status).toBe(422);
    expect(response.data.success).toBe(false);
    expect(response.data.errors).toHaveProperty('sku');
    expect(response.data.errors).toHaveProperty('unit');
  });
});
```

## Common Error Scenarios

### 1. Token Expiration

**Scenario:** User's token expires during a request
**Solution:** Implement automatic token refresh

```javascript
class TokenManager {
  static async refreshToken() {
    try {
      const response = await fetch('/api/v1/auth/refresh', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ refresh_token: this.getRefreshToken() })
      });
      
      if (response.ok) {
        const data = await response.json();
        this.setToken(data.data.token);
        return data.data.token;
      }
    } catch (error) {
      // Refresh failed, redirect to login
      this.clearTokens();
      window.location.href = '/login';
    }
  }
}
```

### 2. Concurrent Requests

**Scenario:** Multiple requests fail due to race conditions
**Solution:** Implement request queuing

```javascript
class RequestQueue {
  constructor() {
    this.queue = [];
    this.processing = false;
  }
  
  async add(request) {
    return new Promise((resolve, reject) => {
      this.queue.push({ request, resolve, reject });
      this.process();
    });
  }
  
  async process() {
    if (this.processing || this.queue.length === 0) {
      return;
    }
    
    this.processing = true;
    
    while (this.queue.length > 0) {
      const { request, resolve, reject } = this.queue.shift();
      
      try {
        const result = await request();
        resolve(result);
      } catch (error) {
        reject(error);
      }
    }
    
    this.processing = false;
  }
}
```

### 3. Partial Failures

**Scenario:** Some operations succeed while others fail
**Solution:** Implement batch operation handling

```javascript
class BatchOperation {
  static async process(operations) {
    const results = [];
    const errors = [];
    
    for (const operation of operations) {
      try {
        const result = await operation();
        results.push(result);
      } catch (error) {
        errors.push({ operation, error });
      }
    }
    
    return {
      success: errors.length === 0,
      results,
      errors,
      message: errors.length > 0 
        ? `${errors.length} operations failed` 
        : 'All operations completed successfully'
    };
  }
}
```

This comprehensive error handling guide ensures robust API integration with proper error management, user feedback, and debugging capabilities.
