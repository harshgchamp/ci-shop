<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tagging_controller extends Admin_Core_Controller
{
    public function __construct()
    {
        
        parent::__construct();

        //check auth
        if (!is_admin() && !is_author()) {
            redirect('login');
        }
    }


    public function search()
    {
        $q = $this->input->post('q');
        $results = $this->tagging_model->searchTags($q);
        echo json_encode($results);
    }
    

    /**
     * tagging
     */
    public function tagging()
    {
        prevent_author();
        
        $data['title'] = trans("tagging");
        $data['tagging'] = $this->tagging_model->get_all_tagging();
        $data['lang_search_column'] = 2;


        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/tagging/tagging', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add tagging Post
     */
    public function add_tagging_post()
    {
        prevent_author();

        //validate inputs
        $this->form_validation->set_rules('name', trans("name"), 'required|xss_clean|max_length[200]');
        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors_form', validation_errors());
            $this->session->set_flashdata('form_data', $this->tagging_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->tagging_model->add_tagging()) {
                //last id
                $last_id = $this->db->insert_id();
                //update slug
                $this->tagging_model->update_slug($last_id);
                $this->session->set_flashdata('success_form', trans("tagging") . " " . trans("msg_suc_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->tagging_model->input_values());
                $this->session->set_flashdata('error_form', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Update tagging
     */
    public function update_tagging($id)
    {
        prevent_author();

        $data['title'] = trans("update_tagging");  
        $data['tagging'] = $this->tagging_model->get_tagging($id);

        if (empty($data['tagging'])) {
            redirect($this->agent->referrer());
        }

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/tagging/update_tagging', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update tagging Post
     */
    public function update_tagging_post()
    {
        prevent_author();
        
        //validate inputs
        $this->form_validation->set_rules('name', trans("name"), 'required|xss_clean|max_length[200]');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            redirect($this->agent->referrer());
        } else {
            //tagging id
            $id = $this->input->post('id', true);
            $redirect_url = $this->input->post('redirect_url', true);
            if ($this->tagging_model->update_tagging($id)) {

                //update slug
                $this->tagging_model->update_slug($id);
                $this->session->set_flashdata('success', trans("tagging") . " " . trans("msg_suc_updated"));

                if (!empty($redirect_url)) {
                    redirect($redirect_url);
                } else {
                    redirect(admin_url() . 'tagging');
                }

            } else {
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Delete tagging Post
     */
    public function delete_tagging_post()
    {
        prevent_author();

        $id = $this->input->post('id', true);

        //check tagging posts
        if ($this->tagging_model->get_post_count_by_tagging($id) > 0) {
            $this->session->set_flashdata('error', trans("msg_delete_tagging"));
            exit();
        }

        if ($this->tagging_model->delete_tagging($id)) {
            $this->session->set_flashdata('success', trans("tagging") . " " . trans("msg_suc_deleted"));
            exit();
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
            exit();
        }
    }

}
