<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Footlinks_model extends CI_Model
{
    //input values
    public function input_values()
    {
        $footlinks_areas_id = $this->input->post('footlinks_areas_id', true);
        $heading = $this->input->post('heading', true);
        $link_text = $this->input->post('link_text', true);
        $link_url = $this->input->post('link_url', true);
        $link_order = $this->input->post('link_order', true);
 
        // Prepare an array of footlinks 
                $data = [ 
                    'footlinks_areas_id' => $footlinks_areas_id,
                    'heading' => $heading,
                    'link_text' => $link_text,
                    'link_url' => $link_url, 
                    'link_order' => $link_order, 
                    'created_at' => date('Y-m-d H:i:s'),
                ];

        return $data;
    }

    // Add footlinks to the database
    public function add()
    {
        // Get the footlinks data
        $data = $this->input_values();

        // Check if there is data to insert
        if (!empty($data)) {
            return $this->db->insert('footlinks', $data);  
        }

        return false; // Return false if no data
    }

    //update footlinks
    public function update($id)
    {
        //set values
        $data = $this->input_values();
        $this->db->where('id', $id);
        return $this->db->update('footlinks', $data);
    }
 

    //get all footlinks
    public function get_all_footlinks()
    {
        $this->db->order_by('link_order', 'ASC');
        $this->db->order_by('link_text', 'ASC');
        $query = $this->db->get('footlinks');
        return $query->result();
    } 

    //get footlinks
    public function get_footlinks($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('footlinks');
        return $query->row();
    } 

    //delete footlinks
    public function delete($id)
    {
        $footlinks = $this->get_footlinks($id);
        if (!empty($footlinks)) {
            $this->db->where('id', $id);
            return $this->db->delete('footlinks');
        } else {
            return false;
        }
    }
}
