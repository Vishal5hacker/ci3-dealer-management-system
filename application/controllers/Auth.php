<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Auth Controller
 * 
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 * @property CI_Input $input
 * @property User_model $User_model
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    // Display registration form

    public function register()
    {
        $this->load->view('register.html');
    }

    //Save new user with validation----
    public function saveUser()
    {
        // Server-side validation
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim|alpha_spaces|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim|alpha_spaces|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[100]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[100]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        $this->form_validation->set_rules('user_type', 'User Type', 'required|in_list[employee,dealer]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }

        // Check if email already exists
        $email = $this->input->post('email', TRUE);
        if ($this->User_model->checkEmail($email)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email already registered!'
            ]);
            return;
        }

        // Prepare user data
        $data = array(
            'first_name' => $this->input->post('first_name', TRUE),
            'last_name' => $this->input->post('last_name', TRUE),
            'email' => $email,
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'user_type' => $this->input->post('user_type', TRUE),
            'is_profile_complete' => 0
        );

        // For employee, mark as complete immediately
        if ($data['user_type'] == 'employee') {
            $data['is_profile_complete'] = 1;
        }

        // Insert user
        if ($this->User_model->insertUser($data)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Registration successful! Please login.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Registration failed. Please try again.'
            ]);
        }
    }

    /**
     * Check if email is already registered (AJAX)
     */
    public function checkEmailAjax()
    {

        $email = $this->input->post('email', TRUE);


        if (empty($email)) {
            echo json_encode(['exists' => false]);
            return;
        }

        $user = $this->User_model->checkEmail($email);

        if ($user) {
            echo json_encode(['exists' => true, 'message' => 'Email already registered']);
        } else {
            echo json_encode(['exists' => false, 'message' => 'Email is available']);
        }
    }

    /**
     * Display login form
     */
    public function login()
    {
        // Redirect if already logged in
        if ($this->session->userdata('user')) {
            $user = $this->session->userdata('user');
            if ($user->user_type == 'employee') {
                redirect('dealer/list');
            } else {
                redirect('dealer/profile');
            }
        }

        $this->load->view('login.html');
    }

    /**
     * Process login with validation
     */
    public function loginUser()
    {
        // Server-side validation
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid email or password format'
            ]);
            return;
        }

        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);

        // Get user from database
        $user = $this->User_model->loginUser($email, $password);

        if ($user) {
            // Set session
            $this->session->set_userdata('user', $user);
            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('user_type', $user->user_type);

            // Determine redirect based on user type and profile completion
            $redirect_url = 'welcome';
            if ($user->user_type == 'employee') {
                $redirect_url = 'dealer/list';
            } else if ($user->user_type == 'dealer' && $user->is_profile_complete == 0) {
                $redirect_url = 'dealer/profile';
            } else {
                $redirect_url = 'dealer/list';
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful',
                'redirect' => $redirect_url
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid email or password'
            ]);
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
