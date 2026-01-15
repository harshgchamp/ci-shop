<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Footlinks_controller extends Admin_Core_Controller
{
    private $footlinks_areas;

    public function __construct()
    {
        parent::__construct(); 

        //check auth
        if (!is_admin()) {
            redirect('login');
        }
        
        $this->footlinks_areas = array('2' => 'Column 2', '3' => 'Column 3', '4' => 'Column 4');
    }


    /**
     * Add footlinks
     */
    public function add_footlinks()
    {
        $data['title'] = trans("add_footlinks");  
		$data['footlinks_areas'] = $this->footlinks_areas;        
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/footlinks/add', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add footlinks Post
     */
    public function add_footlinks_post()
    { 
        //validate inputs
        $this->form_validation->set_rules('footlinks_areas_id', trans("footlinks"), 'required|xss_clean'); 
        $this->form_validation->set_rules('heading', trans("heading"), 'required|xss_clean');
        $this->form_validation->set_rules('link_text', trans("text"), 'required|xss_clean');
        $this->form_validation->set_rules('link_url', trans("url"), 'required|xss_clean'); 
        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->footlinks_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->footlinks_model->add()) {
                $this->session->set_flashdata('success', trans("footlinks") . " " . trans("msg_suc_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->footlinks_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * footlinks
     */
    public function footlinks()
    {
        $data['title'] = trans("footlinks");
		$data['footlinks_areas'] = $this->footlinks_areas;    
        $data['footlinks'] = $this->footlinks_model->get_all_footlinks();
        $data['lang_search_column'] = 2;
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/footlinks/index', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update footlinks
     */
    public function update_footlinks($id)
    {

        $data['title'] = trans("update_footlinks");

        //find footlinks
        $data['footlinks'] = $this->footlinks_model->get_footlinks($id);
		$data['footlinks_areas'] = $this->footlinks_areas;    
        
        //footlinks not found
        if (empty($data['footlinks'])) {
            redirect($this->agent->referrer());
        }
 
         
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/footlinks/update', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update footlinks Post
     */
    public function update_footlinks_post()
    {
        
        //validate inputs
        
        $this->form_validation->set_rules('footlinks_areas_id', trans("footlinks"), 'required|xss_clean'); 
        $this->form_validation->set_rules('heading', trans("heading"), 'required|xss_clean');
        $this->form_validation->set_rules('link_text', trans("text"), 'required|xss_clean');
        $this->form_validation->set_rules('link_url', trans("url"), 'required|xss_clean'); 

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->footlinks_model->input_values());
            redirect($this->agent->referrer());
        } else {
            //get id
            $id = $this->input->post('id', true);
            if ($this->footlinks_model->update($id)) {
                $this->session->set_flashdata('success', trans("footlinks") . " " . trans("msg_suc_updated"));
                redirect(admin_url() . 'footlinks');
            } else {
                $this->session->set_flashdata('form_data', $this->footlinks_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Delete footlinks Post
     */
    public function delete_footlinks_post()
    {

        $id = $this->input->post('id', true);

        $footlinks = $this->footlinks_model->get_footlinks($id);

        if (empty($footlinks)) {
            redirect($this->agent->referrer());
        }

        if ($this->footlinks_model->delete($id)) {
            $this->session->set_flashdata('success', trans("footlinks") . " " . trans("msg_suc_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

}
