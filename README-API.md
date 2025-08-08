# Portfolio API Documentation

## Table of Contents
- [Base URL](#base-url)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Error Handling](#error-handling)
- [Endpoints](#endpoints)
  - [Skills](#skills)
  - [Technologies](#technologies)
- [Caching](#caching)
- [Rate Limiting](#rate-limiting)
- [Environment Variables](#environment-variables)

## Base URL
```
https://api.yourdomain.com/v1
```

## Authentication
This API uses Laravel Sanctum for authentication. Include the following headers in your requests:

```
Authorization: Bearer {your_api_token}
Accept: application/json
```

## Response Format
All API responses follow a consistent JSON format:

### Success Response
```json
{
  "status": "success",
  "message": "Operation completed successfully",
  "data": {}
}
```

### Error Response
```json
{
  "status": "error",
  "message": "Error description",
  "code": "error_code"
}
```

## Error Handling

| Status Code | Description |
|-------------|-------------|
| 400 | Bad Request - Invalid request format |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource not found |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Internal Server Error - Something went wrong |

## Endpoints

### Skills

#### Get All Skills
```http
GET /api/skills
```

**Response**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Backend Development",
      "image_url": "https://example.com/images/backend.png"
    }
  ]
}
```

#### Get Skills with Technologies
```http
GET /api/skills/with-techs
```

**Response**
```json
{
  "status": "success",
  "data": [
    {
      "skill_id": 1,
      "skill_name": "Backend Development",
      "techs": [
        {
          "id": 1,
          "name": "Laravel",
          "skill_id": 1
        }
      ]
    }
  ]
}
```

#### Create Skill
```http
POST /api/skills
```

**Request Body**
```json
{
  "name": "Frontend Development",
  "image_url": "https://example.com/images/frontend.png"
}
```

**Response**
```json
{
  "status": "success",
  "message": "Skill created successfully",
  "data": {
    "id": 2,
    "name": "Frontend Development",
    "image_url": "https://example.com/images/frontend.png"
  }
}
```

### Technologies

#### Get All Technologies
```http
GET /api/techs
```

**Response**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Laravel",
      "skill_id": 1,
      "image_url": "https://example.com/images/laravel.png"
    }
  ]
}
```

#### Create Technology
```http
POST /api/techs
```

**Request Body**
```json
{
  "name": "React",
  "skill_id": 2,
  "image_url": "https://example.com/images/react.png"
}
```

**Response**
```json
{
  "status": "success",
  "message": "Tech created successfully",
  "data": {
    "id": 2,
    "name": "React",
    "skill_id": 2,
    "image_url": "https://example.com/images/react.png"
  }
}
```

## Caching
- All GET endpoints are cached for better performance
- Cache duration: 60 minutes (configurable via `CACHE_SKILLS_TTL` and `CACHE_TECHS_TTL`)
- Cache is automatically invalidated on create/update/delete operations

## Rate Limiting
- 60 requests per minute per IP address
- 1000 requests per hour per authenticated user

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `APP_ENV` | Application environment | `production` |
| `APP_DEBUG` | Debug mode | `false` |
| `CACHE_DRIVER` | Cache driver | `file` |
| `CACHE_SKILLS_TTL` | Skills cache TTL in minutes | `60` |
| `CACHE_TECHS_TTL` | Technologies cache TTL in minutes | `60` |
| `DB_CONNECTION` | Database connection | `mysql` |
