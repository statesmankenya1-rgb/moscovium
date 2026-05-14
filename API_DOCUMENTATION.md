# Moscovium API Documentation

## Base URL
```
https://moscovium.railway.app/api
```

## Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer {token}
```

---

## Auth Endpoints

### Register User
**POST** `/auth/register`

**Request:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+1234567890",
  "user_type": "buyer",
  "country": "US",
  "city": "New York"
}
```

**Response (201):**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "user_type": "buyer",
    "status": "active"
  },
  "token": "eyJhbGc..."
}
```

### Login
**POST** `/auth/login`

**Request:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "wallet": {...},
    "seller": {...}
  },
  "token": "eyJhbGc..."
}
```

### Get Current User
**GET** `/auth/me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "user": {...}
}
```

### Logout
**POST** `/auth/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Logged out successfully"
}
```

---

## Product Endpoints

### List Products
**GET** `/products?page=1&search=laptop&category=electronics&sort=popular`

**Query Parameters:**
- `page` (integer) - Page number for pagination
- `search` (string) - Search query
- `category` (string) - Category slug
- `sort` (string) - Sort by: newest, popular, rating, price_low, price_high

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Product Name",
      "slug": "product-name",
      "price": 29.99,
      "original_price": 39.99,
      "discount_percentage": 25,
      "rating": 4.5,
      "total_reviews": 120,
      "quantity_in_stock": 50,
      "product_type": "physical",
      "seller": {...},
      "category": {...}
    }
  ],
  "links": {...},
  "meta": {...}
}
```

### Get Product Details
**GET** `/products/{slug}`

**Response (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Product Name",
    "slug": "product-name",
    "description": "Full description...",
    "price": 29.99,
    "images": ["url1", "url2"],
    "seller": {...},
    "reviews": [...],
    "category": {...}
  }
}
```

### Create Product (Seller)
**POST** `/seller/products`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "category_id": 1,
  "name": "New Product",
  "description": "Product description",
  "price": 49.99,
  "original_price": 59.99,
  "quantity_in_stock": 100,
  "product_type": "physical",
  "shipping_days": 3
}
```

**Response (201):**
```json
{
  "data": {...}
}
```

### Update Product (Seller)
**PUT** `/seller/products/{id}`

**Request:**
```json
{
  "name": "Updated Name",
  "price": 39.99,
  "quantity_in_stock": 75
}
```

**Response (200):**
```json
{
  "data": {...}
}
```

### Delete Product (Seller)
**DELETE** `/seller/products/{id}`

**Response (200):**
```json
{
  "message": "Product deleted"
}
```

### Get Seller Products
**GET** `/seller/products?page=1`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": [...]
}
```

---

## Order Endpoints

### Create Order
**POST** `/orders`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 3,
      "quantity": 1
    }
  ],
  "shipping_address": {
    "name": "John Doe",
    "street": "123 Main St",
    "city": "New York",
    "state": "NY",
    "zip": "10001",
    "country": "US"
  },
  "billing_address": {
    "same_as_shipping": true
  }
}
```

**Response (201):**
```json
{
  "data": [
    {
      "id": 1,
      "order_number": "ORD-1234567890-ABC123",
      "status": "pending",
      "total_amount": 99.97,
      "items": [...],
      "seller": {...}
    }
  ]
}
```

### Get My Orders
**GET** `/orders?page=1`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": [...]
}
```

### Get Order Details
**GET** `/orders/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": {
    "id": 1,
    "order_number": "ORD-1234567890-ABC123",
    "status": "paid",
    "total_amount": 99.97,
    "items": [...],
    "buyer": {...},
    "seller": {...}
  }
}
```

### Cancel Order
**POST** `/orders/{id}/cancel`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": {...}
}
```

### Track Order
**POST** `/orders/{id}/track`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "order_number": "ORD-1234567890-ABC123",
  "status": "shipped",
  "tracking_number": "TRACK123456",
  "estimated_delivery": "2026-05-20"
}
```

### Get Seller Orders
**GET** `/seller/orders?page=1`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": [...]
}
```

### Update Order Status (Seller)
**PUT** `/seller/orders/{id}/status`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "status": "shipped",
  "tracking_number": "TRACK123456"
}
```

**Response (200):**
```json
{
  "data": {...}
}
```

---

## Review Endpoints

### Create Review
**POST** `/reviews`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "product_id": 1,
  "order_id": 5,
  "rating": 5,
  "title": "Great product!",
  "comment": "Very satisfied with this product..."
}
```

**Response (201):**
```json
{
  "data": {
    "id": 1,
    "product_id": 1,
    "rating": 5,
    "title": "Great product!",
    "comment": "Very satisfied...",
    "reviewer": {...}
  }
}
```

### Update Review
**PUT** `/reviews/{id}`

**Request:**
```json
{
  "rating": 4,
  "title": "Good product",
  "comment": "Updated comment..."
}
```

**Response (200):**
```json
{
  "data": {...}
}
```

### Delete Review
**DELETE** `/reviews/{id}`

**Response (200):**
```json
{
  "message": "Review deleted"
}
```

---

## Payment Endpoints

### Initialize Paystack Payment
**POST** `/payment/paystack/initialize`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "order_id": 1,
  "email": "buyer@example.com"
}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Authorization URL created",
  "data": {
    "authorization_url": "https://checkout.paystack.com/...",
    "access_code": "qyrdy7b321",
    "reference": "7PVKLQ60"
  }
}
```

### Verify Paystack Payment
**POST** `/payment/paystack/verify`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "reference": "7PVKLQ60",
  "order_id": 1
}
```

**Response (200):**
```json
{
  "message": "Payment verified successfully",
  "data": {
    "id": 1,
    "status": "paid",
    "payment_reference": "7PVKLQ60"
  }
}
```

---

## Wallet Endpoints

### Get Wallet Balance
**GET** `/wallet`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": {
    "id": 1,
    "balance": 1500.00,
    "total_earned": 5000.00,
    "total_withdrawn": 3500.00,
    "currency": "USD"
  }
}
```

### Get Transactions
**GET** `/wallet/transactions?page=1`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "type": "deposit",
      "amount": 100.00,
      "status": "completed",
      "payment_method": "paystack",
      "reference_id": "TXN123",
      "created_at": "2026-05-14T10:30:00Z"
    }
  ]
}
```

### Request Withdrawal
**POST** `/wallet/withdraw`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "amount": 500.00,
  "bank_account": "1234567890",
  "bank_code": "033",
  "withdrawal_method": "bank_transfer"
}
```

**Response (201):**
```json
{
  "message": "Withdrawal request submitted",
  "data": {
    "id": 1,
    "type": "withdrawal",
    "amount": 500.00,
    "status": "pending"
  }
}
```

---

## Shop Endpoints

### Get Shop Details
**GET** `/shops/{slug}`

**Response (200):**
```json
{
  "data": {
    "id": 1,
    "shop_name": "Amazing Shop",
    "shop_slug": "amazing-shop",
    "shop_description": "We sell amazing products...",
    "rating": 4.8,
    "total_sales": 250,
    "total_reviews": 120,
    "user": {...}
  }
}
```

### Get Shop Products
**GET** `/shops/{slug}/products?page=1`

**Response (200):**
```json
{
  "data": [...]
}
```

### Get My Shop (Seller)
**GET** `/seller/shop`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": {...}
}
```

### Update Shop (Seller)
**PUT** `/seller/shop`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "shop_name": "Updated Shop Name",
  "shop_description": "Updated description...",
  "shop_logo": "file",
  "shop_banner": "file"
}
```

**Response (200):**
```json
{
  "data": {...}
}
```

### Get Seller Analytics
**GET** `/seller/analytics`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": {
    "total_sales": 5000.00,
    "total_orders": 45,
    "rating": 4.7,
    "products_count": 12
  }
}
```

---

## Category Endpoints

### List Categories
**GET** `/categories`

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Electronics",
      "slug": "electronics",
      "description": "Electronic products",
      "products_count": 150
    }
  ]
}
```

---

## Admin Endpoints

### Get Dashboard Stats
**GET** `/admin/dashboard`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": {
    "total_users": 1500,
    "total_sellers": 250,
    "total_orders": 5000,
    "total_products": 12000,
    "total_revenue": 500000.00,
    "pending_approvals": 25,
    "unverified_sellers": 10
  }
}
```

### List Users
**GET** `/admin/users?page=1&search=john`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "data": [...]
}
```

### Ban User
**PUT** `/admin/users/{id}/ban`

**Headers:**
```
Authorization: Bearer {token}
```

**Request:**
```json
{
  "status": "suspended",
  "reason": "Violation of terms of service"
}
```

**Response (200):**
```json
{
  "message": "User status updated",
  "data": {...}
}
```

### Approve Seller
**POST** `/admin/sellers/{id}/approve`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Seller approved",
  "data": {...}
}
```

---

## Error Responses

### 400 Bad Request
```json
{
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "message": "Unauthorized"
}
```

### 404 Not Found
```json
{
  "message": "Not Found"
}
```

### 422 Unprocessable Entity
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field": ["Error message"]
  }
}
```

### 500 Internal Server Error
```json
{
  "message": "Internal server error"
}
```

---

## Rate Limiting

API requests are rate-limited to:
- **Authenticated users**: 1000 requests per hour
- **Unauthenticated**: 100 requests per hour

Rate limit headers:
```
X-RateLimit-Limit: 1000
X-RateLimit-Remaining: 999
X-RateLimit-Reset: 1621098000
```

---

## Pagination

All list endpoints support pagination with:
- `page` - Current page (default: 1)
- `per_page` - Items per page (default: 20, max: 100)

Response includes:
```json
{
  "data": [...],
  "meta": {
    "current_page": 1,
    "total": 500,
    "per_page": 20,
    "last_page": 25
  },
  "links": {
    "first": "...",
    "last": "...",
    "prev": null,
    "next": "..."
  }
}
```

---

## Webhook Events

Moscovium sends webhooks for:
- `order.created` - New order placed
- `order.paid` - Payment received
- `order.shipped` - Order shipped
- `payment.received` - Payment verified
- `seller.verified` - Seller approved

Configure webhooks in your dashboard settings.

---

## Support

For API questions and support:
- Email: api@moscovium.app
- Docs: https://docs.moscovium.app
- Status: https://status.moscovium.app
