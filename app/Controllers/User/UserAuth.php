<?php

namespace App\Controllers\User;

//require D:\xampp\librarie_skj\google_sheet\vendor/autoload.php; // User-provided path to Google Autoload

use App\Models\PersonnelModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Config\Google as GoogleConfig;

class UserAuth extends \App\Controllers\BaseController
{
    protected GoogleConfig $googleConfig;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = ['form', 'url'];

    /**
     * Becomes true once Controller is initialized.
     *
     * @var bool
     */
    protected bool $isInitialized = false;

    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * Instance of the Response object.
     *
     * @var ResponseInterface
     */
    protected $response;

    /**
     * Instance of the LoggerInterface.
     *
     * @var LoggerInterface
     */
    protected $logger;

    public function __construct()
    {
        $this->googleConfig = config('Google');
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // E.g.: $this->session = \Config\Services::session();
    }

    public function login()
    {
        helper(['form', 'url']);

        if ($this->request->getMethod() === 'post' && !$this->request->getPost('credential')) {
            $rules = [
                'username' => 'required|min_length[3]|max_length[50]',
                'password' => 'required|min_length[6]|max_length[255]|validateUser[username,password]',
            ];

            $errors = [
                'password' => [
                    'validateUser' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'
                ]
            ];

            if (! $this->validate($rules, $errors)) {
                $data['validation'] = $this->validator;
            } else {
                $model = new PersonnelModel();
                $user = $model->where('pers_username', $this->request->getVar('username'))
                              ->first();

                if ($user) {
                    // Check if user has permission in tb_admin_rloes
                    $db = \Config\Database::connect();
                    $role = $db->table('tb_admin_rloes')->where('admin_rloes_userid', $user['pers_id'])->countAllResults();

                    if ($role > 0) {
                        $this->setUserSession($user);
                        return redirect()->to(base_url('admin/documents'));
                    } else {
                        $data['validation'] = \Config\Services::validation();
                        $data['validation']->setError('username', 'คุณไม่มีสิทธิ์เข้าใช้งานระบบนี้');
                    }
                } else {
                    $data['validation'] = \Config\Services::validation();
                    $data['validation']->setError('username', 'ชื่อผู้ใช้ไม่ถูกต้อง');
                }
            }
        }

        $data = [
            'clientId' => $this->googleConfig->clientId,
        ];
        return view('admin/PageAdminAuth/AdminLogin', $data);
    }

    /**
     * Fallback URL for standard OAuth2 redirect
     */
    public function googleAuth()
    {
        $params = [
            'client_id'     => $this->googleConfig->clientId,
            'redirect_uri'  => $this->googleConfig->redirectUri,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'access_type'   => 'online',
            'prompt'        => 'select_account',
        ];
        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    }

    /**
     * Handles Google login callbacks:
     * 1. Modern Google Identity Services (GSI) via POST 'credential' (ID Token)
     * 2. Traditional OAuth2 redirect via GET 'code'
     */
    public function googleCallback()
    {
        $session = session();
        $DB_General   = \Config\Database::connect();
        $DBrloes      = $DB_General->table('tb_admin_rloes');
        $DB_Personnel = \Config\Database::connect('personnel');
        $DBPers       = $DB_Personnel->table('tb_personnel');

        if ($this->request->getVar("return_to")) {
            $session->set('Return', $this->request->getVar("return_to"));
        } elseif (!$session->has('Return')) {
            $session->set('Return', base_url('admin/documents'));
        }

        $credential = $this->request->getVar('credential');
        $code       = $this->request->getVar('code');

        $googleUser = null;

        // 1. Verify Google Identity Services ID Token
        if (!empty($credential)) {
            $googleUser = $this->verifyGoogleIdToken($credential);
        }
        // 2. Exchange OAuth2 Authorization Code
        elseif (!empty($code)) {
            $googleUser = $this->exchangeGoogleAuthCode($code);
        }

        if (!$googleUser || empty($googleUser['email'])) {
            $session->setFlashdata('error', 'ไม่สามารถตรวจสอบสิทธิ์การเข้าสู่ระบบ Google ได้ กรุณาลองใหม่อีกครั้ง');
            return redirect()->to(base_url('auth/login'));
        }

        // Check organization domain
        if (!preg_match('/@skj\.ac\.th$/i', $googleUser['email'])) {
            $session->setFlashdata('error', 'คุณไม่มีสิทธิ์ใช้งานระบบนี้ (อนุญาตเฉพาะอีเมล @skj.ac.th เท่านั้น)');
            return redirect()->to(base_url('auth/login'));
        }

        $CheckEmail = $DBPers->where('pers_username', $googleUser['email'])->get()->getRowArray();

        if ($CheckEmail) {
            // Update user's login_oauth_uid and updated_at
            $UserData = [
                'login_oauth_uid' => $googleUser['id'],
                'updated_at'      => date('Y-m-d H:i:s')
            ];
            $DBPers->where('pers_username', $googleUser['email'])->update($UserData);

            $User = $DBPers->where('pers_username', $googleUser['email'])->get()->getRowArray();
            // Fetch roles and work_group_id
            $userRole = $DBrloes->select('admin_rloes_status, work_group_id, GROUP_CONCAT(admin_rloes_nanetype) AS rloesAll')
                                ->where('admin_rloes_userid', $User['pers_id'])
                                ->groupBy('admin_rloes_userid, admin_rloes_status, work_group_id')
                                ->get()->getRowArray();

            if (empty($userRole['admin_rloes_status'])) {
                $session->setFlashdata('error', 'คุณไม่มีสิทธิ์เข้าใช้งานระบบนี้');
                return redirect()->to(base_url('auth/login'));
            }

            $newdata = [
                'pers_id'        => $User['pers_id'],
                'pers_firstname' => $User['pers_firstname'],
                'pers_lastname'  => $User['pers_lastname'],
                'pers_username'  => $User['pers_username'],
                'pers_img'       => $User['pers_img'] ?? ($googleUser['picture'] ?? null),
                'isLoggedIn'     => true,
                'google_id'      => $googleUser['id'],
                'email'          => $googleUser['email'],
                'rloes'          => $userRole['rloesAll'] ?? null,
                'status'         => $userRole['admin_rloes_status'] ?? "Member",
                'work_group_id'  => $userRole['work_group_id'] ?? null,
            ];
            $session->set($newdata);

            $returnUrl = $session->get('Return') ?: base_url('admin/documents');
            return redirect()->to($returnUrl);
        } else {
            $session->setFlashdata('error', 'ไม่พบข้อมูลผู้ใช้นี้ในระบบบุคลากร (' . esc($googleUser['email']) . ')');
            return redirect()->to(base_url('auth/login'));
        }
    }

    /**
     * Verify Google ID Token via Google's official tokeninfo endpoint
     */
    private function verifyGoogleIdToken(string $idToken): ?array
    {
        $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($idToken);
        $response = $this->httpGet($url);
        if (!$response) {
            return null;
        }

        $data = json_decode($response, true);
        if (!is_array($data) || empty($data['email'])) {
            return null;
        }

        // Verify audience matches our Client ID
        if (!empty($data['aud']) && $data['aud'] !== $this->googleConfig->clientId) {
            log_message('error', 'Google ID Token aud mismatch: ' . $data['aud'] . ' vs ' . $this->googleConfig->clientId);
            return null;
        }

        return [
            'id'      => $data['sub'] ?? '',
            'email'   => $data['email'] ?? '',
            'name'    => $data['name'] ?? '',
            'picture' => $data['picture'] ?? '',
        ];
    }

    /**
     * Exchange OAuth2 authorization code for tokens and userinfo
     */
    private function exchangeGoogleAuthCode(string $code): ?array
    {
        $tokenUrl = 'https://oauth2.googleapis.com/token';
        $postData = [
            'code'          => $code,
            'client_id'     => $this->googleConfig->clientId,
            'client_secret' => $this->googleConfig->clientSecret,
            'redirect_uri'  => $this->googleConfig->redirectUri,
            'grant_type'    => 'authorization_code',
        ];

        $tokenResponse = $this->httpPost($tokenUrl, $postData);
        if (!$tokenResponse) {
            return null;
        }

        $tokenData = json_decode($tokenResponse, true);
        if (empty($tokenData['access_token'])) {
            return null;
        }

        // If ID token is present, verify and extract user info
        if (!empty($tokenData['id_token'])) {
            return $this->verifyGoogleIdToken($tokenData['id_token']);
        }

        // Fallback to userinfo endpoint
        $userInfoUrl = 'https://www.googleapis.com/oauth2/v3/userinfo';
        $userInfoResponse = $this->httpGet($userInfoUrl, [
            'Authorization: Bearer ' . $tokenData['access_token']
        ]);

        if (!$userInfoResponse) {
            return null;
        }

        $userData = json_decode($userInfoResponse, true);
        if (empty($userData['email'])) {
            return null;
        }

        return [
            'id'      => $userData['sub'] ?? '',
            'email'   => $userData['email'] ?? '',
            'name'    => $userData['name'] ?? '',
            'picture' => $userData['picture'] ?? '',
        ];
    }

    private function httpGet(string $url, array $headers = []): ?string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode >= 200 && $httpCode < 300 && $result) ? $result : null;
    }

    private function httpPost(string $url, array $postData, array $headers = []): ?string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode >= 200 && $httpCode < 300 && $result) ? $result : null;
    }

    private function setUserSession($user)
    {
        $db = \Config\Database::connect();
        $DBrloes = $db->table('tb_admin_rloes');
        
        // Fetch roles and work_group_id
        $userRole = $DBrloes->select('admin_rloes_status, work_group_id, GROUP_CONCAT(admin_rloes_nanetype) AS rloesAll')
                         ->where('admin_rloes_userid', $user['pers_id'])
                         ->groupBy('admin_rloes_userid, admin_rloes_status, work_group_id') // Group by fields that are the same for the user
                         ->get()->getRowArray();

        $data = [
            'pers_id'        => $user['pers_id'],
            'pers_firstname' => $user['pers_firstname'],
            'pers_lastname'  => $user['pers_lastname'],
            'pers_username'  => $user['pers_username'],
            'pers_img'       => $user['pers_img'],
            'isLoggedIn'     => true,
            'rloes'          => $userRole['rloesAll'] ?? null,
            'status'         => $userRole['admin_rloes_status'] ?? "Member",
            'work_group_id'  => $userRole['work_group_id'] ?? null, // Add work_group_id to session
        ];

        session()->set($data);
        return true;
    }

    public function localLogout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }

    public function logout()
    {
        // Google specific logout logic if needed, otherwise just destroy session
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}
