<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Dealer Controller
 * 
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 * @property CI_Pagination $pagination
 * @property CI_Input $input
 * @property CI_URI $uri
 * @property User_model $User_model
 */
class Dealer extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->library('pagination');
        $this->load->library('session');

        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    /**
     * Display dealer profile form (for dealers to complete their profile)
     */
    public function profile()
    {
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        // Only dealers can access profile completion
        if ($user_type != 'dealer') {
            redirect('dealer/list');
        }

        $user = $this->User_model->getUserById($user_id);
        $this->load->view('dealer_profile.html', ['user' => $user]);
    }

    /**
     * Save dealer profile (City, State, Zip)
     */
    public function saveProfile()
    {
        // Debug: Log the request
        log_message('debug', 'saveProfile called with POST data: ' . print_r($this->input->post(), true));

        // Server-side validation
        $this->form_validation->set_rules('city', 'City', 'required|trim|alpha_spaces|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('state', 'State', 'required|trim|alpha_spaces|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('zip', 'Zip Code', 'required|trim|numeric|exact_length[5]');

        if ($this->form_validation->run() == FALSE) {
            log_message('debug', 'Validation failed: ' . validation_errors());
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        log_message('debug', 'User ID from session: ' . $user_id);

        if (!$user_id) {
            log_message('debug', 'No user ID in session');
            echo json_encode([
                'status' => 'error',
                'message' => 'Session expired. Please login again.'
            ]);
            return;
        }

        $data = [
            'city' => $this->input->post('city', TRUE),
            'state' => $this->input->post('state', TRUE),
            'zip' => $this->input->post('zip', TRUE),
            'is_profile_complete' => 1
        ];

        log_message('debug', 'Data to update: ' . print_r($data, true));

        if ($this->User_model->updateDealer($user_id, $data)) {
            log_message('debug', 'Update successful');
            // Update session
            $user = $this->User_model->getUserById($user_id);
            $this->session->set_userdata('user', $user);

            echo json_encode([
                'status' => 'success',
                'message' => 'Profile completed successfully!'
            ]);
        } else {
            log_message('debug', 'Update failed. Last query: ' . $this->db->last_query());
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update profile'
            ]);
        }
    }

    /**
     * List dealers with pagination and search by zip
     */
    public function listDealers()
    {
        $zip = $this->input->get('zip', TRUE);
        $per_page = 10;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        // Get total count
        $total_dealers = $this->User_model->countDealers($zip);

        // Get dealers for current page
        $dealers = $this->User_model->getDealers($per_page, $page, $zip);

        // Configure pagination
        $config['base_url'] = base_url('dealer/listDealers');
        $config['total_rows'] = $total_dealers;
        $config['per_page'] = $per_page;
        $config['uri_segment'] = 3;
        $config['attributes'] = ['class' => 'page-link'];
        $config['full_tag_open'] = '<nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $this->pagination->initialize($config);

        $data['dealers'] = $dealers;
        $data['pagination'] = $this->pagination->create_links();
        $data['zip_filter'] = $zip;
        $data['current_page'] = $page;

        $this->load->view('dealer_list.html', $data);
    }

    /**
     * Edit dealer (Employee or Dealer can edit)
     */
    public function edit($dealer_id)
    {
        // Verify dealer exists
        $dealer = $this->User_model->getDealerById($dealer_id);

        if (!$dealer) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Dealer not found'
            ]);
            return;
        }

        // Return dealer data
        echo json_encode([
            'status' => 'success',
            'dealer' => $dealer
        ]);
    }

    /**
     * Update dealer information
     */
    public function update($dealer_id)
    {
        // Check if user has permission to edit
        $user_type = $this->session->userdata('user_type');
        $user_id = $this->session->userdata('user_id');

        // Only employee or the dealer themselves can edit
        if ($user_type == 'dealer' && $user_id != $dealer_id) {
            echo json_encode([
                'status' => 'error',
                'message' => 'You do not have permission to edit this profile'
            ]);
            return;
        }

        // Server-side validation
        $this->form_validation->set_rules('city', 'City', 'required|trim|alpha_spaces|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('state', 'State', 'required|trim|alpha_spaces|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('zip', 'Zip Code', 'required|trim|numeric|exact_length[5]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }

        $data = [
            'city' => $this->input->post('city', TRUE),
            'state' => $this->input->post('state', TRUE),
            'zip' => $this->input->post('zip', TRUE)
        ];

        if ($this->User_model->updateDealer($dealer_id, $data)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Profile updated successfully!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update profile'
            ]);
        }
    }

    /**
     * Alias for listDealers to match route
     */
    public function list()
    {
        $this->listDealers();
    }
}
