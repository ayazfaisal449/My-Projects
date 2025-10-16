<?php

use App\Models\ClientCase;
use App\Models\Task;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use App\Models\AccessToken;
use App\Models\DropboxSetting;
use App\Models\GavelDocument;
use App\Models\IpHistory;
use App\Models\Liabilities;
use App\Models\Notification;
use App\Models\Plan;
use App\Models\PromotionalEmail;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\WebsiteSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Spatie\Dropbox\Client as DropboxClient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

// This Team List is for company dashboard
// function expression_icon()
// {
//     $iconlist =UserExpression::where('user_id', Auth::user()->id)->first();

//     return $iconlist;
// }
if (!function_exists('getIcon')) {
    function getIcon($type)
    {
        $icon = '';
        switch ($type) {
            case 'docx':
                $icon = '<i class="far fa-file-word" style="font-size: 50px;"></i>';
                break;
            case 'pdf':
                $icon = '<i class="far fa-file-pdf" style="font-size: 50px;"></i>';
                break;
            default:
                $icon = '<i class="far fa-file" style="font-size: 50px;"></i>';
                break;
        }
        return $icon;
    }
}

function totalCases()
{
    $users = ClientCase::count();
    return $users;
}

function totalClients()
{
    $Client = User::whereHas('roles', function ($query) {
        $query->where('name', 'Client');
    })->count();
    return $Client;
}
function totalUsers()
{
    $users = User::count();
    return $users;
}
function totalCaseManagers()
{
    $manager = User::whereHas('roles', function ($query) {
        $query->where('name', 'Case Manager');
    })->count();
    return $manager;
}

function totalAdvisors()
{
    $advisor = User::whereHas('roles', function ($query) {
        $query->where('name', 'Advisor')
            ->orwhere('name', 'Attorney');
    })->count();
    return $advisor;
}

function totalTasks()
{
    $tasks = Task::where('assign_by', Auth::id())->orwhere('assign_to', Auth::id())->count();
    return $tasks;
}

function trimText($text, $length)
{
    // strip tags to avoid breaking any html
    $string = strip_tags($text);
    if (strlen($string) > $length) {

        // truncate string
        $stringCut = substr($string, 0, $length);
        $endPoint = strrpos($stringCut, ' ');

        //if the string doesn't contain any space then it will cut without word basis.
        $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
        $string .= ' ..... ';
    }
    return $string;
}

function totalLiabilities($id)
{

    $liabilities = Liabilities::where('user_id', $id)->sum('outstanding_balance');

    return $liabilities;
}

function notifications()
{

    $liabilities = Notification::where('receiver_id', Auth::id())->latest()->get();

    return $liabilities;
}
function unreadNotifications()
{

    $liabilities = Notification::where('receiver_id', Auth::id())->where('is_read', 0)->count();

    return $liabilities;
}

function websiteSetting()
{
    $web = WebsiteSetting::first();
    return $web;
}

function PromotionalEmails()
{
    $web = PromotionalEmail::latest()->get();
    return $web;
}

function subscribers()
{
    $web = Subscriber::latest()->get();
    return $web;
}
function planList()
{
    $web = Plan::where('status', 'active')->get();
    return $web;
}
function basicPlan()
{
    $web = Plan::where('id', 1)->first();
    return $web;
}
function premiumPlan()
{
    $web = Plan::where('id', 2)->first();
    return $web;
}
function TrustMaxPlan()
{
    $web = Plan::where('id', 7)->first();
    return $web;
}
function EverGuardMonthly()
{
    $web = Plan::where('id', 8)->first();
    return $web;
}
function EverGuardYearly()
{
    $web = Plan::where('id', 9)->first();
    return $web;
}
function generateDeviceFingerprint(Request $request)
{
    // Collect additional device information
    $userAgent = $request->header('User-Agent');
    $ipAddress = $request->getClientIp();
    $acceptLanguage = $request->header('Accept-Language');
    $deviceType = $request->input('device_type'); // Custom header for device type if available
    $screenResolution = $request->input('screen_resolution'); // Pass this from the client-side if possible
    // Create a unique fingerprint
    return hash('sha256', $userAgent . $ipAddress . $acceptLanguage . $deviceType . $screenResolution);
}
function userIpHistory()
{
    $web = IpHistory::where('user_id', Auth::id())->latest()->get();
    return $web;
}

function getValidDropboxAccessToken()
{
    // Fetch Dropbox settings
    $dropboxSetting = DropboxSetting::first();

    // Check if the access token is expired
    if (!$dropboxSetting || Carbon::parse($dropboxSetting->access_token_expiration)->timestamp <= time()) {
        if (!getDropboxAuthAccessToken()) {
            return null; // Return null if token refresh fails
        }

        // Refresh the instance of DropboxSetting after updating the token
        $dropboxSetting = DropboxSetting::first();
    }

    // Ensure access token exists before returning
    return $dropboxSetting && $dropboxSetting->access_token ? $dropboxSetting->access_token : null;
}

function getDropboxTemporaryLink($filePath)
{
    $accessToken = getValidDropboxAccessToken();
    if (!$accessToken) {
        return null;
    }
    if (!$accessToken) {
        return null; // Return null if no token is found
    }
    $client = new DropboxClient($accessToken);

    try {
        // Check if the file exists by retrieving its metadata
        $metadata = $client->getMetadata($filePath);

        // If metadata is retrieved successfully, proceed to get the temporary link
        if ($metadata) {
            $temporaryLink = $client->getTemporaryLink($filePath);
            return $temporaryLink;
        }
    } catch (Exception $e) {
        return null;
    }
}

function getDropboxRefreshAccessToken()
{
    $authorizationCode = 'u_gc8p1EYcQAAAAAAAAAQeUwpIfMCilTw5cYPpOP0Fk'; // this code is get from this url : https://www.dropbox.com/oauth2/authorize?client_id=YOUR_APP_KEY_HERE&response_type=code&token_access_type=offline
    $clientId = 'nawg93huys7p275';
    $clientSecret = 'fqf6sqmqn4ainc9';

    $url = "https://api.dropboxapi.com/oauth2/token";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'code' => $authorizationCode,
        'grant_type' => 'authorization_code',
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode("$clientId:$clientSecret"),
        'Content-Type: application/x-www-form-urlencoded',
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo "cURL Error: " . $error;
        return false;
    }

    $data = json_decode($response, true);

    if (isset($data['access_token']) && isset($data['refresh_token'])) {
        // Store in database
        DropboxSetting::updateOrCreate(
            ['id' => 1], // Assuming a single record for Dropbox settings
            [
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'access_token_expiration' => now()->addSeconds($data['expires_in'] ?? 12600) // Default 3 and half hours expiration
            ]
        );

        echo "Tokens stored successfully!\n";
    } else {
        echo "Error fetching tokens: " . $response;
    }

}
function getDropboxAuthAccessToken()
{
    $clientId = 'nawg93huys7p275';
    $clientSecret = 'fqf6sqmqn4ainc9';

    // Retrieve the stored refresh token from the database
    $dropboxSetting = DropboxSetting::first();
    if (!$dropboxSetting) {
        // If no record exists, create one with default values
        $dropboxSetting = DropboxSetting::create([
            'refresh_token' => 'yNkThL6zxMMAAAAAAAAAAf4fm3q9xOz_BtKF4NWq_eoo42aYFYMaSn0VbD2lknR6', // Default refresh token
            'access_token' => null,
            'access_token_expiration' => now()
        ]);
    }
    // Use the stored refresh token
    $refreshToken = $dropboxSetting->refresh_token;
    $url = "https://api.dropboxapi.com/oauth2/token";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'refresh_token' => $refreshToken,
        'grant_type' => 'refresh_token',
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode("$clientId:$clientSecret"),
        'Content-Type: application/x-www-form-urlencoded',
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo "cURL Error: " . $error;
        return false;
    }

    $data = json_decode($response, true);

    if (isset($data['access_token'])) {
        // Update the access token in the database
        $dropboxSetting->update([
            'access_token' => $data['access_token'],
            'access_token_expiration' => now()->addSeconds($data['expires_in'] ?? 12600) // Default 3 and half hours expiration
        ]);

         rebindDropboxDiskWithNewToken($data['access_token']);
        // echo "New Access Token Generated and Stored Successfully!";
        return $data['access_token'];
    } else {
        echo "Error fetching new access token: " . $response;
        return false;
    }
}
function rebindDropboxDiskWithNewToken($token)
{
    Config::set('filesystems.disks.dropbox.authorization_token', $token);

    // Forget previous bindings (Laravel caches this)
    app()->forgetInstance('filesystem.dropbox');
    app()->forgetInstance('filesystem');

}


function related_creator_name($value, $creator1, $creator2) {
    $value = strtolower((string) $value);
    return match ($value) {
        '1' => $creator1->settlor_name ?? 'Creator 1',
        '2' => $creator2->settlor_name ?? 'Creator 2',
        'both', '3' => 'Both',
        default => 'Unknown Creator',
    };
}

function unCompleteDocuments($client_id, $case_id){
    $legalDocuments = GavelDocument::where('client_id',$client_id)->where('case_id',$case_id)
                 ->where('current_stage_status','!=','completed')->count();
return  $legalDocuments;
}
function legalReviewDocumentList($client_id, $case_id){
    $legalDocuments = GavelDocument::where('client_id',$client_id)->where('case_id',$case_id)
                 ->where('current_stage_status','legal_action')->latest()->get();
return  $legalDocuments;
}
function DraftedDocumentList($client_id,$case_id)
{
$documents = GavelDocument::where('client_id',$client_id)->where('case_id',$case_id)
                 ->where('current_stage_status','document_drafted')->with('gavelDocument')->latest()->get();
return  $documents;
}
function SentApprovalDocumentList($client_id,$case_id)
{
$documents = GavelDocument::where('client_id',$client_id)->where('case_id',$case_id)
                 ->where('current_stage_status','sent_for_approval')->with('gavelDocument')->latest()->get();
return  $documents;
}
function ApprovedDocumentList($client_id,$case_id)
{
$documents = GavelDocument::where('client_id',$client_id)->where('case_id',$case_id)
                 ->where('current_stage_status','approved')->with('gavelDocument')->latest()->get();
return  $documents;
}
function CompletedDocumentList($client_id,$case_id)
{
$documents = GavelDocument::where('client_id',$client_id)->where('case_id',$case_id)
                 ->where('current_stage_status','completed')->with('gavelDocument')->latest()->get();
return  $documents;
}
