# QuickBite API Documentation

This document provides detailed information about the QuickBite RESTful API endpoints.

## Base URL

All API endpoints are prefixed with `/backend/`.

For example: `http://localhost/Quickbite/backend/users`

## Authentication

Most endpoints require authentication. Authentication is done through session-based authentication.

### Endpoints

#### POST /auth
User login/registration

**Request Body:**
```json
{
  "action": "login",
  "username": "string",
  "password": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": "integer",
      "username": "string",
      "user_type": "string"
    }
  }
}
```

#### GET /auth
Check authentication status

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "authenticated": true,
    "user_id": "integer",
    "username": "string",
    "user_type": "string"
  }
}
```

## Users

#### GET /users
Get all users

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "users": [
      {
        "id": "integer",
        "username": "string",
        "user_type": "string",
        "created_at": "datetime"
      }
    ]
  }
}
```

#### GET /users?id={id}
Get user by ID

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "user": {
      "id": "integer",
      "username": "string",
      "user_type": "string",
      "created_at": "datetime"
    }
  }
}
```

#### POST /users
Create new user

**Request Body:**
```json
{
  "username": "string",
  "password": "string",
  "user_type": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "user": {
      "id": "integer",
      "username": "string",
      "user_type": "string"
    }
  }
}
```

#### PUT /users
Update user

**Request Body:**
```json
{
  "id": "integer",
  "username": "string",
  "password": "string",
  "user_type": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "User updated successfully",
  "data": {
    "user": {
      "id": "integer",
      "username": "string",
      "user_type": "string",
      "created_at": "datetime"
    }
  }
}
```

#### DELETE /users
Delete user

**Request Body:**
```json
{
  "id": "integer"
}
```

**Response:**
```json
{
  "success": true,
  "message": "User deleted successfully"
}
```

## Restaurants

#### GET /restaurants
Get all restaurants

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "restaurants": [
      {
        "id": "integer",
        "name": "string",
        "address": "string",
        "phone": "string",
        "owner_id": "integer",
        "created_at": "datetime",
        "owner_username": "string"
      }
    ]
  }
}
```

#### GET /restaurants?id={id}
Get restaurant by ID

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "restaurant": {
      "id": "integer",
      "name": "string",
      "address": "string",
      "phone": "string",
      "owner_id": "integer",
      "created_at": "datetime",
      "owner_username": "string"
    }
  }
}
```

#### GET /restaurants?owner_id={id}
Get restaurants by owner

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "restaurants": [
      {
        "id": "integer",
        "name": "string",
        "address": "string",
        "phone": "string",
        "owner_id": "integer",
        "created_at": "datetime",
        "owner_username": "string"
      }
    ]
  }
}
```

#### POST /restaurants
Create restaurant

**Request Body:**
```json
{
  "name": "string",
  "address": "string",
  "phone": "string",
  "owner_id": "integer"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Restaurant created successfully",
  "data": {
    "restaurant": {
      "id": "integer",
      "name": "string",
      "address": "string",
      "phone": "string",
      "owner_id": "integer",
      "created_at": "datetime",
      "owner_username": "string"
    }
  }
}
```

#### PUT /restaurants
Update restaurant

**Request Body:**
```json
{
  "id": "integer",
  "name": "string",
  "address": "string",
  "phone": "string",
  "owner_id": "integer"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Restaurant updated successfully",
  "data": {
    "restaurant": {
      "id": "integer",
      "name": "string",
      "address": "string",
      "phone": "string",
      "owner_id": "integer",
      "created_at": "datetime",
      "owner_username": "string"
    }
  }
}
```

#### DELETE /restaurants
Delete restaurant

**Request Body:**
```json
{
  "id": "integer"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Restaurant deleted successfully"
}
```

## Menu Items

#### GET /menu
Get all menu items

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "menuItems": [
      {
        "id": "integer",
        "restaurant_id": "integer",
        "name": "string",
        "description": "string",
        "price": "float",
        "image": "string",
        "created_at": "datetime",
        "restaurant_name": "string"
      }
    ]
  }
}
```

#### GET /menu?id={id}
Get menu item by ID

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "menuItem": {
      "id": "integer",
      "restaurant_id": "integer",
      "name": "string",
      "description": "string",
      "price": "float",
      "image": "string",
      "created_at": "datetime",
      "restaurant_name": "string"
    }
  }
}
```

#### GET /menu?restaurant_id={id}
Get menu items by restaurant

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "menuItems": [
      {
        "id": "integer",
        "restaurant_id": "integer",
        "name": "string",
        "description": "string",
        "price": "float",
        "image": "string",
        "created_at": "datetime",
        "restaurant_name": "string"
      }
    ]
  }
}
```

#### POST /menu
Create menu item

**Request Body:**
```json
{
  "restaurant_id": "integer",
  "name": "string",
  "description": "string",
  "price": "float",
  "image": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Menu item created successfully",
  "data": {
    "menuItem": {
      "id": "integer",
      "restaurant_id": "integer",
      "name": "string",
      "description": "string",
      "price": "float",
      "image": "string",
      "created_at": "datetime",
      "restaurant_name": "string"
    }
  }
}
```

#### PUT /menu
Update menu item

**Request Body:**
```json
{
  "id": "integer",
  "restaurant_id": "integer",
  "name": "string",
  "description": "string",
  "price": "float",
  "image": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Menu item updated successfully",
  "data": {
    "menuItem": {
      "id": "integer",
      "restaurant_id": "integer",
      "name": "string",
      "description": "string",
      "price": "float",
      "image": "string",
      "created_at": "datetime",
      "restaurant_name": "string"
    }
  }
}
```

#### DELETE /menu
Delete menu item

**Request Body:**
```json
{
  "id": "integer"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Menu item deleted successfully"
}
```

## Orders

#### GET /orders
Get all orders

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "orders": [
      {
        "id": "integer",
        "user_id": "integer",
        "restaurant_id": "integer",
        "total": "float",
        "status": "string",
        "created_at": "datetime",
        "updated_at": "datetime",
        "customer_username": "string",
        "restaurant_name": "string",
        "items": [
          {
            "id": "integer",
            "order_id": "integer",
            "menu_item_id": "integer",
            "quantity": "integer",
            "price": "float",
            "created_at": "datetime",
            "item_name": "string",
            "item_description": "string"
          }
        ]
      }
    ]
  }
}
```

#### GET /orders?id={id}
Get order by ID

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "order": {
      "id": "integer",
      "user_id": "integer",
      "restaurant_id": "integer",
      "total": "float",
      "status": "string",
      "created_at": "datetime",
      "updated_at": "datetime",
      "customer_username": "string",
      "restaurant_name": "string",
      "items": [
        {
          "id": "integer",
          "order_id": "integer",
          "menu_item_id":