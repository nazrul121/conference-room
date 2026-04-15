<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class MicrosoftController extends Controller
{
    protected $tenant;
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $authorizeUrl;
    protected $tokenUrl;
    protected $graphUrl = 'https://graph.microsoft.com/v1.0';

    public function __construct()
    {
        $this->tenant = env('AZURE_TENANT', 'common');
        $this->clientId = env('AZURE_CLIENT_ID');
        $this->clientSecret = env('AZURE_CLIENT_SECRET');
        $this->redirectUri = env('AZURE_REDIRECT_URI');
        $this->authorizeUrl = "https://login.microsoftonline.com/{$this->tenant}/oauth2/v2.0/authorize";
        $this->tokenUrl = "https://login.microsoftonline.com/{$this->tenant}/oauth2/v2.0/token";
    }

    // Step 1: Redirect user to Microsoft login
    public function redirectToMicrosoft()
    {
        $state = bin2hex(random_bytes(8));
        session(['ms_state' => $state]);

        $params = http_build_query([
            'client_id' => $this->clientId,
            'response_type' => 'code',
            'redirect_uri' => $this->redirectUri,
            'response_mode' => 'query',
            'scope' => 'openid profile offline_access Calendars.ReadWrite',
            'state' => $state,
        ]);

        return redirect($this->authorizeUrl . '?' . $params);
    }

    // Step 2: Handle Microsoft callback
    public function handleMicrosoftCallback(Request $request)
    {
        $state = session('ms_state');

        if (!$request->has('code')) {
            return response()->json(['error' => 'No code returned'], 400);
        }

        if ($request->input('state') !== $state) {
            return response()->json(['error' => 'Invalid state'], 400);
        }

        $code = $request->input('code');

        $client = new Client();
        $response = $client->post($this->tokenUrl, [
            'form_params' => [
                'client_id' => $this->clientId,
                'scope' => 'offline_access Calendars.ReadWrite',
                'code' => $code,
                'redirect_uri' => $this->redirectUri,
                'grant_type' => 'authorization_code',
                'client_secret' => $this->clientSecret,
            ],
        ]);

        $token = json_decode((string) $response->getBody(), true);

        // For demo, return tokens; in production, store in DB
        return response()->json($token);
    }

    // Step 3: Create an Outlook calendar event
    public function createEvent(Request $request)
    {
        $accessToken = $request->input('access_token'); // Get from previous callback

        $payload = [
            "subject" => "Conference Room Booking",
            "body" => [
                "contentType" => "HTML",
                "content" => "Meeting scheduled via Laravel"
            ],
            "start" => [
                "dateTime" => "2025-09-20T10:00:00",
                "timeZone" => "Asia/Dhaka"
            ],
            "end" => [
                "dateTime" => "2025-09-20T11:00:00",
                "timeZone" => "Asia/Dhaka"
            ],
            "attendees" => [
                [
                    "emailAddress" => [
                        "address" => "someone@example.com",
                        "name" => "John Doe"
                    ],
                    "type" => "required"
                ]
            ]
        ];

        $client = new Client();
        $resp = $client->post($this->graphUrl . '/me/events', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json'
            ],
            'json' => $payload
        ]);

        return response()->json(json_decode((string)$resp->getBody(), true));
    }
}
