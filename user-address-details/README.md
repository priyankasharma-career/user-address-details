# Senior PHP + PostgreSQL API Test

## Project Overview

This project is a REST API built using Core PHP and PostgreSQL.

The application allows:

- Create users
- Add multiple addresses for a user
- Retrieve users with addresses
- Validate input data
- Return structured JSON responses
- Handle database exceptions gracefully

Technology Stack:

Backend:

- Core PHP
- PostgreSQL
- REST API
- PDO
- JSON

Environment Details:

- PHP Version: 8.0.30
- PostgreSQL Version: 18.4
- Server: PHP Built-in Server
- API Testing Tool: Postman
- Operating System: Windows 11

Development Tools:

- Visual Studio Code
- pgAdmin

# Environment Configuration

The application uses environment-based configuration through a `.env` file.

Example:

.env
DB_HOST=localhost
DB_NAME=user_api
DB_USER=postgres
DB_PASS=password
DB_PORT=5432

API_KEY=user_api_123

Benefits:

- Avoids hardcoded credentials
- Supports multiple environments
- Improves security

# Authentication

API requests are protected using API Key authentication.

Header:

x-api-key: user_api_123


Invalid request response:

```json
{
   "success":false,
   "message":"Unauthorized API Key",
   "statusCode":401,
   "data":[]
}

---

# 1. Source Code

Project Structure:

user-address-details/

├── config/
│     database.php
│     constants.php
│
├── controllers/
│     UserController.php
│     AddressController.php
│
├── models/
│     User.php
│     Address.php
│
├── logs/
│     app.log
│
├── middleware/
│     AuthMiddleware.php
│
├── routes/
│     api.php
│
├── helpers/
│     Env.php
│     ErrorHandler.php
│     Validator.php
│     Response.php
│
├── schema.sql
├── .env
├── index.php
└── README.md


---

# 2. PostgreSQL Schema

schema.sql

CREATE TABLE users(
id SERIAL PRIMARY KEY,
first_name VARCHAR(100),
last_name VARCHAR(100),
email VARCHAR(100) UNIQUE,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE addresses(
id SERIAL PRIMARY KEY,
user_id INT NOT NULL,
address_line_1 TEXT NOT NULL,
address_line_2 TEXT,
city VARCHAR(100),
county VARCHAR(100),
postcode VARCHAR(10),
country VARCHAR(100),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(user_id)
REFERENCES users(id)
ON DELETE CASCADE
);

Relationship:
One User → Many Addresses

---

# 3. Setup Instructions

Step 1

    Clone project:
    git clone <repository-url>

Step 2

    Move into folder:
    cd user-address-details

Step 3

    Create PostgreSQL database:
    CREATE DATABASE user_details;

Step 4

    Run schema:
    psql -U postgres -d user_details -f schema.sql

Step 5

    Configure database:
    config/database.php

    Update:

    host
    database
    username
    password

Step 6

    Enable PHP PostgreSQL extensions:
    php.ini
    extension=pgsql
    extension=pdo_pgsql

Step 7

    Run server:
    php -S localhost:8000

    API URL:

    http://localhost:8000

---

# 4. Example API Requests

Create User

POST

/api/users

Request:

{
    "firstName":"Priyanka",
    "lastName":"Sharma",
    "email":"sharmamkpriyanka@gmail.com"
}

Response:

{
    "id": 1,
    "firstName": "Priyanka",
    "lastName": "Sharma",
    "email": "sharmamkpriyanka@gmail.com"
}

-------------------------

Update User

PUT

/api/users-update/6

Request:

{
    "firstName":"Priyanka",
    "lastName":"Sharma"
}

Response:

{
    "id": 6,
    "first_name": "Priyanka",
    "last_name": "sharma",
    "email": "sharmamkpriyanka11@gmail.com"
}

-------------------------

Delete User

Delete

/api/users-delete/6

Response:

{
    "status": true,
    "message": "Deleted Successfully"
}

-------------------------

List User

Get

/api/users-list?page=1&limit=10

Response:

[
    {
        "id": 6,
        "first_name": "Priyanka",
        "last_name": "Sharma",
        "email": "sharmamkpriyanka11@gmail.com",
        "created_at": "2026-05-21 16:04:41.438851",
        "updated_at": "2026-05-21 16:04:41.438851"
    },
    {
        "id": 8,
        "first_name": "Priyanka",
        "last_name": "Sharma",
        "email": "sharmamkpriyanka111@gmail.com",
        "created_at": "2026-05-21 16:42:41.234031",
        "updated_at": "2026-05-21 16:42:41.234031"
    }
]

-------------------------

Add Address

POST

/api/users/1/addresses

Request:

{
    "addressLine1": "Room 212, Building no 12A",
    "addressLine2": "chembur mumbai",
    "city": "Mumbai",
    "county": "Mumbai Suburban",
    "postcode": "400088",
    "country": "Maharashtra"
}

Response:

{
    "id": 1,
    "addressLine1": "Room 212, Building no 12A",
    "addressLine2": "chembur mumbai",
    "city": "Mumbai",
    "county": "Mumbai Suburban",
    "postcode": "400088",
    "country": "Maharashtra"
}

-------------------------

Update Address

PUT

/api/users/6/addresses-update/3

Request:

{
    "addressLine1": "New Strefsdfsd",
    "addressLine2": "Flat 12",
    "city": "Mumbai",
    "county": "MH",
    "postcode": "400001",
    "country": "India"
}

Response:

{
    "status": true,
    "id": 3,
    "addressLine1": "New Strefsdfsd",
    "addressLine2": "Flat 12",
    "city": "Mumbai",
    "county": "MH",
    "postcode": "400001",
    "country": "India"
}

-------------------------

List Address

Get

api/addresses-list?user_id=1&page=1&limit=10

Response:

[
    {
        "id": 1,
        "user_id": 1,
        "address_line_1": "New Strefsdfsd",
        "address_line_2": "Flat 12",
        "city": "Mumbai",
        "county": "MH",
        "postcode": "400001",
        "country": "India",
        "created_at": "2026-05-21 21:18:06.011705",
        "updated_at": "2026-05-21 21:18:06.011705",
        "first_name": "Priyanka",
        "last_name": "sharma"
    }
]

-------------------------

Get User

GET

/api/users/1

Response:

{
    "id": 1,
    "firstName": "Priyanka",
    "lastName": "Sharma",
    "email": "sharmamkpriyanka@gmail.com",
    "addresses": [
        {
            "id": 1,
            "addressLine1": "Room 212, Building no 12A",
            "addressLine2": "chembur mumbai",
            "city": "Mumbai",
            "county": "Mumbai Suburban",
            "postcode": "400088",
            "country": "Maharashtra"
        }
    ]
}

---

# Logging

Application events are stored in:

logs/app.log

Examples:

2026-05-21 20:40:20 : User ID And Name Priyanka Sharma created
2026-05-21 20:41:00 : User ID Name Priyanka Sharma updated
2026-05-21 20:42:00 : User ID 1 deleted

# Global Exception Handling

All controller actions use try-catch blocks.

Purpose:

- Avoid raw PHP errors
- Log exceptions
- Return structured API responses


# Validation Rules

User:

firstName:
    required
    no spaces
    no special characters
    max:50


lastName:
    required
    no spaces
    no special characters
    max:50


email:
    required
    email format validation
    no spaces
    no special characters
    max:100


Address:

addressLine1:
    required
    max 200 characters
    no special characters

addressLine2:
    required
    max 200 characters
    no special characters

city:
    required
    max 50
    alphabet only
    no special characters
    max:50

county:
    required
    max 50
    alphabet only
    no special characters

postcode:
    required
    max 10
    no spaces
    no special characters

country:
    required
    alphabet only
    max 50
    no special characters

---

# 5. Assumptions

- One user can have multiple addresses
- Email is unique
- Address must belong to valid user
- API returns JSON only
- Authentication not implemented
- Pagination not implemented

---

Implemented Bonus Features

API Key Authentication
Pagination
Update APIs
Delete APIs
Environment configuration using .env
Logging
Global Exception Handling
Clean Project Structure
Transaction-ready architecture
Cascade delete support

---

# 6. Improvements with More Time

Future improvements:

- Repository pattern
- Performance optimization and query tuning
- API versioning (v1, v2)
- Request/response middleware support
- Rate limiting / throttling
- Response caching
- Audit logs for user activity
- Soft delete support
- Consistent API response structure with success status, HTTP status code and metadata
    
    Standard API response format:
        {
            "success": true,
            "message":"User created successfully",
            "statusCode":201,
            "data":{
                "id": 1,
                "firstName": "Priyanka",
                "lastName": "Sharma",
                "email": "sharmamkpriyanka@gmail.com",
            }
        }