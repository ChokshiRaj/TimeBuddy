# TimeBuddy Customer Role Details

This file documents the customer role and the customer-facing public flow in the current TimeBuddy codebase. It covers discovery, booking, payment, customer account pages, notifications, and support.

## 1. Role Summary

Customers browse providers and services, create bookings, pay deposits or full amounts, manage their profile, view booking history, cancel appointments, and leave reviews.

Primary implementation files:
- Public booking controller: [app/controllers/BookingController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/BookingController.php)
- Customer account controller: [app/controllers/CustomerController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/CustomerController.php)
- Payment controller: [app/controllers/PaymentController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/PaymentController.php)
- Auth controller: [app/controllers/AuthController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/AuthController.php)
- Notification controller: [app/controllers/NotificationController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/NotificationController.php)
- Support controller: [app/controllers/SupportController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/SupportController.php)
- Slug routing and admin guard: [index.php](/c:/xampp/htdocs/TimeBuddy/index.php)

Primary customer and public views:
- [app/views/home.php](/c:/xampp/htdocs/TimeBuddy/app/views/home.php)
- [app/views/booking/browse.php](/c:/xampp/htdocs/TimeBuddy/app/views/booking/browse.php)
- [app/views/booking/service.php](/c:/xampp/htdocs/TimeBuddy/app/views/booking/service.php)
- [app/views/booking/provider.php](/c:/xampp/htdocs/TimeBuddy/app/views/booking/provider.php)
- [app/views/booking/wizard.php](/c:/xampp/htdocs/TimeBuddy/app/views/booking/wizard.php)
- [app/views/booking/success.php](/c:/xampp/htdocs/TimeBuddy/app/views/booking/success.php)
- [app/views/booking/receipt.php](/c:/xampp/htdocs/TimeBuddy/app/views/booking/receipt.php)
- [app/views/customer/profile.php](/c:/xampp/htdocs/TimeBuddy/app/views/customer/profile.php)
- [app/views/customer/bookings.php](/c:/xampp/htdocs/TimeBuddy/app/views/customer/bookings.php)
- [app/views/auth/login.php](/c:/xampp/htdocs/TimeBuddy/app/views/auth/login.php)
- [app/views/auth/register_customer.php](/c:/xampp/htdocs/TimeBuddy/app/views/auth/register_customer.php)
- [app/views/auth/forgot_password.php](/c:/xampp/htdocs/TimeBuddy/app/views/auth/forgot_password.php)
- [app/views/auth/reset_password.php](/c:/xampp/htdocs/TimeBuddy/app/views/auth/reset_password.php)
- [app/views/support/contact.php](/c:/xampp/htdocs/TimeBuddy/app/views/support/contact.php)

## 2. Access and Routing

Customer-only account pages are guarded in `CustomerController::__construct()`.

Customer account guard:
- User must be logged in
- `$_SESSION['role']` must equal `customer`

Public discovery pages remain open:
- `GET /`
- `GET /booking/browse`
- `GET /booking/category/{id}`
- `GET /booking/service/{id}`
- `GET /booking/provider/{id}`

Slug routing:
- Service slug -> active service detail page
- Provider slug -> active provider profile page
- Slugs are resolved in [index.php](/c:/xampp/htdocs/TimeBuddy/index.php) before normal controller dispatch

Login redirects:
- Customer login ends at `/booking/browse`
- Google OAuth creates customer accounts only

## 3. Customer and Public Modules

### 3.1 Home and Discovery

Routes:
- `GET /`
- `GET /home/searchSuggestions`

Controller:
- `HomeController::index()`

Guest or customer can see:
- Featured categories
- Featured services
- Search suggestions
- Public entry points into browse and service detail pages

### 3.2 Browse Services

Routes:
- `GET /booking/browse`
- `GET /booking/category/{categoryId}`

Controller:
- `BookingController::browse()`
- `BookingController::category($id)`

Guest or customer can see:
- Searchable service cards
- Category and mode filtering
- Ratings and availability hints

### 3.3 Service Detail

Route:
- `GET /booking/service/{serviceId}`

Controller:
- `BookingController::service($id)`

Guest or customer can see:
- Service information
- Provider identity
- Price and duration
- Mode label
- Service reviews and stats
- Next available slot preview

From here they can:
- Open provider public profile
- Start booking

### 3.4 Provider Public Profile

Route:
- `GET /booking/provider/{providerUserId}`

Controller:
- `BookingController::provider($id)`

Guest or customer can see:
- Provider profile and business details
- Active services by that provider
- Featured reviews and review stats
- Weekly schedule summary

### 3.5 Booking Wizard

Routes:
- `GET /booking/schedule/{serviceId}`
- `GET /booking/getSlots`
- `POST /booking/confirm`

Controller:
- `schedule($id)`
- `getSlots()`
- `confirm()`

Booking behavior:
- `schedule()` requires login, but the strict customer-role block happens later in `confirm()`
- `getSlots()` applies provider schedule, special dates, lead time, booking window, and conflict checks
- `confirm()` rejects non-customer sessions
- Customer profile fields entered during booking are written back into `users` and `customer_profiles`
- Booking supports one reschedule using `reschedule_id`
- Appointment status becomes:
  - `pending_payment` when advance payment is required
  - `confirmed` when auto-confirm is on and no payment is pending
  - `pending` when provider confirmation is still required

Booking data includes:
- Selected service mode
- Client note
- Home-service address when applicable
- Total amount, advance paid, and remaining amount

### 3.6 Payment Flow

Routes:
- `POST /payment/createOrder`
- `POST /payment/verify`
- `POST /payment/razorpayWebhook`
- `GET /payment/getRefundPreview`

Controller:
- [app/controllers/PaymentController.php](/c:/xampp/htdocs/TimeBuddy/app/controllers/PaymentController.php)

Payment behavior:
- Orders are created for pending appointment payments
- Payment verification uses Razorpay signature validation
- Successful payment updates payment and appointment records
- Appointment becomes `confirmed` or `pending` after payment based on provider auto-confirm
- Notifications are created for both provider and customer
- Invoice email is sent after successful payment

Refund behavior:
- Refund preview uses appointment date, advance payment amount, provider refund policy, and cancellation policy hours
- Provider-triggered cancellation can force a full refund path

### 3.7 Booking Success and Receipt

Routes:
- `GET /booking/success/{appointmentId}`
- `GET /booking/receipt/{appointmentId}`

Controller:
- `success($id)`
- `receipt($id)`

Allowed viewers:
- The booking customer
- The booking provider
- An admin

These pages show:
- Booking summary
- Service and provider details
- Payment state
- Printable receipt or invoice-style output

### 3.8 Customer Profile

Route:
- `GET /customer/profile`
- `POST /customer/profile`

Controller:
- `CustomerController::profile()`

Customer can do:
- Update name, avatar, phone, age, gender, address, city, and pincode
- View total bookings, upcoming bookings, and profile completion

Implementation detail:
- `User::getCustomerProfile()` lazily creates a `customer_profiles` row if one does not yet exist

### 3.9 My Bookings

Routes:
- `GET /customer/bookings`
- `POST /customer/cancelAppointment`
- `POST /customer/addReview`
- `GET /customer/appointmentDetails/{appointmentId}`
- `GET /customer/downloadInvoice/{appointmentId}`
- `GET /customer/getReview/{appointmentId}`

Controller:
- `bookings()`
- `cancelAppointment()`
- `addReview()`
- `appointmentDetails($id)`
- `downloadInvoice($appointmentId)`
- `getReview($appointmentId)`

Customer can do:
- View paginated booking history
- View appointment detail modal data
- Cancel their own booking
- Download their own invoice
- Leave a review for completed appointments
- Fetch existing review data

Cancellation behavior:
- Strict-policy providers block cancellation within 24 hours in `CustomerController::cancelAppointment()`
- Notification and cancellation email are sent after a successful cancellation

### 3.10 Authentication and Password Reset

Routes:
- `GET /auth/login`
- `POST /auth/authenticate`
- `GET /auth/registerCustomer`
- `POST /auth/handleRegister`
- `GET /auth/googleLogin`
- `GET /auth/googleCallback`
- `GET /auth/logout`
- `GET /auth/forgotPassword`
- `POST /auth/processForgotPassword`
- `GET /auth/resetPasswordForm`
- `POST /auth/updateNewPassword`

Auth behavior:
- Standard registration creates active customer accounts
- Google OAuth creates customer accounts only
- Password reset uses token-based email flow

### 3.11 Notifications

Routes:
- `GET /notification/markAllRead`
- `GET /notification/markAllReadAjax`
- `GET /notification/markAsRead/{id}`
- `GET /notification/getCount`
- `GET /notification/getLatest`

These endpoints support the shared header notification UI for logged-in users, including customers.

### 3.12 Support

Routes:
- `GET /support`
- `POST /support/submit`

Behavior:
- Logged-in customers and providers can submit support messages
- Customers are redirected back to `/customer/profile` after successful submission

### 3.13 Automated Reminders

TimeBuddy includes a background **Reminder Engine** to reduce no-shows.

**Reminder Schedule:**
- **24-Hour Reminder**: Sent 1 day before the appointment (if booked > 30 hours in advance).
- **6-Hour Reminder**: Sent as a mid-day nudge (if booked > 8 hours in advance).
- **30-Minute Reminder**: A final "Ready?" alert sent to all confirmed appointments.

**Technicals:**
- Reminders are sent via **Email** using the `MailService`.
- Logic is managed by `app/services/ReminderService.php`.
- Execution is triggered by a cron script: `scripts/run_reminders.php`.

## 4. Role Workflow

Typical customer journey:
1. Customer registers or logs in
2. Customer browses categories, services, or provider pages
3. Customer opens a service and starts booking
4. Booking logic checks schedule, special dates, conflicts, lead time, and payment requirements
5. If deposit is required, payment is completed through Razorpay
6. Customer reviews booking success page and later manages the appointment from `/customer/bookings`
7. After completion, customer can leave a review

## 5. Primary Database Dependencies

Core customer-facing tables:
- `users`
- `customer_profiles`
- `provider_profiles`
- `categories`
- `services`
- `service_modes`
- `appointments`
- `provider_settings`
- `advance_payment_options`
- `payments`
- `reviews`
- `provider_schedules`
- `provider_special_dates`
- `notifications`
- `support_messages`
- `settings`

Fields especially relevant to customer workflows:
- `users.role`, `users.status`, `users.google_id`
- `customer_profiles.mobile_number`, `customer_profiles.address`, `customer_profiles.city`, `customer_profiles.pincode`
- `provider_profiles.slug`
- `services.slug`, `services.service_mode_id`, `services.image_path`, `services.image_path_2`, `services.image_path_3`
- `appointments.status`, `appointments.payment_status`, `appointments.selected_mode_id`, `appointments.advance_paid`, `appointments.remaining_amount`, `appointments.reschedule_count`
- `provider_settings.auto_confirm`, `provider_settings.advance_payment_option_id`, `provider_settings.refund_policy`, `provider_settings.cancellation_policy`
- `payments.status`, `payments.gateway_payment_id`, `payments.refund_amount`

## 6. Known Implementation Notes

- `/booking/schedule/{serviceId}` checks only for login. The stricter customer-role enforcement happens in `POST /booking/confirm`.
- `/booking/success/{appointmentId}` and `/booking/receipt/{appointmentId}` are not customer-only pages; providers and admins may also access them for the same appointment.
- `CustomerController::cancelAppointment()` hard-blocks strict-policy cancellations inside the last 24 hours instead of reading a variable strict threshold from configuration.
- Standard customer registration does not insert a `customer_profiles` row immediately; that row is created lazily when `User::getCustomerProfile()` is first called.
- Google OAuth currently creates customer accounts only, not provider accounts.


http://localhost/TimeBuddy/reminder_checker.php