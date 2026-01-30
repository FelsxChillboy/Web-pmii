<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load Models
        $this->load->model('Visitor_model', 'visitor_model');
        $this->load->model('Home_model', 'home_model');
        $this->load->model('Site_model', 'site_model');

        // Count visitor
        $this->visitor_model->count_visitor();

        // Helper
        $this->load->helper('text');
    }

    public function index()
    {
        // Site data
        $site = $this->site_model->get_site_data()->row_array();

        $data['site_name']   = $site['site_name'];
        $data['site_title']  = $site['site_title'];
        $data['site_desc']   = $site['site_description'];
        $data['site_image']  = $site['site_logo_big'];

        $data['site_ig']     = $site['site_instagram'];
        $data['site_fb']     = $site['site_facebook'];
        $data['site_twit']   = $site['site_twitter'];
        $data['site_linked'] = $site['site_linkedin'];
        $data['site_wa']     = $site['site_wa'];
        $data['site_mail']   = $site['site_mail'];

        // Posts
        $data['post_header']   = $this->home_model->get_post_header();
        $data['post_header_2'] = $this->home_model->get_post_header_2();
        $data['post_header_3'] = $this->home_model->get_post_header_3();

        $data['latest_post']  = $this->home_model->get_latest_post();
        $data['popular_post'] = $this->home_model->get_popular_post();

        // Home table
        $home = $this->db->get('tbl_home', 1)->row();

        $data['caption_1'] = $home->home_caption_1;
        $data['caption_2'] = $home->home_caption_2;
        $data['bg_header'] = $home->home_bg_heading;

        // Testimonials + Member
        $data['testimonial'] = $this->db->get('tbl_testimonial');
        $data['member']      = $this->db->get('tbl_member');

        // Site info
        $site_info = $this->db->get('tbl_site', 1)->row();

        $data['logo'] = $site_info->site_logo_header;
        $data['icon'] = $site_info->site_favicon;

        // About
        $about = $this->db->get('tbl_about', 1)->row();

        $data['about_img']  = $about->about_image;
        $data['about_desc'] = $about->about_description;

        // Layout views
        $data['header'] = $this->load->view('layout/header', $data, TRUE);
        $data['footer'] = $this->load->view('layout/footer', '', TRUE);

        // Main view
        $this->load->view('home_view', $data);
    }

    // ✅ FIXED SUBSCRIBE FUNCTION
    public function subscribe()
    {
        $this->load->library('form_validation');

        // Validation rules
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email'
        );

        if ($this->form_validation->run() === FALSE) {

            $this->session->set_flashdata(
                'msg',
                '<div class="alert alert-danger">
                    Mohon masukkan email yang valid!
                </div>'
            );

            redirect(site_url());
            return;
        }

        // ✅ Correct input method: post()
        $email = $this->input->post('email', TRUE);

        // Check email
        $checking_email = $this->home_model->checking_email($email);

        if ($checking_email->num_rows() > 0) {

            $this->session->set_flashdata(
                'msg',
                '<div class="alert alert-info">
                    Terima kasih, email sudah terdaftar.
                </div>'
            );

            redirect(site_url());
            return;
        }

        // Save subscriber
        $this->home_model->save_subcribe($email);

        $this->session->set_flashdata(
            'msg',
            '<div class="alert alert-success">
                Terima kasih telah berlangganan!
            </div>'
        );

        redirect(site_url());
    }
}
