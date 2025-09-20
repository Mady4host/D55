<?php
require_once("Home.php");

/**
 * Spreadspeed Data Deletion Controller
 * Handles Facebook Data Deletion Callback + Admin Views
 */
class Spreadspeed_data_deletion extends Home
{
    public $user_id;

public function __construct()
{
    parent::__construct();

    $method = $this->router->fetch_method();
    if ($method !== 'callback' && $this->session->userdata('logged_in') != 1) {
        redirect('home/login_page', 'location');
    }

    $this->user_id = $this->session->userdata('user_id') ?? 0;

    set_time_limit(0);
    $this->important_feature();
    $this->member_validity();

    $this->load->model('Spreadspeed_data_deletion_model', 'ddm');
}

    /**
     * Facebook callback endpoint
     * Supports GET verification + POST deletion requests
     */
   public function callback()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method === 'GET') {
        echo "Spreadspeed Data Deletion Callback is active.";
        exit;
    }

    if ($method === 'POST') {
        $raw = file_get_contents('php://input');
        file_put_contents(APPPATH.'logs/spreadspeed_deletion.log',
            date('c')." POST RAW: ".$raw.PHP_EOL, FILE_APPEND);

        $data = json_decode($raw, true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'invalid_json']);
            exit;
        }

        // 1️⃣ سجل الطلب في قاعدة البيانات
        $request_id = $this->ddm->log_request($data, $raw);

        // 2️⃣ هات الإعدادات
        $settings    = $this->ddm->get_settings();
        $auto_delete = $settings['auto_delete'] ?? 1;
        $real_delete = $settings['real_delete'] ?? 0;

        $fb_user_id  = $data['user_id'] ?? ($data['entry'][0]['id'] ?? null);
        $page_id     = $data['page_id'] ?? null;

        // 3️⃣ بناءً على الإعدادات: تنفيذ أو انتظار
        if ($auto_delete) {
            $res = $this->ddm->process_deletion($fb_user_id, $page_id, $real_delete);
            $this->ddm->log_result($request_id, $res);

            echo json_encode([
                'status'  => $res['status'],
                'message' => $res['message']
            ]);
            exit;
        } else {
            $this->ddm->mark_pending($request_id);

            echo json_encode([
                'status'  => 'pending',
                'message' => 'Saved for manual review'
            ]);
            exit;
        }
    }

    http_response_code(405);
    echo json_encode(['error' => 'method_not_allowed']);
}


    /**
     * Settings page for admins
     */
    public function settings()
    {
        if ($_POST) {
            $data = [
                'auto_delete'  => $this->input->post('auto_delete') ? 1 : 0,
                'real_delete'  => $this->input->post('real_delete') ? 1 : 0,
                'callback_url' => base_url('spreadspeed_data_deletion/callback')
            ];
            $this->ddm->save_settings($data);
            $this->session->set_flashdata('success', 'Settings saved');
            redirect('spreadspeed_data_deletion/settings');
        }

        $data['settings'] = $this->ddm->get_settings();
        $data['page_title'] = "Spreadspeed Data Deletion Settings";
        $data['body'] = "spreadspeed_data_deletion/settings"; // ✅ يحدد الفيو
        $this->_viewcontroller($data);
    }

    /**
     * Pending requests list (manual approval)
     */
    public function pending()
    {
        $data['requests'] = $this->ddm->get_requests('pending');
        $data['page_title'] = "Pending Deletion Requests";
        $data['body'] = "spreadspeed_data_deletion/pending"; // ✅
        $this->_viewcontroller($data);
    }

    /**
     * Approve deletion request manually
     */
    public function approve($id = 0)
    {
        $req = $this->ddm->get_request($id);
        if (!$req) exit("Request not found");

        $payload = json_decode($req['payload'], true);
        $fb_user_id = $payload['user_id'] ?? null;
        $page_id = $payload['page_id'] ?? null;

        $res = $this->ddm->process_deletion($fb_user_id, $page_id, true);
        $this->ddm->log_result($id, $res);

        $this->session->set_flashdata('success', 'Request approved and processed.');
        redirect('spreadspeed_data_deletion/pending');
    }

    /**
     * History of all deletion requests
     */
    public function history()
    {
        $data['requests'] = $this->ddm->get_requests();
        $data['page_title'] = "Deletion History";
        $data['body'] = "spreadspeed_data_deletion/history"; // ✅
        $this->_viewcontroller($data);
    }

    /**
     * Status page for end-users
     */
   public function status($id = null)
{
    $req = $this->ddm->get_request($id);

    if (!$req) {
        $data['status'] = 'no_data';
    } else {
        $data['status'] = $req['status'];
    }

    $data['page_title'] = "Data Deletion Status";
    $data['body'] = "spreadspeed_data_deletion/status"; 
    $this->_viewcontroller($data);
}
}
