<?php
/**
 * AppAtOnce PHP SDK - Authentication Examples
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

// Initialize client with API key
$client = AppAtOnceClient::create('your-api-key-here');

// Or create from environment variable (APPATONCE_API_KEY)
// $client = AppAtOnceClient::createFromEnvironment();

// Or authenticate with credentials
// $client = AppAtOnceClient::createWithCredentials('user@example.com', 'password');

try {
    // Sign up a new user
    $signupResult = $client->auth->signUp([
        'email' => 'user@example.com',
        'password' => 'securePassword123!',
        'name' => 'John Doe',
        'metadata' => [
            'plan' => 'free',
            'source' => 'web'
        ]
    ]);
    echo "User signed up: {$signupResult['user']['id']}\n";

    // Sign in with email and password
    $signinResult = $client->auth->signIn([
        'email' => 'user@example.com',
        'password' => 'securePassword123!'
    ]);
    echo "Signed in successfully\n";
    
    // Update the client with the new access token
    if (isset($signinResult['access_token'])) {
        $client->updateApiKey($signinResult['access_token']);
    }

    // Get current user profile
    $user = $client->auth->getUser();
    echo "Current user: {$user['email']}\n";

    // Update user profile
    $updatedUser = $client->auth->updateUser([
        'name' => 'Jane Doe',
        'metadata' => [
            'plan' => 'pro',
            'preferences' => ['theme' => 'dark']
        ]
    ]);
    echo "User profile updated\n";

    // Change password
    $client->auth->changePassword('securePassword123!', 'newSecurePassword456!');
    echo "Password changed successfully\n";

    // Send password reset email
    $client->auth->resetPassword('user@example.com');
    echo "Password reset email sent\n";

    // OAuth authentication
    // Get available OAuth providers
    $providers = $client->auth->getOAuthProviders();
    echo "Available OAuth providers: " . implode(', ', array_column($providers, 'name')) . "\n";

    // Get OAuth URL for Google
    $oauthUrl = $client->auth->getOAuthUrl('google', [
        'redirectUri' => 'https://yourapp.com/auth/callback',
        'scope' => 'email profile'
    ]);
    echo "Google OAuth URL: {$oauthUrl['url']}\n";

    // After user authorizes, handle the callback
    // $oauthResult = $client->auth->oauthSignIn('google', $_GET['code'], $_GET['state']);

    // Magic link authentication
    $magicLinkResult = $client->auth->sendMagicLink('user@example.com', [
        'redirectTo' => 'https://yourapp.com/dashboard'
    ]);
    echo "Magic link sent to email\n";

    // Multi-factor authentication (MFA)
    // Enable MFA
    $mfaSetup = $client->auth->getMfaSetup();
    echo "MFA QR Code: {$mfaSetup['qrCode']}\n";
    echo "MFA Secret: {$mfaSetup['secret']}\n";

    // Enable TOTP MFA with verification code
    // $client->auth->enableMfaTotp('123456');

    // Session management
    $sessions = $client->auth->getSessions();
    echo "Active sessions: " . count($sessions) . "\n";

    // Revoke all other sessions
    $client->auth->revokeAllSessions();
    echo "All other sessions revoked\n";

    // Tenant management (for multi-tenant apps)
    // Create a new tenant
    $tenant = $client->auth->createTenant([
        'name' => 'My Company',
        'subdomain' => 'mycompany',
        'metadata' => ['industry' => 'tech']
    ]);
    echo "Tenant created: {$tenant['id']}\n";

    // Switch to a different tenant
    $client->auth->switchTenant($tenant['id']);
    echo "Switched to tenant: {$tenant['name']}\n";

    // Invite user to tenant
    $invitation = $client->auth->inviteUserToTenant('newuser@example.com', ['admin', 'editor']);
    echo "Invitation sent to newuser@example.com\n";

    // Sign out
    $client->auth->signOut();
    echo "Signed out successfully\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}