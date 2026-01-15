<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_controller extends Home_Core_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Profile Page
	 */
	public function profile($slug)
	{
		get_method();
		$slug = clean_slug($slug);
		$data['user'] = $this->auth_model->get_user_by_slug($slug);
		if (empty($data["user"])) {
			redirect(lang_base_url());
		}
		$data['title'] = $data['user']->username;
		$data['description'] = $data['user']->username . " - " . $this->settings->application_name;
		$data['keywords'] = $data['user']->username . ', ' . $this->settings->application_name;

		$total_rows = $this->post_model->get_post_count_by_user($data['user']->id);

		$data["user_posts_count"] = $total_rows;
		$data["following"] = $this->profile_model->get_following_users($data['user']->id);
		$data["followers"] = $this->profile_model->get_followers($data['user']->id);

		//set paginated
		$pagination = $this->paginate(lang_base_url() . 'profile/' . $data["user"]->slug, $total_rows);
		//get posts
		$data['posts'] = $this->post_model->get_paginated_user_posts($data["user"]->id, $pagination['per_page'], $pagination['offset']);


		$this->load->view('partials/_header', $data);
		$this->load->view('profile/profile', $data);
		$this->load->view('partials/_footer');
	}

 
}
