<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tagging_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'lang_id' => '1', 
			'name' => $this->input->post('name', true),
			'slug' => $this->input->post('slug', true),  
			'meta_title' => $this->input->post('meta_title', true),
			'meta_description' => $this->input->post('meta_description', true),
			'keywords' => $this->input->post('keywords', true), 
			'short_description' => $this->input->post('short_description', false), 
			'description' => $this->input->post('description', false), 
			'status' => $this->input->post('status', true) ,
		);
		return $data;
	}

	//add tagging
	public function add_tagging()
	{
		$data = $this->input_values();

		if (!empty($data["slug"])) {
			$data["slug"] = remove_special_characters(trim($data["slug"]), true);
		} else {
			$data["slug"] = str_slug(trim($data["name"]));
		}
 
		$data['created_at'] = date('Y-m-d H:i:s');

		return $this->db->insert('tagging', $data);
	}
 
	//update slug
	 

	//get tagging
	public function get_tagging($id)
	{
		$this->db->where('id', $id);
		$query = $this->db->get('tagging');
		return $query->row();
	}
  

	//get all top tagging
	public function get_all_tagging()
	{ 
		$this->db->order_by('id');
		$query = $this->db->get('tagging');
		return $query->result();
	}
  

	//update tagging
	public function update_tagging($id)
	{
		$data = $this->input_values();
		
		if (empty($data["slug"])) {
			$data["slug"] = str_slug($data["name"]);
		}
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', $id);
		return $this->db->update('tagging', $data);
	}
 

	//delete tagging
	public function delete_tagging($id)
	{
		$tagging = $this->get_tagging($id);

		if (!empty($tagging)) {
			$this->db->where('id', $id);
			return $this->db->delete('tagging');
		} else {
			return false;
		}
	}
 
	public function update_slug($id)
	{
		$tagging = $this->get_tagging($id);

		if (empty($tagging->slug) || $tagging->slug == "-") {
			$data = array(
				'slug' => $tagging->id
			);
			$this->db->where('id', $id);
			$this->db->update('tagging', $data);
		} else {
			if ($this->check_is_slug_unique($tagging->slug, $id) == true) {
				$data = array(
					'slug' => $tagging->slug . "-" . $tagging->id
				);

				$this->db->where('id', $id);
				$this->db->update('tagging', $data);
			}
		}
	}

	//check slug
	public function check_is_slug_unique($slug, $id)
	{
		$this->db->where('tagging.slug', $slug);
		$this->db->where('tagging.id !=', $id);
		$query = $this->db->get('tagging');
		if ($query->num_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}


	public function get_post_count_by_tagging($id)
	{
		return $this->db
			->select('COUNT(*) as total')
			->where('tags.tag_id', $id)
			->get('tags')
			->row()
			->total;
	}

	public function searchTags($q)
	{
		$this->db->select('DISTINCT(name) as name');
		$this->db->like('name', $q);
		$query = $this->db->get('tagging');
		return $query->result();
	}

}
