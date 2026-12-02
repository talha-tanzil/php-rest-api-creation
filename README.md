# PHP REST API

A RESTful API built from scratch using **PHP, MySQL, and PDO**, without relying on any PHP framework.

This project demonstrates how to build a REST API to manage blog posts and categories through HTTP requests and JSON data.

## Features

- **CRUD Operations:** Create, read, update, and delete blog posts and categories.
- **PDO Database Connection:** Connect to MySQL using PHP Data Objects (PDO).
- **JSON Request Handling:** Receive and process raw JSON request bodies using `php://input`.
- **Prepared Statements:** Use parameterized queries for database operations.
- **Multiple ID Support:** Update or delete multiple records in a single request by passing IDs as an array.
- **Duplicate Category Checking:** Check for existing category names before creating or updating categories.
- **Postman Testing:** Test API endpoints using Postman.
- **AJAX Practice:** Includes basic AJAX-related files for API interaction.

## Technologies Used

- PHP
- MySQL
- PDO
- JSON
- HTML
- JavaScript
- AJAX
- Postman

## Project Structure

```text
php-rest-api-creation/
│
├── api/
│   ├── post/
│   └── category/
│
├── config/
│   └── Database.php
│
├── models/
│   ├── Post.php
│   └── Category.php
│
├── myblog.sql
├── ajaxCall.html
└── ajaxCall.js
```

## Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/talha-tanzil/php-rest-api-creation.git
```

Place the project inside your local server directory (for example, `C:\laragon\www\`).

### 2. Create the database

- Open phpMyAdmin.
- Create a database named `myblog`.
- Import the `myblog.sql` file into the database.

### 3. Configure the database connection

Open `config/Database.php` and update the database credentials if necessary.

```php
private $host = 'localhost';
private $db_name = 'myblog';
private $username = 'root';
private $password = '';
```

### 4. Run the project

Start Apache and MySQL through Laragon.

The API can now be accessed locally through:

```text
http://localhost/php-rest-api-creation/api/
```

## API Operations

The API supports the following HTTP methods:

| HTTP Method | Operation | Description |
|---|---|---|
| GET | Read | Retrieve all or a single record |
| POST | Create | Create a new post or category |
| PUT | Update | Update an existing post or category |
| DELETE | Delete | Delete an existing post or category |

### Multiple ID Operations

The update and delete operations support both single IDs and multiple IDs.

**Single ID:**

```json
{
    "id": 8
}
```

**Multiple IDs:**

```json
{
    "id": [8, 9, 10]
}
```

For multiple-ID updates, the selected records receive the same submitted field values.

## Testing

API requests can be tested using [Postman](https://www.postman.com/).

For POST, PUT, and DELETE requests:
- Select the appropriate HTTP method.
- Set the request body type to `raw`.
- Select `JSON` as the body format.
- Send the required JSON data.

## Learning Reference

This project was developed as a learning exercise, following the PHP REST API tutorial by **Brad Traversy (Traversy Media)**, with additional modifications and features implemented during practice.

## Author

**Talha Bin Nizam**

GitHub: [@talha-tanzil](https://github.com/talha-tanzil)

### Version

1.1.0

### License

This project is licensed under the MIT License
