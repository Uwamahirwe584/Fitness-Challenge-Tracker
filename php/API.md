# Fitness Challenge Tracker REST API

Base URL:

`http://localhost/Fitness%20Challenge%20Tracker/php`

Health check:

`http://localhost/Fitness%20Challenge%20Tracker/php/api/health`

Swagger UI:

`http://localhost/Fitness%20Challenge%20Tracker/php/docs/`

OpenAPI specification:

`http://localhost/Fitness%20Challenge%20Tracker/php/openapi.yaml`

## Testing with Swagger UI

Swagger UI is installed locally in `php/node_modules`. To install it on
another machine:

```powershell
cd "C:\xampp\htdocs\Fitness Challenge Tracker\php"
npm.cmd install
npm.cmd run build
npm.cmd test
```

1. Open the Swagger UI URL above.
2. Expand `POST /api/auth/login`.
3. Click **Try it out**. In the request body, choose the **manager** example
   to test the manager account:

   ```json
   {
     "username": "manager",
     "password": "manager123"
   }
   ```

   The login request also provides `user` and `admin` examples.
4. Click **Execute**.
5. Swagger automatically copies the returned `access_token` into the bearer
   authorization for the page.
6. Expand any protected endpoint, click **Try it out**, enter parameters/body,
   and click **Execute**.
7. Review the generated **Curl**, **Request URL**, response status, headers,
   and response body shown by Swagger.

The authorization is kept in browser storage because Swagger persistence is
enabled. To test another account, log in again or click **Authorize** and
replace the token.

## Authentication

The API uses signed bearer tokens. Login with JSON:

```http
POST /api/auth/login
Content-Type: application/json

{"username":"johndoe","password":"user123"}
```

Successful response:

```json
{
  "data": {
    "access_token": "<signed-token>",
    "token_type": "Bearer",
    "expires_in": 3600,
    "user": {
      "user_id": 2,
      "username": "johndoe",
      "role": "USER"
    }
  },
  "message": "Authenticated successfully."
}
```

Send the token on protected endpoints:

```http
Authorization: Bearer <signed-token>
```

## Deployment

The production-ready local deployment is configured by `php/.env`.
The database can be created and initialized with:

```text
php scripts/deploy.php
```

The deployment script:

- validates the production configuration
- creates the configured database when it does not exist
- imports `fitness_tracker_db.sql` only when the database is empty
- verifies the required tables
- prints the API base URL and environment

The public health endpoint is:

`http://localhost/Fitness%20Challenge%20Tracker/php/api/health`

## Endpoint summary

| Method | URL | Access | Purpose |
|---|---|---|---|
| POST | `/api/auth/login` | Public | Authenticate |
| POST | `/api/auth/register` | Public | Create USER account |
| GET | `/api/users/me` | Authenticated | Current profile |
| GET | `/api/users` | ADMIN | List users |
| POST | `/api/users` | ADMIN | Create user |
| GET/PUT/PATCH/DELETE | `/api/users/{id}` | ADMIN | Manage user |
| GET/POST | `/api/activities` | Authenticated | List/create own activities |
| GET/PUT/PATCH/DELETE | `/api/activities/{id}` | Authenticated | Manage own activity |
| GET/POST | `/api/goals` | Authenticated | List/create own goals |
| GET/PUT/PATCH/DELETE | `/api/goals/{id}` | Authenticated | Manage own goal |
| GET/POST | `/api/nutrition` | Authenticated | List/create own nutrition |
| GET/PUT/PATCH/DELETE | `/api/nutrition/{id}` | Authenticated | Manage own nutrition |

`ADMIN` and `MANAGER` can access all users' records. Add `?user_id=<id>` to a
collection GET or include `user_id` in a create request. `USER` is restricted
to records owned by the authenticated account.

## Create activity example

```http
POST /api/activities
Authorization: Bearer <signed-token>
Content-Type: application/json

{
  "activity_type": "Running",
  "duration_minutes": 30,
  "calories_burned": 300,
  "activity_date": "2026-12-16"
}
```

Response (`201 Created`):

```json
{
  "data": {
    "record": {
      "activity_id": 20,
      "user_id": 2,
      "activity_type": "Running",
      "duration_minutes": 30,
      "calories_burned": 300,
      "activity_date": "2026-12-16"
    }
  },
  "message": "Record created."
}
```

## Status codes

- `200 OK` - read/update succeeded
- `201 Created` - create succeeded
- `204 No Content` - delete succeeded
- `400 Bad Request` - malformed JSON
- `401 Unauthorized` - missing, invalid, or expired token
- `403 Forbidden` - authenticated role cannot perform the action
- `404 Not Found` - resource or record does not exist
- `409 Conflict` - duplicate username/email
- `415 Unsupported Media Type` - request is not `application/json`
- `422 Unprocessable Entity` - validation failed
- `500 Internal Server Error` - unexpected server error

Error response structure:

```json
{
  "error": {
    "code": "validation_failed",
    "message": "One or more fields are invalid.",
    "details": {
      "activity_date": "A valid YYYY-MM-DD date is required."
    }
  }
}
```

## Environment configuration

Copy `php/.env.example` to `php/.env` and set a strong random `API_SECRET`.
The `.env` file is ignored by Git. Never commit the real secret.

```text
API_SECRET=<long-random-secret>
API_TOKEN_TTL=3600
API_ISSUER=fitness-challenge-tracker
API_ALLOWED_ORIGIN=
```

Database values are also loaded from environment variables or `php/.env`.
