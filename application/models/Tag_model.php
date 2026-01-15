<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tag_model extends CI_Model
{
    //add post tags
    public function add_post_tags($post_id)
    {
        //tags
        $tags_array =  $this->input->post('tags'); 
        if (!empty($tags_array)) {
            foreach ($tags_array as $tag) {  
                    $data = array(
                        'post_id' => $post_id,
                        'tag_id' => trim($tag), 
                    ); 

                    //insert tag
                    $this->db->insert('tags', $data); 
            }
        }
    }

    //update post tags
    public function update_post_tags($post_id)
    {
        //delete old tags
        $this->delete_post_tags($post_id);

 
        $tags_array =  $this->input->post('tags');
 
        if (!empty($tags_array)) {
            foreach ($tags_array as $tag) {
                    $data = array(
                        'post_id' => $post_id,
                        'tag_id' => trim($tag),  
                    ); 
                    //insert tag
                    $this->db->insert('tags', $data); 
            }
        }
    }

    //get random tags
    public function get_random_tags()
    {
        $this->db->join('posts', 'posts.id = tags.post_id');
        $this->db->join('users', 'posts.user_id = users.id');
        $this->db->select('tags.tag_slug, tags.tag');
        $this->db->group_by('tags.tag_slug, tags.tag');
        $this->db->where('posts.status', 1);
        $this->db->where('posts.lang_id', $this->selected_lang->id);
        $this->db->where('posts.visibility', 1);
        $this->db->order_by('rand()');
        $this->db->limit(15);
        $query = $this->db->get('tags');
        return $query->result();
    }

    //get tags
    // public function get_tags()
    // {
    //     $this->db->join('posts', 'posts.id = tags.post_id');
    //     $this->db->join('users', 'posts.user_id = users.id');
    //     $this->db->select('tags.tag_slug, tags.tag');
    //     $this->db->group_by('tags.tag_slug, tags.tag');
    //     $this->db->order_by('tags.tag');
    //     $this->db->where('posts.status', 1);
    //     $this->db->where('posts.lang_id', $this->selected_lang->id);
    //     $this->db->where('posts.visibility', 1);
    //     $query = $this->db->get('tags');
    //     return $query->result();
    // }

    //get sitemap tags
    public function get_sitemap_tags()
    {
        $this->db->join('posts', 'posts.id = tags.post_id');
        $this->db->join('users', 'posts.user_id = users.id');
        $this->db->select('tags.tag_slug, tags.tag');
        $this->db->group_by('tags.tag_slug, tags.tag');
        $this->db->order_by('tags.tag');
        $this->db->where('posts.status', 1);
        $this->db->where('posts.visibility', 1);
        $query = $this->db->get('tags');
        return $query->result();
    }

    //get tag
    public function get_tag($tag_slug)
    {
        $this->db->join('tags', 'tagging.id = tags.tag_id','left');
        $this->db->join('posts', 'posts.id = tags.post_id','left');
        $this->db->select('tagging.*');
        $this->db->order_by('tags.id');
        $this->db->where('tagging.slug', $tag_slug); 
        $query = $this->db->get('tagging');
        return $query->row();
    }

    //get posts tags
    public function get_post_tags($post_id = null)
    {
        // Select columns 'tagging.id' and 'tagging.name'
        $this->db->select('tagging.id, tagging.name,tagging.slug');
        
        // Left join 'tags' table on the condition 'tags.tag_id = tagging.id'
        $this->db->join('tags', 'tags.tag_id = tagging.id', 'left');
        
        // If a post_id is provided, filter by the 'tags.post_id' column
        if ($post_id) {
            $this->db->where('tags.post_id', $post_id);
        }
        
        // Use GROUP BY to ensure distinct 'tagging.id' and 'tagging.name'
        $this->db->group_by('tagging.id, tagging.name');
        
        // Execute the query on the 'tagging' table
        $query = $this->db->get('tagging');
        
        // Return the result as an array of objects
        return $query->result();
    }



    //delete tags
    public function delete_post_tags($post_id)
    {
        //find tags
        $tags = $this->get_post_tags($post_id); 

        if (!empty($tags)) {
            foreach ($tags as $tag) {
                //delete
                $this->db->where('tag_id', $tag->id);
                $this->db->where('post_id', $post_id);
                $this->db->delete('tags');
            }
        }
    }
}
