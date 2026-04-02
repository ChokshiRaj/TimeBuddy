<?php
class HomeController extends Controller
{
    public function index()
    {
        $categoryModel = new Category();
        $serviceModel = new Service();

        $data = [
            'categories' => $categoryModel->getMainCategories(),
            'featuredServices' => $serviceModel->getFeaturedServices(6)
        ];

        $this->view('home', $data);
    }

    public function joinAsProvider()
    {
<<<<<<< HEAD
        $userModel = new User();
        $appointmentModel = new Appointment();
        $reviewModel = new Review();

        // Stats for the provider landing page
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'provider' AND status = 'active'");
        $stmt->execute();
        $providerCount = $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments");
        $stmt->execute();
        $appointmentCount = $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT AVG(rating) FROM reviews WHERE status = 'approved'");
        $stmt->execute();
        $avgRating = round($stmt->fetchColumn() ?: 4.8, 1);

        $data = [
            'provider_count' => $providerCount,
            'appointment_count' => $appointmentCount,
            'avg_rating' => $avgRating
        ];

        $this->view('provider_landing', $data);
=======
        // Fetch Real Statistics from the system
        $stats = [];

        // 1. Active Providers
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'provider'");
        $stats['provider_count'] = $stmt->fetchColumn();

        // 2. Total Appointments Booked
        $stmt = $this->db->query("SELECT COUNT(*) FROM appointments");
        $stats['appointment_count'] = $stmt->fetchColumn();

        // 3. Total Revenue Processed
        $stmt = $this->db->query("SELECT SUM(amount) FROM payments WHERE status = 'completed'");
        $stats['total_revenue'] = $stmt->fetchColumn() ?: 0;

        // 4. Average Provider Rating
        $stmt = $this->db->query("SELECT AVG(rating) FROM reviews");
        $stats['avg_rating'] = round($stmt->fetchColumn() ?: 5.0, 1);

        $this->view('provider_landing', $stats);
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
    }

    public function terms()
    {
        $this->view('legal', [
            'title' => 'Terms and Conditions',
            'content' => getSetting('terms_and_conditions')
        ]);
    }

    public function cookies()
    {
        $this->view('legal', [
            'title' => 'Cookie Policy',
            'content' => getSetting('cookie_policy')
        ]);
    }

    public function privacy()
    {
        $this->view('legal', [
            'title' => 'Privacy Policy',
            'content' => getSetting('privacy_policy')
        ]);
    }

    public function about()
    {
        $this->view('about');
    }
    public function searchSuggestions()
    {
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';
        if (strlen($query) < 2) {
            echo json_encode([]);
            exit;
        }

        $categoryModel = new Category();
        $serviceModel = new Service();

        // Search Categories
        $stmt = $this->db->prepare("SELECT id, name as text, 'category' as type FROM categories WHERE name LIKE :q LIMIT 5");
        $stmt->execute(['q' => "%$query%"]);
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Search Services
        $stmt = $this->db->prepare("SELECT id, service_name as text, 'service' as type FROM services WHERE service_name LIKE :q AND status = 'active' LIMIT 5");
        $stmt->execute(['q' => "%$query%"]);
        $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = array_merge($categories, $services);

        header('Content-Type: application/json');
        echo json_encode($results);
        exit;
    }
}