<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mcqcategory_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'lang_id' => '1',
			'name' => $this->input->post('name', true),
			'slug' => $this->input->post('slug', true),
			'meta_title' => $this->input->post('meta_title', true),
			'category_id' => $this->input->post('category_id', true),
			'parent_id' => $this->input->post('parent_id', true),
			'meta_description' => $this->input->post('meta_description', true),
			'keywords' => $this->input->post('keywords', true),
			'category_order' => $this->input->post('category_order', true),
			'short_description' => $this->input->post('short_description', false),
			'description' => $this->input->post('description', false),
			'show_on_frontend' =>  $this->input->post('show_on_frontend', false),
		);
		return $data;
	}

	//add category
	public function add_category()
	{
		$data = $this->input_values();

		if (!empty($data["slug"])) {
			//slug for title
			$data["slug"] = remove_special_characters(trim($data["slug"]), true);
		} else {
			$data["slug"] = str_slug(trim($data["name"]));
		}

		$data['created_at'] = date('Y-m-d H:i:s');

		return $this->db->insert('mcqcategories', $data);
	}

	//add subcategory
	public function add_subcategory()
	{
		$data = $this->input_values();

		if (!empty($data["slug"])) {
			//slug for title
			$data["slug"] = remove_special_characters(trim($data["slug"]), true);
		} else {
			$data["slug"] = str_slug(trim($data["name"]));
		}

		$data['created_at'] = date('Y-m-d H:i:s');

		return $this->db->insert('mcqcategories', $data);
	}

	//update slug
	public function update_slug($id)
	{
		$category = $this->get_category($id);

		if (empty($category->slug) || $category->slug == "-") {
			$data = array(
				'slug' => $category->id
			);
			$this->db->where('id', $id);
			$this->db->update('mcqcategories', $data);
		} else {
			if ($this->check_is_slug_unique($category->slug, $id) == true) {
				$data = array(
					'slug' => $category->slug . "-" . $category->id
				);

				$this->db->where('id', $id);
				$this->db->update('mcqcategories', $data);
			}
		}
	}

	//check slug
	public function check_is_slug_unique($slug, $id)
	{
		$this->db->where('mcqcategories.slug', $slug);
		$this->db->where('mcqcategories.id !=', $id);
		$query = $this->db->get('mcqcategories');
		if ($query->num_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}


	//get category
	public function get_category($id)
	{
		$this->db->where('id', $id);
		$query = $this->db->get('mcqcategories');
		return $query->row();
	}

	//get category by slug
	public function get_category_by_slug($slug)
	{
		$this->db->where('slug', $slug);
		$query = $this->db->get('mcqcategories');
		return $query->row();
	}

	//check category slug
	public function check_category_slug($slug, $id)
	{
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('mcqcategories');
		return $query->row();
	}

	//get all top categories
	public function get_all_categories($order_by = null, $sort_order = null)
	{
		$this->db->where('parent_id', 0);
		if ($order_by) {
			$this->db->order_by($order_by,$sort_order);
		} else {
			$this->db->order_by('category_order');
		}

		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get sitemap categories
	public function get_sitemap_categories()
	{
		$this->db->select('mcqcategories.*, mcqcategories.parent_id as category_parent_id, (SELECT slug FROM mcqcategories WHERE id = category_parent_id) as parent_slug');
		$this->db->order_by('category_order');
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get top categories
	public function get_categories()
	{
		$this->db->select('mcqcategories.*, mcqcategories.parent_id as category_parent_id, (SELECT slug FROM mcqcategories WHERE id = category_parent_id) as parent_slug');
		$this->db->where('mcqcategories.lang_id', $this->selected_lang->id);
		// $this->db->where('parent_id', 0);
		$this->db->order_by('category_order');
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	public function get_mcq_master_categories()
	{
		$this->db->select('categories.id,categories.name'); 
		$this->db->where('is_mcq_cat', 1);
		$this->db->order_by('name','asc');
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get top categories
	public function get_categories_by_lang($lang_id)
	{
		$this->db->select('mcqcategories.id,mcqcategories.name, mcqcategories.parent_id as category_parent_id, (SELECT slug FROM mcqcategories WHERE id = category_parent_id) as parent_slug');
		$this->db->where('mcqcategories.lang_id', $lang_id);
		// $this->db->where('parent_id', 0);
		$this->db->order_by('category_order');
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get subcategories
	public function get_subcategories()
	{
		$this->db->select('mcqcategories.*, mcqcategories.parent_id as category_parent_id, (SELECT slug FROM mcqcategories WHERE id = category_parent_id) as parent_slug');
		$this->db->where('mcqcategories.lang_id', $this->selected_lang->id);
		$this->db->where('parent_id !=', 0);
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get all subcategories
	public function get_all_subcategories()
	{
		$this->db->where('parent_id !=', 0);
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get subcategories by id
	public function get_subcategories_by_parent_id($parent_id)
	{
		$this->db->select('mcqcategories.*, mcqcategories.parent_id as category_parent_id, (SELECT slug FROM mcqcategories WHERE id = category_parent_id) as parent_slug');
		$this->db->where('show_on_frontend', 1);
		$this->db->where('parent_id', $parent_id);
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get all subcategories by id
	public function get_all_subcategories_by_parent_id($parent_id)
	{
		$this->db->select('mcqcategories.id,mcqcategories.name, mcqcategories.parent_id as category_parent_id, (SELECT slug FROM mcqcategories WHERE id = category_parent_id) as parent_slug');
		$this->db->where('parent_id', $parent_id);
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	//get category count
	public function get_category_count()
	{
		$query = $this->db->get('mcqcategories');
		return $query->num_rows();
	}

	//update category
	public function update_category($id)
	{
		$data = $this->input_values();

		//slug for title
		if (empty($data["slug"])) {
			$data["slug"] = str_slug($data["name"]);
		}

		$this->db->where('id', $id);
		return $this->db->update('mcqcategories', $data);
	}

	//get category array
	public function get_category_array($id)
	{
		$category = $this->get_category($id);
		
		$tree = array(
			'parent_category' => '',
			'subcategory' => ''
		);
		
		if (!empty($category)) {
			if ($category->parent_id == 0) {
				$tree['parent_category'] = $category;
			} else {
				$parent = $this->get_category($category->parent_id);
				$tree['parent_category'] = $parent;
				$tree['subcategory'] = $category;
			}
		}
		return $tree;
	}

	public function get_category_tree($id)
	{
		$tree = array();
		$category = $this->get_category($id);
		if ($category->parent_id == 0) {
			array_push($tree, $category->id);
			$subcategories = $this->get_subcategories_by_parent_id($category->id);
			foreach ($subcategories as $subcategory) {
				array_push($tree, $subcategory->id);
			}
		} else {
			array_push($tree, $category->id);
		}
		return $tree;
	}

	public function get_category_tree_ids_string($id)
	{
		$tree = $this->get_category_tree($id);
		$ids = '';
		foreach ($tree as $item) {
			$ids .= $item . ", ";
		}
		$ids = trim($ids);
		$ids = trim($ids, ',');
		return $ids;
	}

	//delete category
	public function delete_category($id)
	{
		$category = $this->get_category($id);

		if (!empty($category)) {
			$this->db->where('id', $id);
			return $this->db->delete('mcqcategories');
		} else {
			return false;
		}
	}

	public function get_mcq_sub_categories( $mcq_category_id = null, $table_view = false, $order_by = null, $sort_order = null)
	{
		$this->db->select('mcqcategories.id, mcqcategories.name, mcqcategories.slug');
	 
		$this->db->from('mcqcategories');  

		
		
		if ($table_view) {
			$this->db->where('mcqcategories.show_on_frontend', 1);
			$this->db->where('mcqcategories.parent_id', $mcq_category_id);
		} else {
			$this->db->where('mcqcategories.id', $mcq_category_id);
		}
		
		if ($order_by) {
			$this->db->order_by($order_by,$sort_order);
		}

		$query = $this->db->get();
		return $result = $query->result(); 

	}

	public function has_mcq_Level($category_id) {
		$this->db->where('mcqcategories.parent_id', $category_id);
		$query = $this->db->get('mcqcategories');
		if ($query->num_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function get_mcq_categories( $mcq_category_id = null, $table_view = false, $order_by = null, $sort_order = null)
	{
		$this->db->select('mcqcategories.id, mcqcategories.name, mcqcategories.slug');
	 
		$this->db->from('mcqcategories'); 
		
		if ($table_view) {
			$this->db->where('mcqcategories.show_on_frontend', 1);
			$this->db->where('mcqcategories.category_id', $mcq_category_id);
			$this->db->where('mcqcategories.parent_id', 0);
		}
		
		if ($order_by) {
			$this->db->order_by($order_by,$sort_order);
		}

		$query = $this->db->get();
		return $result = $query->result(); 

	}

	public function get_mcq_subcategories_by_category_id($category_id)
	{
		$this->db->select('mcqcategories.id,mcqcategories.name ');
		$this->db->where('category_id', $category_id);
		$this->db->order_by('mcqcategories.id','desc');
		$query = $this->db->get('mcqcategories');
		return $query->result();
	}

	public function get_all_category_details($category_id) {
        $categories = [];
        $processed_ids = []; // Track processed IDs to avoid duplicates
        $ancestor_ids = []; // Store parent_ids for sibling lookup
        
        // Step 1: Collect ancestors (including the given category, excluding parent_id = 0)
        $this->collect_category_ancestors($category_id, $categories, $processed_ids, $ancestor_ids);
        
        // Step 2: Collect siblings for each ancestor (excluding parent_id = 0)
        foreach ($ancestor_ids as $parent_id) {
            if ($parent_id != 0) { // Only process non-root parent_ids
                $this->collect_category_siblings($parent_id, $categories, $processed_ids);
            }
        }
        
        return $categories; // Return array of stdClass objects
    }
    
    private function collect_category_ancestors($cat_id, &$categories, &$processed_ids, &$ancestor_ids) {
        // Query to get id, name, slug, and parent_id of the current category
        $this->db->select('id, name, slug, parent_id');
        $this->db->where('id', $cat_id);
        $query = $this->db->get('mcqcategories');
        $category = $query->row();
        
        // If category exists and not already processed, add as stdClass object
        if ($category && !in_array($category->id, $processed_ids)) {
            $category_obj = new stdClass();
            $category_obj->id = $category->id;
            $category_obj->name = $category->name;
            $category_obj->slug = $category->slug;
            $categories[] = $category_obj;
            $processed_ids[] = $category->id;
            $ancestor_ids[] = $category->parent_id; // Store parent_id for sibling lookup
            
            // If parent_id is not 0, continue up the hierarchy
            if ($category->parent_id != 0) {
                $this->collect_category_ancestors($category->parent_id, $categories, $processed_ids, $ancestor_ids);
            }
        }
    }
    
    private function collect_category_siblings($parent_id, &$categories, &$processed_ids) {
        // Query to get id, name, slug of all categories with the given parent_id
        $this->db->select('id, name, slug');
        $this->db->where('parent_id', $parent_id);
        $query = $this->db->get('mcqcategories');
        $siblings = $query->result();
        
        // Add each sibling as stdClass object if not already processed
        foreach ($siblings as $sibling) {
            if (!in_array($sibling->id, $processed_ids)) {
                $category_obj = new stdClass();
                $category_obj->id = $sibling->id;
                $category_obj->name = $sibling->name;
                $category_obj->slug = $sibling->slug;
                $categories[] = $category_obj;
                $processed_ids[] = $sibling->id;
            }
        }
    }

}
