# 📅 TimeBuddy: The Ultimate Appointment Management Ecosystem

**TimeBuddy** is a high-performance, multi-role appointment scheduling platform designed to bridge the gap between service providers and customers. It replaces manual, error-prone scheduling with a professional, automated digital experience.

---

## 🚀 Core Features

### 👤 Three-Tier Role System
*   **System Administrator**: Global oversight, provider approval queue, financial ledger, and system configuration.
*   **Service Provider**: Custom business slugs, interactive calendar, smart scheduling (breaks/vacations), and deposit-based booking rules.
*   **Customer**: Intuitive 5-step booking wizard, discovery engine (filters by category/location), and personal dashboard.

### 🛠️ Technical Highlights
*   **Automated Reminders**: Built-in daemon engine for 24h, 6h, and 30m alerts.
*   **Secure Payments**: Full Razorpay integration with support for partial deposits and refunds.
*   **MEMS Architecture**: Custom MVC structure for high scalability and clean code management.
*   **PWA Ready**: Mobile-friendly manifest and service worker support.

---

## 💻 Tech Stack

*   **Backend**: PHP (Custom MVC)
*   **Database**: MySQL (Relational Schema)
*   **Frontend**: HTML5, CSS3 (Vanilla + Inter Font), JavaScript, jQuery, Bootstrap 3.3.7
*   **APIs**: Razorpay (Payments), Google OAuth (Login), Google Maps (Location), PHPMailer (Emails)

---

## 🛠️ Installation & Setup

1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/ChokshiRaj/TimeBuddy.git
    ```
2.  **Database Setup**:
    *   Import `Database.sql` into your local MySQL server (XAMPP/WAMP).
    *   (Optional) Import `MockData.sql` for testing.
3.  **Configuration**:
    *   Rename `app/config/Database.php.example` to `Database.php`.
    *   Update your database credentials and API keys in the config files.
4.  **Run Dependencies**:
    ```bash
    composer install
    ```
5.  **Start Reminder Engine**:
    Run `start_daemon.bat` to keep the automated reminders running in the background.

---

## 📄 Documentation Links
*   [Module & QC Reference](TimeBuddy_Module_List_for_QC.md)
*   [Admin Workflow Details](adminDetails.md)
*   [Provider Specifications](SPDetails.md)
*   [Customer Journey](customerDetails.md)

---

## ⚖️ License & Credits
Developed by **Chokshi Raj**. All rights reserved. 
Inspired by the mission to professionalize the service economy.
