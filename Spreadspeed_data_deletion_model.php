<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Spreadspeed_data_deletion_model extends CI_Model {

    private $requests_table = 'spreadspeed_deletion_requests';
    private $settings_table = 'spreadspeed_deletion_settings';
    private $logs_table     = 'spreadspeed_deletion_logs';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Log a new incoming deletion request
     */
    public function log_request($data, $raw)
    {
        $req = [
            'fb_user_id' => $data['user_id'] ?? null,
            'page_id'    => $data['page_id'] ?? null,
            'payload'    => $raw,
            'status'     => 'received',
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert($this->requests_table, $req);
        return $this->db->insert_id();
    }

    /**
     * Mark request as pending (manual mode)
     */
    public function mark_pending($id)
    {
        $this->db->where('id', $id)
                 ->update($this->requests_table, ['status' => 'pending']);
    }

    /**
     * Log the result of a deletion attempt
     */
    public function log_result($id, $res)
    {
        $this->db->where('id', $id)
                 ->update($this->requests_table, [
                     'status'        => $res['status'] == 'success' ? 'completed' : 'failed',
                     'processed_at'  => date('Y-m-d H:i:s'),
                     'result_message'=> $res['message']
                 ]);

        // optional logs table
        $this->db->insert($this->logs_table, [
            'request_id' => $id,
            'action'     => $res['status'],
            'message'    => $res['message'],
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Process deletion for a given fb_user_id and/or page_id
     */
    public function process_deletion($fb_user_id, $page_id, $real_delete = false)
    {
        $affected = [];

        // clean page data
        if ($page_id) {
            $this->db->where('page_id', $page_id)
                     ->update('facebook_rx_fb_page_info', [
                         'page_access_token' => '',
                         'connected'         => 0
                     ]);
            $affected[] = "facebook_rx_fb_page_info cleaned";

            $this->db->where('page_id', $page_id)
                     ->delete('page_response_autoreply');
            $affected[] = "page_response_autoreply deleted";
        }

        // clean user data
        if ($fb_user_id) {
            $this->db->where('fb_user_id', $fb_user_id)
                     ->update('facebook_rx_fb_user_info', [
                         'user_access_token' => '',
                         'status'            => 'deleted'
                     ]);
            $affected[] = "facebook_rx_fb_user_info cleaned";

            $this->db->where('user_id', $fb_user_id)->delete('instagram_reels');
            $affected[] = "instagram_reels deleted";

            $this->db->where('user_id', $fb_user_id)->delete('messenger_bot_broadcast_serial');
            $affected[] = "messenger_bot_broadcast_serial deleted";

            $this->db->where('user_id', $fb_user_id)
                     ->update('messenger_bot_subscriber', ['status' => 'unsubscribed']);
            $affected[] = "messenger_bot_subscriber unsubscribed";

            $this->db->where('user_id', $fb_user_id)->delete('reels');
            $affected[] = "reels deleted";

            $this->db->where('user_id', $fb_user_id)->delete('scheduled_comments');
            $affected[] = "scheduled_comments deleted";

            $this->db->where('user_id', $fb_user_id)->delete('scheduled_reels');
            $affected[] = "scheduled_reels deleted";

            $this->db->where('user_id', $fb_user_id)->delete('scheduled_reels_logs');
            $affected[] = "scheduled_reels_logs deleted";
        }

        return [
            'status'  => 'success',
            'message' => 'Processed: ' . implode(', ', $affected)
        ];
    }

    /**
     * Get all requests (or filter by status)
     */
    public function get_requests($status = null)
    {
        if ($status) $this->db->where('status', $status);
        return $this->db->order_by('id', 'DESC')
                        ->get($this->requests_table)
                        ->result_array();
    }

    /**
     * Get single request
     */
    public function get_request($id)
    {
        return $this->db->where('id', $id)
                        ->get($this->requests_table)
                        ->row_array();
    }

    /**
     * Get settings (with defaults if empty)
     */
    public function get_settings()
    {
        $q = $this->db->get($this->settings_table)->row_array();
        if (!$q) {
            $q = [
                'auto_delete'  => 1,
                'real_delete'  => 0,
                'callback_url' => base_url('spreadspeed_data_deletion/callback')
            ];
            $this->db->insert($this->settings_table, $q);
        }
        return $q;
    }

    /**
     * Save settings
     */
    public function save_settings($data)
    {
        $this->db->empty_table($this->settings_table);
        $this->db->insert($this->settings_table, $data);
    }

}
