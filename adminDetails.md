# TimeBuddy Admin Role Details

This file documents the admin role as it is currently implemented in the TimeBuddy codebase. It focuses on real routes, access rules, actions, and database dependencies instead of planned features.

## 1. Role Summary

Admins manage platform operations across provider approval, user management, services, payments, advance-payment rules, site settings, reports, and support inbox review.

Primary implementation files:
- Controller: [app/controllers/AdminController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/AdminController.php)
- Related controller: [app/controllers/SupportController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/SupportController.php)
- Main route guard: [index.php](/c:/xampp/htdocs/TimeBuddy/index.php)
- Navigation: [app/views/partials/header.php](/c:/xampp/htdocs/TimeBuddy/app/views/partials/header.php)

Primary admin views:
- [app/views/admin/dashboard.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/dashboard.php)
- [app/views/admin/categories.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/categories.php)
- [app/views/admin/providers.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/providers.php)
- [app/views/admin/provider_profile.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/provider_profile.php)
- [app/views/admin/users.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/users.php)
- [app/views/admin/customer_profile.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/customer_profile.php)
- [app/views/admin/services.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/services.php)
- [app/views/admin/payments.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/payments.php)
- [app/views/admin/advance_payment_options.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/advance_payment_options.php)
- [app/views/admin/settings.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/settings.php)
- [app/views/admin/support_messages.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/support_messages.php)
- [app/views/admin/support_message_detail.php](/c:/xampp/htdocs/TimeBuddy/app/views/admin/support_message_detail.php)

## 2. Access and Routing

- Admin access is centrally enforced in [index.php](/c:/xampp/htdocs/TimeBuddy/index.php), not in an `AdminController::__construct()` method.
- Any route starting with `/admin` redirects non-admin users to `/auth/login`.
- During maintenance mode, admins bypass the maintenance screen while non-admin users are blocked.
- The application also supports slug-based public routes for active services and active providers before normal controller dispatch.

Relevant route behavior:
- `/admin/*` requires `$_SESSION['role'] === 'admin'`
- `/support/admin`, `/support/viewMessage/{id}`, and `/support/reply` also require admin role checks inside `SupportController`

## 3. Admin Modules

### 3.1 Dashboard

Route:
- `GET /admin/dashboard`

Controller:
- `AdminController::dashboard()`

Admin can see:
- Platform totals from `User::getStats()`
- Pending provider applications from `User::getPendingProviders()`
- Booking/category analytics from `User::getBookingAnalytics()`

Admin can do:
- Approve provider: `POST /admin/approveProvider`
- Reject provider with reason: `POST /admin/rejectProvider`
- Open provider list or provider detail pages from dashboard actions

### 3.2 Categories and Service Modes

Route:
- `GET /admin/categories`

Controller:
- `AdminController::categories()`

Admin can do:
- Add category: `POST /admin/addCategory`
- Update category: `POST /admin/updateCategory`
- Delete category: `POST /admin/deleteCategory`
- Toggle featured category: `POST /admin/toggleFeaturedCategory`
- Add service mode: `POST /admin/addServiceMode`
- Update service mode: `POST /admin/updateServiceMode`
- Delete service mode: `POST /admin/deleteServiceMode`

Data loaded:
- All categories
- All service modes

### 3.3 Provider Directory and Approval Queue

Routes:
- `GET /admin/providers`
- `GET /admin/providerProfile/{providerUserId}`
- `GET /admin/getProviderFullDetails/{providerUserId}`

Controller methods:
- `providers()`
- `providerProfile($id)`
- `getProviderFullDetails($id)`

Admin can see:
- Active providers
- Suspended providers
- Provider category and contact metadata
- Provider services, settings, schedule, reviews, payments, and performance data

Admin can do:
- Approve provider: `POST /admin/approveProvider`
- Suspend provider: `POST /admin/suspendProvider`
- Reactivate provider: `POST /admin/reactivateProvider`
- Reject provider: `POST /admin/rejectProvider`

### 3.4 User Directory and Customer Detail

Routes:
- `GET /admin/users`
- `GET /admin/customerProfile/{userId}`

Controller methods:
- `users()`
- `customerProfile($id)`

Admin can do:
- Suspend/reactivate a non-admin user: `POST /admin/toggleUserStatus`
- Delete a non-admin user: `POST /admin/deleteUser`

Customer profile page includes:
- Identity and contact data
- Lifetime spend and booking counts
- Booking success/cancel stats
- Favorite provider lookup
- Paginated booking history

Implementation note:
- `customerProfile()` contains a stale `guest` branch and redirects provider records to `/admin/providerProfile/{id}`.

### 3.5 Payments and Refunds

Routes:
- `GET /admin/payments`
- `GET /admin/exportPayments`
- `GET /admin/refund/{paymentId}`
- `GET /admin/downloadInvoice/{appointmentId}`

Controller methods:
- `payments()`
- `exportPayments()`
- `refund($id)`
- `downloadInvoice($appointmentId)`

Admin can see:
- Filtered ledger of payments
- Revenue, refund, and transaction summary values
- Customer/provider/service joins for each payment row

Admin can do:
- Export payment ledger as CSV
- Trigger refunds
- Download appointment invoices

### 3.6 Service Catalog Oversight

Route:
- `GET /admin/services`

Controller:
- `AdminController::services()`

Admin can see:
- All services with category, provider, booking counts, and average rating
- Service analytics from `Service::getServiceAnalytics()`
- Search and filter controls

Admin can do:
- Toggle featured status: `GET /admin/toggleFeaturedService/{id}`
- Update service status: `GET /admin/updateServiceStatus/{id}/{status}`

### 3.7 Advance Payment Rules

Route:
- `GET /admin/advancePaymentOptions`

Controller:
- `AdminController::advancePaymentOptions()`

Admin can see:
- All advance-payment options
- Active-provider clusters by refund policy

Admin can do:
- Add option: `POST /admin/addAdvancePaymentOption`
- Update option: `POST /admin/updateAdvancePaymentOption`
- Delete option: `GET /admin/deleteAdvancePaymentOption/{id}`

### 3.8 Global Settings

Routes:
- `GET /admin/settings`
- `POST /admin/updateSettings`

Admin can manage settings stored in the `settings` table, including:
- Site branding values
- Contact values
- SMTP values
- Google OAuth values
- Google Maps API key
- Platform-level Razorpay values
- Maintenance mode and timezone

### 3.9 Reports

Routes:
- `GET /admin/downloadReport/{type}`
- `GET /admin/downloadReportLegacy/{type}`

Supported modern report types:
- `revenue`
- `performance`
- `refunds`

Supported legacy report types:
- `overview`
- `providers`
- `bookings`
- `users`
- `services`

### 3.10 Support Inbox

Routes:
- `GET /support/admin`
- `GET /support/viewMessage/{id}`
- `POST /support/reply`

Admin can do:
- Read all support tickets
- Mark a message as read by opening it
- Reply by email

## 4. Role-Specific Workflow

Provider moderation lifecycle handled by admin:
- New provider registration creates a `users` record with `role = provider` and `status = pending`
- Admin approves provider to `active`. **Note:** After approval, the provider enters the *Business Launchpad* (onboarding) phase.
- Admin can later move provider to `suspended`
- Admin can reactivate suspended providers
- Admin can reject applications with a rejection reason

Operational ownership:
- Admin does not create bookings directly
- Admin oversees the system through review, filtering, refunds, approvals, settings, and reports

## 5. Primary Database Dependencies

Core tables used by the admin role:
- `users`
- `provider_profiles`
- `customer_profiles`
- `categories`
- `service_modes`
- `services`
- `appointments`
- `payments`
- `provider_settings`
- `advance_payment_options`
- `reviews`
- `notifications`
- `support_messages`
- `settings`

Fields especially relevant to admin workflows:
- `users.role`, `users.status`
- `provider_profiles.slug`, `provider_profiles.rejection_reason`
- `services.slug`, `services.status`, `services.is_featured`
- `appointments.status`, `appointments.payment_status`, `appointments.cancelled_by`
- `payments.status`, `payments.refund_amount`, `payments.transaction_id`
- `provider_settings.refund_policy`, `provider_settings.advance_payment_option_id`

## 6. Known Implementation Notes

- Admin access is protected in [index.php](/c:/xampp/htdocs/TimeBuddy/index.php), so documentation should not claim that `AdminController` itself performs the initial role guard.
- The admin service-mode CRUD writes a `description` field, but the current base [Database.sql](/c:/xampp/htdocs/TimeBuddy/Database.sql) definition for `service_modes` only shows `id`, `name`, and `icon`. The schema must be aligned if that field is used in production.
- `customerProfile()` still checks for a `guest` role even though the base `users.role` enum currently defines only `admin`, `provider`, and `customer`.
