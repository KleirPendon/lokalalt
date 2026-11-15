## Laboratory Activity 2 — RBAC

### Project Overview
* **Project Title:** LokalAlt: An Integrated Livelihood Transition and Alternative Skills Registry Platform for Mining Dependent Communities
* **Short Description:** An integrated web platform designed to assist mining-dependent communities in transitioning toward sustainable and legal economic alternatives. It provides a centralized system for registering and managing individuals' skills, available livelihood opportunities, and local training programs, alongside web-based notifications, announcements, and standardized CSV/PDF reporting for administrators and local stakeholders.

### Selected Approach
* **Approach:** Manual Route Middleware (Custom Laravel Middleware utilizing session-based authentication to verify user roles).

### Role-and-Permission Table

| Existing page or action | Admin | Miner |
| :--- | :--- | :--- |
| View user dashboard (`dashboard`) | Allowed | Allowed |
| Register & view personal skills (`registry`) | Allowed | Allowed |
| Browse livelihood opportunities (`opportunities`) | Allowed | Allowed |
| View web alerts & notifications (`notifications`) | Allowed | Allowed |
| Submit contact / support inquiries (`contact`) | Allowed | Allowed |
| Access admin control panel (`admin/dashboard`) | Allowed | Denied |
| View & manage community inquiries (`admin/inquiries`) | Allowed | Denied |
| View system reports & analytics (`admin/reports`) | Allowed | Denied |
| Toggle user roles (`admin/users/{user}/toggle-role`) | Allowed | Denied |

### Middleware Configuration
* **Middleware Class Name(s):** `RoleMiddleware`
* **Route Alias:** `role` (applied as `role:admin`)
* **Protected Routes / Actions:** 
  * `GET /admin/dashboard`
  * `POST /admin/users/{user}/toggle-role`
  * `DELETE /admin/users/{user}`

### Authorization Mechanism
The middleware checks every incoming request before it reaches the controller by verifying the logged-in user's session and looking at their `role` column in the database. If the user's role matches what the route requires, like `admin`, it lets them through to the page. Otherwise, it immediately stops the request and throws a `403 Forbidden` error to block unauthorized access and changes.

### Authorization Mechanism
The middleware intercepts incoming HTTP requests before they reach the controller methods. It checks the currently authenticated user session via Laravel's `Auth` facade and inspects the database `role` column. If the user's role matches the required parameter (e.g., `admin`), the request is allowed to proceed normally. If the role does not match, the middleware halts the request and returns a `403 Forbidden` HTTP response, effectively securing the application against unauthorized access, data modification, and restricted reporting features.

### Evidence Screenshots
1. [Admin Successfully Accesses Restricted Feature](evidence/01-admin-allowed.png)
2. [Other Role Accesses Permitted Feature](evidence/02-other-role-allowed.png)
3. [Other Role Blocked from Admin URL](evidence/03-role-denied.png)
4. [Logged-out User Blocked from Protected URL](evidence/04-guest-blocked.png)
5. [Unauthorized Action Denied (403 Response)](evidence/05-restricted-action-denied.png)

### Reflection
The most challenging part for me was troubleshooting CSRF token verification during console testing and making sure each user role redirected properly. Server-side authorization is necessary because anyone can easily bypass frontend restrictions by editing the page or running custom scripts in their browser. Checking roles directly on the server guarantees that our database and admin features stay completely protected from unauthorized access.