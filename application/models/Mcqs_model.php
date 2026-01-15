<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mcqs_model extends CI_Model
{
    //input values
    public function input_values()
    {
        $data = array(
            'lang_id' => '1',
            'meta_title' => $this->input->post('meta_title', true),
            'meta_description' => $this->input->post('meta_description', true),
            'slug' => $this->input->post('slug', true),
            'question' => $this->input->post('question', true),
            'option_1' => $this->input->post('option_1', true),
            'option_2' => $this->input->post('option_2', true),
            'option_3' => $this->input->post('option_3', true),
            'option_4' => $this->input->post('option_4', true),
            'answer' => $this->input->post('answer', true),
            'explanation' => $this->input->post('explanation', true),
            'category_id' => $this->input->post('category_id', true),
            'subcategory_id' => $this->input->post('subcategory_id', true),
            'status' => $this->input->post('status', true)
        );
        return $data;
    }

    //add mcqs
    public function add()
    {
        $data = $this->input_values();
		$data["created_at"] = date('Y-m-d H:i:s');

        return $this->db->insert('mcqs', $data);
    }

    //update mcqs
    public function update($id)
    {
        //set values
        $data = $this->input_values();
        $this->db->where('id', $id);
        return $this->db->update('mcqs', $data);
    }

    //get mcqs
    public function get_mcqs()
    {
        $this->db->where('mcqs.lang_id', $this->selected_lang->id);
        $this->db->order_by('mcqs.id', 'DESC');
        $query = $this->db->get('mcqs');
        return $query->result();
    }

    //get all mcqs
    public function get_all_mcqs()
    {
        $this->db->order_by('mcqs.id', 'DESC');
        $query = $this->db->get('mcqs');
        return $query->result();
    }

    //get mcqs
    public function get_mcq($id)
    {
        $this->db->where('mcqs.id', $id);
        $this->db->limit('1'); 
        $query = $this->db->get('mcqs');
        return $query->row();
    }

    //get mcq by slug
    public function get_mcq_by_slug($slug)
    {
        $this->db->where('mcqs.question', $slug);
        $this->db->limit('1'); 
        $query = $this->db->get('mcqs');
        return $query->row();
    }

    //delete mcqs
    public function delete($id)
    {
        $mcqs = $this->get_mcqs($id);
        if (!empty($mcqs)) {
            $this->db->where('id', $id);
            return $this->db->delete('mcqs');
        } else {
            return false;
        }
    }

    public function get_mcqs_level_wise($category_id,  $limit = null , $offset = null, $count = false)
{
    if ($count) {
        $this->db->select('COUNT(*) as total');
    } else {
        $this->db->select('mcqs.id, mcqs.question, mcqs.slug, mcqs.answer, mcqs.explanation, mcqs.option_1,
            mcqs.option_2, mcqs.option_3, mcqs.option_4');
    }

    $this->db->from($this->db->dbprefix('mcqs'));
    $this->db->group_start();	
    $this->db->where('mcqs.category_id', $category_id);
    $this->db->or_where('mcqs.subcategory_id', $category_id); 
    $this->db->group_end();
    $this->db->where('mcqs.status', '1');

    if (!$count && isset($limit) && isset($offset)) {
        $this->db->limit($limit, $offset);
    }

    $query = $this->db->get();

    if ($count) {
        $row = $query->row();
        return $row ? (int)$row->total : 0;
    }

    return   $query->result();
}


    public function get_mcq_questions($filters)
    {
        
        if ($filters['category_id']) {  
		    $this->db->where('mcqs.category_id', $filters['category_id']);
		}

        if ($filters['subcategory_id']) {  
		    $this->db->where('mcqs.subcategory_id', $filters['subcategory_id']);
		}

        if ($filters['limit']) {  
            $this->db->limit($filters['limit']);
		}
    
        $this->db->where('mcqs.status', '1');
        $query = $this->db->get('mcqs');
        return $query->result();
    }

}
