<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Implinks_model extends CI_Model
{
    //input values
    public function input_values()
    {  
        $link_text = $this->input->post('link_text', true);
        $link_url = $this->input->post('link_url', true);
        $link_order = $this->input->post('link_order', true);
 
        // Prepare an array of implinks 
                $data = [  
                    'link_text' => $link_text,
                    'link_url' => $link_url, 
                    'link_order' => $link_order, 
                    'created_at' => date('Y-m-d H:i:s'),
                ];

        return $data;
    }

    // Add imp links to the database
    public function add()
    {
        // Get the imp links data
        $data = $this->input_values();

        // Check if there is data to insert
        if (!empty($data)) {
            return $this->db->insert('implinks', $data);  
        }

        return false; // Return false if no data
    }

    //update imp links
    public function update($id)
    {
        //set values
        $data = $this->input_values();
        $this->db->where('id', $id);
        return $this->db->update('implinks', $data);
    }
 

    //get all imp links
    public function get_all_implinks()
    {
        $this->db->order_by('link_order', 'ASC');
        $this->db->order_by('link_text', 'ASC');
        $query = $this->db->get('implinks');
        return $query->result();
    } 

    //get imp links
    public function get_implinks($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('implinks');
        return $query->row();
    } 

    //delete imp links
    public function delete($id)
    {
        $implinks = $this->get_implinks($id);
        if (!empty($implinks)) {
            $this->db->where('id', $id);
            return $this->db->delete('implinks');
        } else {
            return false;
        }
    }
}
