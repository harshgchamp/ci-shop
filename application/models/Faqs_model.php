<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faqs_model extends CI_Model
{
    //input values
    public function input_values()
    {
        // Fetch input arrays for questions and answers
        $questions = $this->input->post('questions', true);
        $answers = $this->input->post('answers', true);

        // Validate arrays
        if (!is_array($questions) || !is_array($answers)) {
            return []; // Return an empty array if invalid
        }

        // Prepare an array of FAQs
        $data = [];
        foreach ($questions as $key => $question) {
            // Ensure the question has a corresponding answer
            if (isset($answers[$key])) {
                $data[] = [
                    'lang_id' => '1', // Example static lang_id
                    'title' => $this->input->post('title', true),
                    'question' => $question,
                    'answer' => $answers[$key],
                    'category_id' => $this->input->post('category_id', true),
                    'subcategory_id' => $this->input->post('subcategory_id', true),
                    'post_id' => $this->input->post('post_id', true),
                    'status' => $this->input->post('status', true),
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        return $data;
    }

    // Add FAQs to the database
    public function add()
    {
        // Get the FAQs data
        $data = $this->input_values();

        // Check if there is data to insert
        if (!empty($data)) {
            return $this->db->insert_batch('faqs', $data); // Insert multiple rows
        }

        return false; // Return false if no data
    }

    //update faqs
    public function update($id)
    {
        //set values
        $data = $this->input_values();
        $this->db->where('id', $id);
        return $this->db->update('faqs', $data[0]);
    }

    //get faqs
    public function get_faqs( $category_id = null , $subcategory_id = null , $post_id  = null )
    {
        
		$this->db->select("faqs.id, faqs.question, faqs.answer, faqs.title");
        $this->db->where('faqs.lang_id', $this->selected_lang->id);
        if ($category_id) {
            $this->db->where('category_id', $category_id); 
        }
        if ($subcategory_id) {
            $this->db->where('subcategory_id', $subcategory_id); 
        }
        if ($post_id) {
            $this->db->where('post_id', $post_id); 
        }
        $this->db->order_by('faqs.id', 'DESC');
        $query = $this->db->get('faqs');
        return $query->result();
    }

    //get all faqs
    public function get_all_faqs()
    {
        $this->db->order_by('faqs.id', 'DESC');
        $query = $this->db->get('faqs');
        return $query->result();
    } 

    //get faqs
    public function get_faq($id)
    {
        $this->db->where('faqs.id', $id);
        $query = $this->db->get('faqs');
        return $query->row();
    } 

    //delete faqs
    public function delete($id)
    {
        $faqs = $this->get_faq($id);
        if (!empty($faqs)) {
            $this->db->where('id', $id);
            return $this->db->delete('faqs');
        } else {
            return false;
        }
    }
}
