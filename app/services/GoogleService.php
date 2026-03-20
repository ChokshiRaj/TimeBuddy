<?php

require_once __DIR__ . '/../../vendor/autoload.php';

class GoogleService
{
    private $client;

    public function __construct()
    {
        $this->client = new Google\Client();
        $clientId = getSetting('google_client_id');
        $clientSecret = getSetting('google_client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            error_log("Google Auth Error: Client ID or Secret is missing in settings.");
        }

        $this->client->setClientId($clientId ?: '');
        $this->client->setClientSecret($clientSecret ?: '');

        // Use a consistent URI structure
        $redirectUri = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") .
            "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_URL . '/auth/googleCallback';

        $this->client->setRedirectUri($redirectUri);

        $this->client->addScope("email");
        $this->client->addScope("profile");
        $this->client->addScope(Google\Service\Calendar::CALENDAR_EVENTS);
        // Set offline access to get refresh token
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    public function getLoginUrl()
    {
        if (empty($this->client->getClientId())) {
            return url('/auth/login?error=missing_google_config');
        }
        return $this->client->createAuthUrl();
    }

    public function authenticate($code)
    {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);
            if (isset($token['error'])) {
                $errorMsg = "Google Token Error: " . ($token['error_description'] ?? $token['error']);
                // Log full details for the developer
                error_log($errorMsg . " - Full Response: " . json_encode($token));
                throw new Exception($errorMsg . " (Please verify your Client Secret and Redirect URI)");
            }
            $this->client->setAccessToken($token['access_token']);
            $google_oauth = new Google\Service\Oauth2($this->client);
            return $google_oauth->userinfo->get();
        } catch (Exception $e) {
            error_log("Google Auth Exception: " . $e->getMessage());
            throw $e;
        }
    }
    public function createEvent($appointmentData)
    {
        try {
            $calendarService = new Google\Service\Calendar($this->client);
            
            $event = new Google\Service\Calendar\Event([
                'summary' => 'TimeBuddy: ' . $appointmentData['service_name'],
                'location' => $appointmentData['location'],
                'description' => 'Appointment with ' . $appointmentData['provider_name'],
                'start' => [
                    'dateTime' => $appointmentData['start_time'], // ISO 8601 format
                    'timeZone' => getSetting('timezone') ?: 'Asia/Kolkata',
                ],
                'end' => [
                    'dateTime' => $appointmentData['end_time'],
                    'timeZone' => getSetting('timezone') ?: 'Asia/Kolkata',
                ],
                'reminders' => [
                    'useDefault' => TRUE,
                ],
            ]);

            $calendarId = 'primary';
            $event = $calendarService->events->insert($calendarId, $event);
            return $event->htmlLink;
        } catch (Exception $e) {
            error_log("Google Calendar Error: " . $e->getMessage());
            return false;
        }
    }
}
