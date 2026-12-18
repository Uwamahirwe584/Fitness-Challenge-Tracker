# Fitness Challenge Tracker - Setup Guide

## PHP MVC conversion

The PHP version is located in `php/`. Run it with XAMPP at:

`http://localhost/Fitness%20Challenge%20Tracker/php/index.php`

The converted application uses:
- `php/app/Core` - database and controller base classes
- `php/app/Models` - PDO database access
- `php/app/Services` - fitness goal progress calculations
- `php/app/Controllers` - authentication and application routes
- `php/app/Views` - PHP/HTML presentation files

## REST API and documentation

- API base URL: `http://localhost/Fitness%20Challenge%20Tracker/php`
- Swagger UI: `http://localhost/Fitness%20Challenge%20Tracker/php/docs/`
- OpenAPI specification: `php/openapi.yaml`
- API endpoint guide: `php/API.md`
- Deployment guide: `php/DEPLOYMENT.md`
- Health endpoint: `http://localhost/Fitness%20Challenge%20Tracker/php/api/health`

The API uses signed bearer tokens, role-based authorization, prepared PDO
queries, password hashing, input validation, and environment configuration.
Copy `php/.env.example` to `php/.env` and replace `API_SECRET` with a strong
random value.

### JSON API and OpenAPI documentation

The REST API routes are `php/index.php?route=api/activities`,
`php/index.php?route=api/goals`, and `php/index.php?route=api/nutrition`.
Full endpoint definitions, methods, parameters, schemas, examples, and HTTP
responses are in [`documentation/openapi.yaml`](documentation/openapi.yaml).
Open that file in Swagger Editor or import it into Postman to browse and try
the documented requests. For a local Swagger UI, configure its URL to
`http://localhost/Fitness%20Challenge%20Tracker/documentation/openapi.yaml`.

All API endpoints require a signed-in PHP session. Log in to the application
first and preserve the `PHPSESSID` cookie in the same browser/Postman session.
Collection GET requests return the signed-in user's records; include
`&id=<id>` for one record. POST creates a record; PUT and PATCH updates require
the complete resource body and `&id=<id>`; DELETE removes the specified record.
Send JSON with `Content-Type: application/json`. Typical responses include
200 (success), 201 (created), 400 (malformed JSON), 401 (not signed in), 403
(forbidden), 404 (not found), 405 (method unsupported), 415 (wrong content
type), 422 (invalid fields), and 500 (server error).

The API is implemented with PHP 8 and a lightweight MVC structure. Database
access uses PDO prepared statements, API records are scoped to the signed-in
user, and activity deletion is restricted to ADMIN or MANAGER roles. Passwords
are stored with PHP's `password_hash()` and verified with `password_verify()`.

### Database environment variables

The database configuration reads these environment variables:

* `DB_HOST` (default `127.0.0.1`)
* `DB_PORT` (default `3306`)
* `DB_NAME` (default `fitness_tracker_db`)
* `DB_USER` (default `root`)
* `DB_PASSWORD` (default empty for local XAMPP)
* `DB_CHARSET` (default `utf8mb4`)

Set `DB_USER` and `DB_PASSWORD` in the Apache/PHP environment for a deployed
installation. Do not commit real database credentials to source control.

The PHP admin and manager dashboards include user, goal, activity, and
nutrition management, with role-specific restrictions. The PHP reports page
also includes calorie-by-date and workout-distribution charts.

## Prerequisites
*   Apache Tomcat 10.1+
*   MySQL Server 8.0+
*   Java JDK 17+
*   MySQL Connector/J (JDBC Driver)

## Setup Instructions

### 1. Database Configuration
1. Open your MySQL client (e.g., Workbench or CLI).
2. Execute the script in `documentation/DatabaseDesign.md`.
3. Update `src/main/java/com/fitness/util/DBConnection.java` with your MySQL `username` and `password`.

### 2. Project Compilation
Since this is a standard Java Web project:
1. Compile the Java source files in `src/main/java/` and place the `.class` files into `webapp/WEB-INF/classes/`.
2. Add the MySQL JDBC driver JAR to `webapp/WEB-INF/lib/`.

### 3. Deployment on Tomcat
1. Copy the contents of the `webapp` folder to the `webapps/Fitness Challenge Tracker` directory of your Tomcat installation.
2. Start or Restart the Tomcat server.
3. Access the application at: `http://localhost:8080/Fitness Challenge Tracker/`

## Project Structure
*   `documentation/`: Contains all mandatory reports and diagrams.
*   `src/`: Java source code (MVC Architecture).
*   `webapp/`: Web resources (JSP, CSS, WEB-INF).
*   `webapp/views/`: Main JSP pages for the front end.
