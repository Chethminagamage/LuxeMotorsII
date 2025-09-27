# RESTful API Usage Guide - Luxe Motors

This guide demonstrates how to use the RESTful APIs in your Laravel Luxe Motors application.

## Base URL
```
http://localhost/luxemotors/api/v1/
```

## Authentication
All protected endpoints require Laravel Sanctum authentication. Include the token in the Authorization header:
```
Authorization: Bearer YOUR_TOKEN_HERE
```

## API Endpoints Overview

### Authentication APIs

#### Login
```http
POST /api/v1/auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

#### Logout
```http
POST /api/v1/auth/logout
Authorization: Bearer YOUR_TOKEN
```

---

## Product APIs

### List Products
```http
GET /api/v1/products
Authorization: Bearer YOUR_TOKEN
```

### Get Single Product
```http
GET /api/v1/products/{id}
Authorization: Bearer YOUR_TOKEN
```

### Create Product (Admin Only)
```http
POST /api/v1/products
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "brand": "BMW",
    "model": "X5",
    "year": 2023,
    "price": 75000,
    "odometer_km": 15000
}
```

### Update Product (Admin Only)
```http
PUT /api/v1/products/{id}
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "brand": "BMW",
    "model": "X5 Updated",
    "year": 2023,
    "price": 73000,
    "odometer_km": 15500
}
```

### Delete Product (Admin Only)
```http
DELETE /api/v1/products/{id}
Authorization: Bearer YOUR_TOKEN
```

---

## Customer APIs

### List Customers
```http
GET /api/v1/customers
Authorization: Bearer YOUR_TOKEN

# With search and filters
GET /api/v1/customers?search=john&status=active
```

### Get Single Customer
```http
GET /api/v1/customers/{id}
Authorization: Bearer YOUR_TOKEN
```

### Create Customer
```http
POST /api/v1/customers
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john.doe@example.com",
    "phone": "+1234567890",
    "date_of_birth": "1990-01-15",
    "status": "active"
}
```

### Update Customer
```http
PUT /api/v1/customers/{id}
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "first_name": "John Updated",
    "phone": "+1234567899"
}
```

### Delete Customer
```http
DELETE /api/v1/customers/{id}
Authorization: Bearer YOUR_TOKEN
```

### Get Customer's Addresses
```http
GET /api/v1/customers/{id}/addresses
Authorization: Bearer YOUR_TOKEN
```

### Get Customer's Orders
```http
GET /api/v1/customers/{id}/orders
Authorization: Bearer YOUR_TOKEN
```

---

## Cart APIs

### Get Current User's Cart
```http
GET /api/v1/cart
Authorization: Bearer YOUR_TOKEN
```

### Add Item to Cart
```http
POST /api/v1/cart/items
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "product_id": 1,
    "quantity": 2
}
```

### Update Cart Item Quantity
```http
PUT /api/v1/cart/items/{cartItemId}
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "quantity": 3
}
```

### Remove Item from Cart
```http
DELETE /api/v1/cart/items/{cartItemId}
Authorization: Bearer YOUR_TOKEN
```

### Clear Entire Cart
```http
DELETE /api/v1/cart
Authorization: Bearer YOUR_TOKEN
```

### Get Cart Summary
```http
GET /api/v1/cart/summary
Authorization: Bearer YOUR_TOKEN
```

---

## Wishlist APIs

### Get Current User's Wishlist
```http
GET /api/v1/wishlist
Authorization: Bearer YOUR_TOKEN
```

### Add Item to Wishlist
```http
POST /api/v1/wishlist/items
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "product_id": 1
}
```

### Remove Item from Wishlist
```http
DELETE /api/v1/wishlist/items/{wishlistItemId}
Authorization: Bearer YOUR_TOKEN
```

### Clear Entire Wishlist
```http
DELETE /api/v1/wishlist
Authorization: Bearer YOUR_TOKEN
```

### Check if Product is in Wishlist
```http
GET /api/v1/wishlist/check/{productId}
Authorization: Bearer YOUR_TOKEN
```

### Move Item from Wishlist to Cart
```http
POST /api/v1/wishlist/items/{wishlistItemId}/move-to-cart
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "quantity": 1
}
```

---

## Order APIs

### List Orders
```http
GET /api/v1/orders
Authorization: Bearer YOUR_TOKEN

# With filters (admin can filter by customer)
GET /api/v1/orders?status=pending&customer_id=1&date_from=2023-01-01
```

### Create Order (Checkout)
```http
POST /api/v1/orders
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "shipping_address_id": 1,
    "payment_method": "credit_card",
    "notes": "Please deliver before 5 PM"
}
```

### Get Single Order
```http
GET /api/v1/orders/{id}
Authorization: Bearer YOUR_TOKEN
```

### Update Order Status (Admin Only)
```http
PUT /api/v1/orders/{id}/status
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "status": "confirmed"
}
```

### Cancel Order
```http
DELETE /api/v1/orders/{id}
Authorization: Bearer YOUR_TOKEN
```

### Get Order Statistics (Admin Only)
```http
GET /api/v1/orders/stats
Authorization: Bearer YOUR_TOKEN
```

---

## Response Format

### Success Response
```json
{
    "data": {
        "id": 1,
        "brand": "BMW",
        "model": "X5",
        "year": 2023,
        "price": 75000,
        "status": "available",
        "primary_image": {
            "id": 1,
            "url": "https://example.com/image.jpg",
            "alt_text": "BMW X5"
        }
    }
}
```

### Paginated Response
```json
{
    "data": [...],
    "links": {
        "first": "http://localhost/api/v1/products?page=1",
        "last": "http://localhost/api/v1/products?page=5",
        "prev": null,
        "next": "http://localhost/api/v1/products?page=2"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 5,
        "per_page": 15,
        "to": 15,
        "total": 67
    }
}
```

### Error Response
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": [
            "The email field is required."
        ]
    }
}
```

---

## Key Features Implemented

### 1. **RESTful Design**
- Uses standard HTTP verbs (GET, POST, PUT, DELETE)
- Consistent URL structure
- Proper HTTP status codes

### 2. **Authentication & Authorization**
- Laravel Sanctum for API tokens
- Middleware protection for routes
- Role-based permissions (admin vs regular users)

### 3. **Data Validation**
- Form Request classes for complex validation
- Custom validation messages
- Business logic validation

### 4. **Resource Transformation**
- API Resources for consistent response format
- Conditional relationship loading
- Formatted data presentation

### 5. **Advanced Features**
- Search and filtering
- Pagination support
- Eager loading for performance
- Transaction safety for critical operations

### 6. **Error Handling**
- Comprehensive error responses
- Business logic validation
- Authorization checks

---

## Usage Examples with cURL

### Get Products
```bash
curl -X GET "http://localhost/luxemotors/api/v1/products" \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Accept: application/json"
```

### Add to Cart
```bash
curl -X POST "http://localhost/luxemotors/api/v1/cart/items" \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{"product_id": 1, "quantity": 2}'
```

### Create Order
```bash
curl -X POST "http://localhost/luxemotors/api/v1/orders" \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{"shipping_address_id": 1, "payment_method": "credit_card"}'
```

## Testing with Postman

1. Import the collection with base URL: `http://localhost/luxemotors/api/v1/`
2. Set up environment variable for the auth token
3. Test each endpoint according to the documentation above
4. Use the authentication endpoint first to get a token

This RESTful API structure provides a complete e-commerce backend with proper authentication, validation, and resource management for your Luxe Motors application.