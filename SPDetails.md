# TimeBuddy Provider Role Details

This file documents the service-provider role as it is currently implemented in TimeBuddy, including status-based access control, provider pages, routes, actions, and database dependencies.

## 1. Role Summary

Providers manage their business presence, services, bookings, availability, policies, client notes, reviews, analytics, and provider-side reports.

Primary implementation files:
- Controller: [app/controllers/ProviderController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/ProviderController.php)
- Login and status redirects: [app/controllers/AuthController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/AuthController.php)
- Public slug routing: [index.php](/c:/xampp/htdocs/TimeBuddy/index.php)
- Provider settings model: [app/models/ProviderSetting.php](/c:/xampp/htdocs/TimeBuddy/app/models/ProviderSetting.php)

Primary provider views:
- [app/views/provider/dashboard.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/dashboard.php)
- [app/views/provider/calendar.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/calendar.php)
- [app/views/provider/analytics.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/analytics.php)
- [app/views/provider/manage_services.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/manage_services.php)
- [app/views/provider/add_service.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/add_service.php)
- [app/views/provider/edit_service.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/edit_service.php)
- [app/views/provider/profile.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/profile.php)
- [app/views/provider/my_schedule.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/my_schedule.php)
- [app/views/provider/reviews.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/reviews.php)
- [app/views/provider/settings.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/settings.php)
- [app/views/provider/clients.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/clients.php)
- [app/views/provider/client_profile.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/client_profile.php)
- [app/views/provider/view_appointment.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/view_appointment.php)
- [app/views/provider/resubmit.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/resubmit.php)
- [app/views/provider/awaiting_approval.php](/c:/xampp/htdocs/TimeBuddy/app/views/provider/awaiting_approval.php)

## 2. Access and Status Flow

Provider access is enforced in `ProviderController::__construct()`.

Base guard:
- Provider must be logged in
- `$_SESSION['role']` must equal `provider`

Status-based restrictions:
- `active`: full provider module access
- `suspended`: only `profile`, `updateProfile`, and logout are allowed
- `rejected`: only `resubmit`, `handleResubmit`, and logout are allowed
- `pending`: only `awaitingApproval` and logout are allowed

Login redirect behavior in `AuthController::redirectUser()`:
- Suspended provider -> `/provider/profile`
- Rejected provider -> `/provider/resubmit`
- Pending provider -> `/provider/awaitingApproval`
- Active provider -> `/provider/calendar`

Public visibility:
- Provider slugs are generated from `business_name`
- Public slug routes only resolve active providers

## 3. Provider Modules

### 3.1 Dashboard

Route:
- `GET /provider/dashboard`

Controller:
- `ProviderController::dashboard()`

Provider can see:
- Provider stats
- Upcoming appointments
- Service count and service list
- Refund totals
- Status distribution
- Top services
- Capacity estimate
- Monthly earnings trend
- Paginated payment history

Provider can do:
- Trigger refund from dashboard context: `GET /provider/refund/{paymentId}`

### 3.2 Calendar and Appointment Management

Routes:
- `GET /provider/calendar`
- `GET /provider/getCalendarEvents`
- `POST /provider/updateAppointmentStatus`
- `GET /provider/viewAppointment/{appointmentId}`

Provider can do:
- View appointments in calendar format
- Filter appointments by category, service, and status
- Confirm, complete, or cancel appointments
- Supply cancellation reasons when the provider cancels
- Review payment state derived from the latest payment record

Implementation details:
- Event colors are based on appointment status
- Provider-side appointment detail recalculates payment state from `payments`

### 3.3 Analytics and Reports

Routes:
- `GET /provider/analytics`
- `GET /provider/downloadReport/{type}`
- `GET /provider/downloadReportLegacy/{type}`

Supported provider report types:
- `earnings`
- `appointments`
- `refunds`
- `performance`

Analytics data includes:
- Revenue analysis
- Service-level stats
- Refund totals
- Cancellation rate
- Completion rate
- Average rating and review count
- Top clients
- Peak hours
- Day-of-week distribution
- Status distribution

### 3.4 Service Management

Routes:
- `GET /provider/services`
- `GET /provider/addService`
- `POST /provider/storeService`
- `GET /provider/editService/{id}`
- `POST /provider/updateService`
- `GET /provider/toggleServiceStatus/{id}`
- `GET /provider/deleteService/{id}`

Provider can do:
- Create services in their own category
- Assign a service mode
- Set price, duration, buffer, phone, location, and instructions
- Upload up to three service images
- Activate or deactivate services
- Edit and delete their own services only

Implementation details:
- Service mode choices come from `service_modes`
- Service slugs are generated automatically
- Public service slugs only resolve active services

### 3.5 Business Profile

Routes:
- `GET /provider/profile`
- `POST /provider/updateProfile`

Provider can update:
- Full name and avatar
- Business name
- Shareable business slug
- Phone number
- Address
- Service description
- Years of experience
- Social links
- Website link
- Latitude and longitude

Profile behavior:
- Business slug is regenerated from `business_name` during profile updates
- Suspended providers are still allowed to access and update this page

### 3.6 Availability and Scheduling

Routes:
- `GET /provider/mySchedule`
- `POST /provider/saveSchedule`
- `POST /provider/addSpecialDate`
- `POST /provider/addVacationPeriod`
- `GET /provider/deleteSpecialDate/{id}`

Provider can do:
- Set weekly working hours
- Define break times
- Add date-specific overrides
- Add vacation ranges
- Remove special-date exceptions

Schedule data used by booking:
- Weekly schedule from `provider_schedules`
- Overrides from `provider_special_dates`

### 3.7 Reviews and Testimonials

Routes:
- `GET /provider/reviews`
- `GET /provider/toggleFeaturedReview/{reviewId}`

Provider can do:
- View all provider reviews
- Filter by service
- View provider review stats
- Mark reviews as featured for testimonial display

### 3.8 Business Settings

Routes:
- `GET /provider/settings`
- `POST /provider/updateSettings`

Provider can configure:
- Auto-confirm behavior
- Minimum lead time
- Booking window
- Cancellation-policy hours
- Advance-payment option
- Refund policy
- Terms and conditions
- Privacy policy
- Provider payment credentials used by payment code

### 3.9 Client Directory and Notes

Routes:
- `GET /provider/clients`
- `GET /provider/clientProfile/{customerId}`
- `POST /provider/addClientNote/{customerId}`
- `GET /provider/deleteClientNote/{noteId}/{customerId}`

Provider can do:
- View repeat clients
- Open client profile pages
- Add private provider notes
- Delete notes they created

### 3.10 Rejected and Pending Provider States

Routes:
- `GET /provider/resubmit`
- `POST /provider/handleResubmit`
- `GET /provider/awaitingApproval`

Rejected-provider behavior:
- Provider sees rejection reason
- Provider can update business information and resubmit
- Resubmission resets the account back to pending

Pending-provider behavior:
- Provider can access only the waiting page until admin approval

### 3.11 Business Launchpad (Onboarding)

Route:
- `GET /provider/dashboard` (Redirects to Launchpad if not onboarded)
- `POST /provider/launchBusiness`

Features:
- **Progress Tracking**: Providers see a real-time completion percentage (0-100%) based on Identity, Operations, and Availability.
- **Onboarding HUD**: A sticky progression bar visible on sub-pages (Profile, Settings, Schedule) until 100% completion.
- **Launch Constraint**: Providers can navigate sub-pages to complete setup but cannot access the full analytics dashboard until they "Launch."
- **Launch Button**: Becomes active only when all 3 major steps (Identity, Operations, Availability) are confirmed complete.

Onboarding Requirements:
- **Identity**: Phone, Address, and Years of Experience must be set in `provider_profiles`.
- **Operations**: Razorpay Key ID and Secret must be configured in `provider_settings`.
- **Availability**: At least one schedule entry must exist in `provider_schedules`.

## 4. Role Workflow

Provider lifecycle:
1. Provider registers through `AuthController::handleRegister()`
2. `User::register()` stores the user as `role = provider` and `status = pending`
3. `provider_profiles` record is created with business information and slug
4. Admin approves, rejects, suspends, or reactivates the provider
5. **Onboarding Phase**: Approved providers enter the *Business Launchpad*. They must complete Identity, Operations, and Availability setup.
6. **Business Launch**: Once 100% ready, the provider clicks "Launch My Business Profile." This sets `is_onboarded = 1`.
7. **Full Operation**: The provider gains access to the full analytics dashboard and their services become publicly bookable. Managing services, schedule, settings, and bookings continues as normal.

Booking-side participation:
- Provider does not create customer bookings directly
- Provider receives booking notifications and updates appointment status
- Provider-triggered cancellations can route through refund logic

## 5. Primary Database Dependencies

Core provider tables:
- `users`
- `provider_profiles`
- `categories`
- `services`
- `service_modes`
- `appointments`
- `payments`
- `provider_settings`
- `provider_schedules`
- `provider_special_dates`
- `reviews`
- `provider_client_notes`
- `notifications`

Fields especially relevant to provider workflows:
- `users.status`
- `provider_profiles.slug`, `provider_profiles.rejection_reason`, `provider_profiles.is_onboarded`
- `services.slug`, `services.service_mode_id`, `services.image_path`, `services.image_path_2`, `services.image_path_3`
- `appointments.status`, `appointments.selected_mode_id`, `appointments.reschedule_count`, `appointments.advance_paid`, `appointments.remaining_amount`
- `provider_settings.auto_confirm`, `provider_settings.advance_payment_option_id`, `provider_settings.refund_policy`
- `provider_schedules.break_start`, `provider_schedules.break_end`

## 6. Known Implementation Notes

- `ProviderSetting::update()` writes `razorpay_key_id`, `razorpay_key_secret`, and `razorpay_webhook_secret` into `provider_settings`, but those provider-level columns are not shown in the current base [Database.sql](/c:/xampp/htdocs/TimeBuddy/Database.sql). The database schema must be aligned before relying on provider-specific payment credentials.
- Provider status is tracked in `users.status` and also written into `provider_profiles.status` during reject/resubmit flows.
- Public provider slugs resolve only for active providers because `User::getProviderBySlug()` filters on `u.status = 'active'`.
