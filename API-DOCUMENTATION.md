# Nexora authenticated API
Base: `http://YOUR-LAN-IP:8000/api` (local demo only; use HTTPS for production). Send Accept: application/json and Content-Type: application/json. Except login, send Authorization: Bearer TOKEN.

| Method | Path | Body | Success |
|---|---|---|---|
| POST | /login | email, password | 200 token, user |
| POST | /logout | none | 200 message |
| GET | /members | none | 200 array |
| GET | /members/{id} | none | 200 object |
| POST | /members | member JSON | 201 object |
| PUT | /members/{id} | member JSON | 200 object |
| DELETE | /members/{id} | none | 200 message |

Example member body: `{"fullname":"Demo Member","age":20,"email":"demo@example.com","course":"BSIT","role":"Member","bio":"Demo"}`. Optional social URLs: facebook_url, github_url, linkedin_url. Response includes id, supplied fields, photo_url and timestamps. Photos remain managed on web. Invalid credentials or missing token: 401; validation: 422 with message and errors; missing member: 404. All existing Laravel users have the same member management permissions, matching the existing web routes. Native token stored in SecureStore; web preview session is memory-only. Offline cache is read-only; writes require network. Logout requires network to revoke token. Do not expose local HTTP server to internet.
