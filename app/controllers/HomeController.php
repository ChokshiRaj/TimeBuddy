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
        $this->view('provider_landing');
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