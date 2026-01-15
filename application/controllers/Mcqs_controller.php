<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Mcqs_controller extends Admin_Core_Controller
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
     * Add mcqs
     */
    public function add_mcqs()
    {
        
        $data['title'] = trans("add_mcqs");
		$data['master_categories'] = $this->mcqcategory_model->get_mcq_master_categories();
		$data['top_categories'] = $this->mcqcategory_model->get_categories();
        
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/mcqs/add', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add mcqs Post
     */
    public function add_mcqs_post()
    { 
        //validate inputs
        $this->form_validation->set_rules('question', trans("question"), 'required|xss_clean');
        $this->form_validation->set_rules('category_id', trans("category_id"), 'required|xss_clean');
        $this->form_validation->set_rules('subcategory_id', trans("subcategory_id"), 'required|xss_clean');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->mcqs_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->mcqs_model->add()) {
                $this->session->set_flashdata('success', trans("mcqs") . " " . trans("msg_suc_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->mcqs_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * mcqs
     */
    public function mcqs()
    {
        $data['title'] = trans("mcqs");
        $data['mcqs'] = $this->mcqs_model->get_all_mcqs();
        $data['lang_search_column'] = 2;
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/mcqs/mcqs', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update mcqs
     */
    public function update_mcqs($id)
    {

        $data['title'] = trans("update_mcqs");

        //find mcqs
        $data['mcqs'] = $this->mcqs_model->get_mcq($id);
        
        //mcqs not found
        if (empty($data['mcqs'])) {
            redirect($this->agent->referrer());
        }

        $data['categories'] = $this->mcqcategory_model->get_categories_by_lang($data['mcqs']->lang_id);
        
		$data['category_id'] =  $data['subcategory_id'] = ''; 

		// $category_array = get_mcq_category_array($data['mcqs']->category_id);
        
		$data['category_id'] = $data['mcqs']->category_id;
		
        $data['subcategory_id'] =  $data['mcqs']->subcategory_id;

        
		$data['subcategories'] = $this->mcqcategory_model->get_all_subcategories_by_parent_id($data['category_id']); 
 
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/mcqs/update', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update mcqs Post
     */
    public function update_mcqs_post()
    {
        //validate inputs
        
        $this->form_validation->set_rules('question', trans("question"), 'required|xss_clean');
        $this->form_validation->set_rules('category_id', trans("category_id"), 'required|xss_clean');
        $this->form_validation->set_rules('subcategory_id', trans("subcategory_id"), 'required|xss_clean');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->mcqs_model->input_values());
            redirect($this->agent->referrer());
        } else {
            //get id
            $id = $this->input->post('id', true);

            if ($this->mcqs_model->update($id)) {
                $this->session->set_flashdata('success', trans("mcqs") . " " . trans("msg_suc_updated"));
                redirect(admin_url() . 'mcqs');
            } else {
                $this->session->set_flashdata('form_data', $this->mcqs_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Delete mcqs Post
     */
    public function delete_mcqs_post()
    {

        $id = $this->input->post('id', true);

        $mcqs = $this->mcqs_model->get_mcqs($id);

        if (empty($mcqs)) {
            redirect($this->agent->referrer());
        }

        if ($this->mcqs_model->delete($id)) {
            $this->session->set_flashdata('success', trans("mcqs") . " " . trans("msg_suc_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

}
