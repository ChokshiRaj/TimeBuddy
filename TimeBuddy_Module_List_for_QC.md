# TimeBuddy: Detailed Module, Role & Field List (Test Case Reference)

This document provides a comprehensive breakdown of the TimeBuddy platform's architecture to support the development of detailed test cases.

---

## 1. Role Definitions & Access Levels

| Role | Key Permissions | Access Guard |
| :--- | :--- | :--- |
| **System Administrator** | Approval queue, global settings, platform-wide analytics, category CRUD, manual refunds. | `$_SESSION['role'] === 'admin'` |
| **Service Provider** | Profile management, service catalog, weekly schedule, booking management, provider-side analytics. | `$_SESSION['role'] === 'provider'` |
| **Customer** | Searching/browsing, booking wizard, personal history, review submission, invoice downloads. | `$_SESSION['role'] === 'customer'` |

---

## 2. Module: Authentication & User Management

### A. Customer Registration/Login
*   **Fields**: `full_name`, `email`, `password`, `confirm_password`.
*   **Social**: Google OAuth Integration.
*   **Validation**: Email uniqueness, password strength, matching passwords.

### B. Provider Registration (Pending State)
*   **Fields**: `full_name`, `email`, `password`, `business_name`, `category_id`, `address`.
*   **Flow**: Registration -> Status: `pending` -> Redirect to "Awaiting Approval" page.

### C. Admin User Directory
*   **Fields**: `user_id`, `name`, `email`, `role`, `status` (active/suspended).
*   **Actions**: Toggle Status, Delete User.

---

## 3. Module: System Administrator Dashboard

### A. Provider Approval Queue
*   **Fields**: `provider_id`, `business_name`, `owner_name`, `category`, `registration_date`.
*   **Actions**: 
    *   Approve (Status -> Active, triggers Onboarding).
    *   Reject (Requires `rejection_reason`).
    *   Suspend/Reactivate.

### B. Catalog Management (Categories & Modes)
*   **Category Fields**: `name`, `icon` (FontAwesome classes), `is_featured` (toggle).
*   **Service Mode Fields**: `name`, `icon`, `description`.

### C. Financial Control & Reports
*   **Reports**: Revenue (Daily/Monthly), Provider Performance, Refund Logs.
*   **Payment Ledger**: `transaction_id`, `order_id`, `amount`, `status`, `refund_amount`.

### D. Global System Settings
*   **Fields**: `site_name`, `contact_email`, `smtp_host`, `smtp_port`, `google_maps_api_key`, `razorpay_key_id`, `maintenance_mode` (0/1).

---

## 4. Module: Provider "Business Launchpad" (Onboarding)

### A. Step 1: Identity & Profile
*   **Fields**: `business_name`, `avatar`, `phone_number`, `full_address`, `description` (bio), `years_experience`, `latitude`, `longitude`.
*   **Social**: `website_link`, `facebook_link`, `instagram_link`.

### B. Step 2: Operations & Payments
*   **Fields**: 
    *   `razorpay_key_id`, `razorpay_key_secret` (Merchant credentials).
    *   `advance_payment_option_id` (No Advance, 50% Deposit, Full Payment, etc.).
    *   `refund_policy` (Text editor).
    *   `cancellation_policy_hours` (e.g., 24h, 48h).

### C. Step 3: Availability (Weekly Schedule)
*   **Fields (Repeating for days Mon-Sun)**: `day_of_week`, `is_working` (boolean), `start_time`, `end_time`, `break_start`, `break_end`.
*   **Special Dates**: `date`, `note`, `type` (off/custom hours).

---

## 5. Module: Service Management (Provider)

*   **Fields**: 
    *   `service_name`, `price`, `duration` (minutes), `buffer_time` (minutes).
    *   `service_mode_id` (Online, On-Site, Home Visit).
    *   `instructions` (Pre-appointment guide).
    *   `images` (Up to 3 JPG/PNG uploads).
*   **Actions**: Add/Edit/Delete, Toggle Status (Active/Inactive).

---

## 6. Module: Customer Booking Wizard

### A. Selection (Public)
*   **Inputs**: Category Filter, Location Search, Service Mode Filter.
*   **Output**: Service cards with ratings and "Next Available" preview.

### B. Scheduling (Wizard Flow)
1.  **Date Selection**: Calendar view (only available dates enabled).
2.  **Slot Selection**: Time slots generated based on provider schedule - conflicts - lead time.
3.  **Mode/Policy**: Selection of appointment mode (if multiple available) and acceptance of provider terms.
4.  **Payment**: Razorpay Checkout popup (if advance payment required).

### C. Post-Booking
*   **Fields**: `appointment_id`, `status` (`pending`, `confirmed`, `completed`, `cancelled`).
*   **Actions**: Reschedule (limit: 1), Cancel (subject to policy), Download Invoice (PDF).

---

## 7. Module: CRM & Feedback

### A. Reviews & Testimonials
*   **Fields**: `rating` (1-5), `review_text`, `created_at`.
*   **Provider Actions**: Mark as "Featured" for public profile display.

### B. Client Notes (Provider Only)
*   **Fields**: `customer_id`, `provider_id`, `note_content` (Private internal log).

---

## 8. Module: Notification & Reminder System

*   **Trigger Points**: 
    *   Booking Confirmation (Email + Web Notification).
    *   Cancellation (Email).
    *   Reminders (24h, 6h, 30m via Cron).
*   **Fields**: `subject`, `message`, `is_read`, `created_at`.

---

## Test Case Data Patterns (Fields for Input)

| Entity | String Fields | Numeric/Enum Fields | Date/Time Fields |
| :--- | :--- | :--- | :--- |
| **Provider** | `business_name`, `slug`, `address` | `years_experience`, `category_id` | `start_time`, `end_time` |
| **Service** | `service_name`, `slug` | `price`, `duration`, `buffer_time` | `created_at` |
| **Appointment**| `client_note`, `location` | `status`, `advance_paid` | `appointment_date`, `time_slot` |
| **User** | `full_name`, `email` | `role`, `status` (0/1) | `last_login` |
