# LuxeMotors API Documentation

## Overview
The LuxeMotors API provides RESTful endpoints for managing luxury vehicle sales and customer interactions.

## Base URL
```
http://your-domain.com/api/v1
```

## Authentication
All protected endpoints require authentication using Laravel Sanctum tokens.

### Login
```http
POST /auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "1|abc123...",
    "user": {...}
  }
}
```

### Logout
```http
POST /auth/logout
Authorization: Bearer {token}
```

## Products API

### List Products
```http
GET /products?search=bmw&per_page=15&page=1
Authorization: Bearer {token}
```

**Parameters:**
- `search` (optional): Search by brand or model
- `per_page` (optional): Items per page (default: 15)
- `page` (optional): Page number

**Response:**
```json
{
  "success": true,
  "message": "Products retrieved successfully",
  "data": {
    "items": [...],
    "pagination": {
      "current_page": 1,
      "total": 50,
      "per_page": 15
    }
  }
}
```

### Get Product Details
```http
GET /products/{id}
Authorization: Bearer {token}
```

### Create Product (Admin)
```http
POST /admin/products
Authorization: Bearer {token}
Content-Type: application/json

{
  "brand": "BMW",
  "model": "X5",
  "year": 2023,
  "price": 75000,
  "odometer_km": 5000,
  "status": "available"
}
```

### Update Product
```http
PUT /admin/products/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "price": 70000
}
```

### Delete Product
```http
DELETE /admin/products/{id}
Authorization: Bearer {token}
```

## Cart API

### Get Cart
```http
GET /cart
Authorization: Bearer {token}
```

### Add Item to Cart
```http
POST /cart/items
Authorization: Bearer {token}
Content-Type: application/json

{
  "product_id": 1,
  "quantity": 1
}
```

### Update Cart Item
```http
PUT /cart/items/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "quantity": 2
}
```

### Remove Cart Item
```http
DELETE /cart/items/{id}
Authorization: Bearer {token}
```

## Error Responses

All endpoints return errors in a consistent format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

## Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

## Rate Limiting
API endpoints are rate-limited to 60 requests per minute per user.

## Testing
Run the test suite:
```bash
php artisan test
```

Run specific test:
```bash
php artisan test --filter ProductApiTest
```