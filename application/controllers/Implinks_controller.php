<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Implinks_controller extends Admin_Core_Controller
{
    private $implinks_areas;

    public function __construct()
    {
        parent::__construct(); 

        //check auth
        if (!is_admin()) {
            redirect('login');
        }
    }


    /**
     * Add implinks
     */
    public function add_implinks()
    {
        $data['title'] = trans("add_implinks");       
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/implinks/add', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add implinks Post
     */
    public function add_implinks_post()
    { 
        //validate inputs  
        $this->form_validation->set_rules('link_text', trans("text"), 'required|xss_clean');
        $this->form_validation->set_rules('link_url', trans("url"), 'required|xss_clean'); 
        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->implinks_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->implinks_model->add()) {
                $this->session->set_flashdata('success', trans("implinks") . " " . trans("msg_suc_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->implinks_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * implinks
     */
    public function implinks()
    {
        $data['title'] = trans("implinks"); 
        $data['implinks'] = $this->implinks_model->get_all_implinks();
        $data['lang_search_column'] = 2;
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/implinks/index', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update implinks
     */
    public function update_implinks($id)
    {

        $data['title'] = trans("update_implinks");

        //find implinks
        $data['implinks'] = $this->implinks_model->get_implinks($id); 
        
        //implinks not found
        if (empty($data['implinks'])) {
            redirect($this->agent->referrer());
        }
 
         
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/implinks/update', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update implinks Post
     */
    public function update_implinks_post()
    {
        
        //validate inputs
        $this->form_validation->set_rules('link_text', trans("text"), 'required|xss_clean');
        $this->form_validation->set_rules('link_url', trans("url"), 'required|xss_clean'); 

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->implinks_model->input_values());
            redirect($this->agent->referrer());
        } else {
            //get id
            $id = $this->input->post('id', true);
            if ($this->implinks_model->update($id)) {
                $this->session->set_flashdata('success', trans("implinks") . " " . trans("msg_suc_updated"));
                redirect(admin_url() . 'implinks');
            } else {
                $this->session->set_flashdata('form_data', $this->implinks_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Delete implinks Post
     */
    public function delete_implinks_post()
    {

        $id = $this->input->post('id', true);

        $implinks = $this->implinks_model->get_implinks($id);

        if (empty($implinks)) {
            redirect($this->agent->referrer());
        }

        if ($this->implinks_model->delete($id)) {
            $this->session->set_flashdata('success', trans("implinks") . " " . trans("msg_suc_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

}
