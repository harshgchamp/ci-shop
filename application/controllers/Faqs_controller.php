<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Faqs_controller extends Admin_Core_Controller
{
    public function __construct()
    {
        parent::__construct();

        //check auth
        if (!is_admin()) {
            redirect('login');
        }
    }


    /**
     * Add faqs
     */
    public function add_faqs()
    {
        $data['title'] = trans("add_faqs");
		$data['top_categories'] = $this->category_model->get_categories();
		$data['posts'] = $this->post_admin_model->get_live_posts();        
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/faqs/add', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add faqs Post
     */
    public function add_faqs_post()
    { 
        //validate inputs
        $this->form_validation->set_rules('title', trans("title"), 'required|xss_clean');
        $this->form_validation->set_rules('questions[]', trans("question"), 'xss_clean');
        $this->form_validation->set_rules('answers[]', trans("answer"), 'xss_clean');
        $this->form_validation->set_rules('category_id', trans("category_id"), 'xss_clean');
        $this->form_validation->set_rules('subcategory_id', trans("subcategory_id"), 'xss_clean');
        $this->form_validation->set_rules('post_id', trans("subcategory_id"), 'xss_clean');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->faqs_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->faqs_model->add()) {
                $this->session->set_flashdata('success', trans("faqs") . " " . trans("msg_suc_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->faqs_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * faqs
     */
    public function faqs()
    {
        $data['title'] = trans("faqs");
        $data['faqs'] = $this->faqs_model->get_all_faqs();
        $data['lang_search_column'] = 2;
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/faqs/faqs', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update faqs
     */
    public function update_faqs($id)
    {

        $data['title'] = trans("update_faqs");

        //find faqs
        $data['faqs'] = $this->faqs_model->get_faq($id);
        
        //faqs not found
        if (empty($data['faqs'])) {
            redirect($this->agent->referrer());
        }

        $data['categories'] = $this->category_model->get_categories_by_lang($data['faqs']->lang_id);
        
		$data['category_id'] = '';
		$data['subcategory_id'] = '';
 
        $data['category_id'] = $data['faqs']->category_id;
        $data['subcategory_id'] =  $data['faqs']->subcategory_id;

		$data['subcategories'] = $this->category_model->get_all_subcategories_by_parent_id($data['category_id']);
        
        
		$data['posts'] = $this->post_admin_model->get_live_posts();
		$data['post_id'] = $this->post_admin_model->get_live_posts($data['faqs']->post_id);

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/faqs/update', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update faqs Post
     */
    public function update_faqs_post()
    {
        
        //validate inputs
        $this->form_validation->set_rules('title', trans("title"), 'required|xss_clean');
        $this->form_validation->set_rules('questions[]', trans("question"), 'xss_clean');
        $this->form_validation->set_rules('answers[]', trans("answer"), 'xss_clean');
        $this->form_validation->set_rules('category_id', trans("category_id"), 'xss_clean');
        $this->form_validation->set_rules('subcategory_id', trans("subcategory_id"), 'xss_clean');
        $this->form_validation->set_rules('post_id', trans("post_id"), 'xss_clean');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->faqs_model->input_values());
            redirect($this->agent->referrer());
        } else {
            //get id
            $id = $this->input->post('id', true);
            if ($this->faqs_model->update($id)) {
                $this->session->set_flashdata('success', trans("faqs") . " " . trans("msg_suc_updated"));
                redirect(admin_url() . 'faqs');
            } else {
                $this->session->set_flashdata('form_data', $this->faqs_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Delete faqs Post
     */
    public function delete_faqs_post()
    {

        $id = $this->input->post('id', true);

        $faqs = $this->faqs_model->get_faq($id);

        if (empty($faqs)) {
            redirect($this->agent->referrer());
        }

        if ($this->faqs_model->delete($id)) {
            $this->session->set_flashdata('success', trans("faqs") . " " . trans("msg_suc_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

}
