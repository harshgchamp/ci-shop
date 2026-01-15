<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Home_controller extends Home_Core_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->comment_limit = 5;
		$this->mcqs_limit = $this->general_settings->pagination_per_page;
	}

	/**
	 * Index Page
	 */
	public function index()
	{
		get_method();
		$data['meta_title'] = $this->settings->home_title;
		$data['meta_description'] = $this->settings->site_description;
		$data['keywords'] = $this->settings->keywords; 

		//slider posts
		$this->slider_posts = get_cached_data('slider_posts');
		if (empty($this->slider_posts)) {
			$this->slider_posts = $this->post_model->get_slider_posts();
			set_cache_data('slider_posts', $this->slider_posts);
		}

		$count_key = 'posts_count';
		$posts_key = 'posts';
		
		//posts count
		$total_rows = get_cached_data($count_key);
		if (empty($total_rows)) {
			$total_rows = $this->post_model->get_post_count();
			set_cache_data($count_key, $total_rows);
		}
		//set paginated
		$pagination = $this->paginate(lang_base_url(), $total_rows);
		$data['posts'] = get_cached_data($posts_key . '_page' . $pagination['current_page']);
		if (empty($data['posts'])) {
			$data['posts'] = $this->post_model->get_paginated_posts($pagination['per_page'], $pagination['offset'], user()->role);
			set_cache_data($posts_key . '_page' . $pagination['current_page'], $data['posts']);
		}


		$this->load->view('partials/_header', $data);
		$this->load->view('index', $data);
		$this->load->view('partials/_footer');
	}
  

	/**
	 * Contact Page
	 */
	public function contact()
	{
		
		get_method();
		$data['page'] = $this->page_model->get_page('contact-us');
		
		//check page auth
		$this->checkPageAuth($data['page']);

		if ($data['page']->page_active == 0) {
			$this->error_404();
		} else {
			$data['meta_title'] = get_page_title($data['page']);
			$data['meta_description'] = get_page_description($data['page']);
			$data['keywords'] = get_page_keywords($data['page']);
			

			$this->load->view('partials/_header', $data);
			$this->load->view('contact', $data);
			$this->load->view('partials/_footer');
		}
	}


	/**
	 * Contact Page Post
	 */
	public function contact_post()
	{
		post_method();
		//validate inputs
		$this->form_validation->set_rules('name', trans("name"), 'required|xss_clean|max_length[200]');
		$this->form_validation->set_rules('email', trans("email"), 'required|xss_clean|max_length[200]');
		$this->form_validation->set_rules('message', trans("message"), 'required|xss_clean|max_length[5000]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('errors', validation_errors());
			$this->session->set_flashdata('form_data', $this->contact_model->input_values());
			redirect($this->agent->referrer());
		} else {
			if (!$this->recaptcha_verify_request()) {
				$this->session->set_flashdata('form_data', $this->contact_model->input_values());
				$this->session->set_flashdata('error', trans("msg_recaptcha"));
				redirect($this->agent->referrer());
			} else {

				if ($this->contact_model->add_contact_message()) {
					$this->session->set_flashdata('success', trans("message_contact_success"));
					redirect($this->agent->referrer());
				} else {
					$this->session->set_flashdata('form_data', $this->contact_model->input_values());
					$this->session->set_flashdata('error', trans("message_contact_error"));
					redirect($this->agent->referrer());
				}
			}
		}
	}
 
	/**
	 * Tag Page
	 */
	public function tag($tag_slug)
	{
		get_method();
		$tag_slug = clean_slug($tag_slug);
		$data['tag'] = $this->tag_model->get_tag($tag_slug);
		
		//check tag exists
		if (empty($data['tag'])) {
			// redirect(lang_base_url());
		}

		$data['meta_title'] = html_escape($data['tag']->meta_title);
		$data['meta_description'] =  $data['tag']->meta_description;
		$data['keywords'] =    $data['tag']->keywords;

		$total_rows = $this->post_model->get_tag_post_count($tag_slug);
		//set paginated
		$pagination = $this->paginate(lang_base_url() . 'tag/' . $tag_slug, $total_rows);
		$data['get_paginated_table_posts'] = $this->post_model->get_paginated_tag_posts($tag_slug, $pagination['per_page'], $pagination['offset']);
		

		$this->load->view('partials/_header', $data);
		$this->load->view('tag', $data);
		$this->load->view('partials/_footer');
	}

	 

	/**
	 * Search Page
	 */
	public function search()
	{
		get_method();
		$q = trim($this->input->get('q', TRUE));

		$data['q'] = $q;
		$data['title'] = trans("search") . ': ' . $q;
		$data['description'] = trans("search") . ': ' . $q;
		$data['keywords'] = trans("search") . ', ' . $q;
		
		$total_rows = $this->post_model->get_search_post_count($q);
		//set paginated
		$pagination = $this->paginate(lang_base_url() . 'search', $total_rows);
		$data['posts'] = $this->post_model->get_paginated_search_posts($q, $pagination['per_page'], $pagination['offset']);
		$data['post_count'] = $total_rows;

		$this->load->view('partials/_header', $data);
		$this->load->view('search', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Dynamic Page by Name Slug
	 */
	public function any($slug)
	{
		get_method();
		$slug = clean_slug($slug);
		//index page
		if (empty($slug)) {
			redirect(lang_base_url());
		}
		if ($slug == $this->selected_lang->short_form) {
			redirect(base_url());
			exit();
		}
		

		$data['page'] = $this->page_model->get_page_by_lang($slug, $this->selected_lang->id);
		//if not exists
		if (!empty($data['page'])) {
			$this->page($data['page']);
		} else {
			$data['category'] = $this->category_model->get_category_by_slug($slug);
			if (!empty($data['category'])) {
				$this->category($data['category']);
			} else {
				$this->post($slug);
			}
		}
	}

	/**
	 * Page
	 */
	private function page($page)
	{
		$data['page'] = $page;
		//check page auth
		$this->checkPageAuth($data['page']);
		//if not exists
		if (empty($data['page']) || $data['page'] == null) {
			$this->error_404();
		} //check if page disable
		else if ($data['page']->page_active == 0 || $data['page']->link != '') {
			$this->error_404();
		} else {
			
			$data['meta_title'] = get_page_title($data['page']);
			$data['meta_description'] = get_page_description($data['page']);
			$data['keywords'] = get_page_keywords($data['page']);

			$this->load->view('partials/_header', $data);
			$this->load->view('page', $data);
			$this->load->view('partials/_footer');

		}
	}

	/**
	 * Post Page
	 */
	private function post($slug)
	{
		$slug = clean_slug($slug); 

		$data['post'] = $this->post_model->get_post($slug);
		
		//check if post exists
		if (empty($data['post'])) {
			redirect(lang_base_url());
		}

		$id = $data['post']->id;
		
		if (!auth_check() && $data['post']->need_auth == 1) {
			$this->session->set_flashdata('error', trans("message_post_auth"));
			redirect(lang_base_url() . 'login');
		}

		//check visibility
		// disable for preview code
		// if ($data['post']->visibility != 1) {
		// 	redirect(lang_base_url());
		// }

		$data['category'] = $this->category_model->get_category($data['post']->category_id);
		$data['additional_images'] = $this->post_file_model->get_post_additional_images($id);
		$data['post_user'] = $this->auth_model->get_user($data['post']->user_id);

		$key = 'related_posts_' . $id;
		$data['related_posts'] = get_cached_data($key);
		if (empty($data['related_posts'])) {
			$data['related_posts'] = $this->post_model->get_related_posts($data['post']->category_id, $id);
			set_cache_data($key, $data['related_posts']);
		}

		$key = 'post_tags_' . $id;
		$data['post_tags'] = get_cached_data($key);
		if (empty($data['post_tags'])) {
			$data['post_tags'] = $this->tag_model->get_post_tags($id);
			set_cache_data($key, $data['post_tags']);
		}

		$data['comment_count'] = $this->comment_model->post_comment_count($data["post"]->id);
		$data['comments'] = $this->comment_model->get_comments($data["post"]->id, $this->comment_limit);
		$data['comment_limit'] = $this->comment_limit;

 

		$data['page_type'] = "post";
		//set og tags 
		$data['og_url'] = generate_post_url($data['post']);
		$data['og_image'] = base_url() . $data['post']->image_mid; 

		$data['meta_title'] = xss_clean($data['post']->title);
		$data['meta_description'] = xss_clean($data['post']->meta_description);
		$data['keywords'] = xss_clean($data['post']->keywords);
		$data['canonical_url'] = xss_clean($data['post']->optional_url);
		
		// get faqs 
		$data['faqs'] =  $this->faqs_model->get_faqs(null, null, $id);

		$this->load->view('partials/_header', $data);
		$this->load->view('post/post', $data);
		$this->load->view('partials/_footer', $data);

		//increase post hit
		$this->post_model->increase_post_hit($data['post']);
	}

	/**
	 * Category Page
	 */
	private function category($category)
	{
		
		$data['category'] = $category;
		//check category exists
		if (empty($data['category'])) {
			redirect(lang_base_url());
		}
		$category_id = $data['category']->id;

		

		$data['title'] = xss_clean($data['category']->name);
		$data['meta_title'] = xss_clean($data['category']->meta_title);
		$data['meta_description'] = xss_clean($data['category']->meta_description);
		$data['keywords'] = xss_clean($data['category']->keywords);

		$key = 'posts_category_' . $category_id;
		//posts count
		$total_rows = $this->post_model->get_post_count_by_category($category_id);
		


		$parent_slug = null;
		$parent = helper_get_category($data['category']->parent_id);
		if (!empty($parent)) {
			$parent_slug = $parent->slug;
		}
		//set paginated
		$pagination = $this->paginate(generate_category_url($parent_slug, $data['category']->slug), $total_rows);

		
		$data['posts'] = get_cached_data($key . '_page' . $pagination['current_page']);
		if (empty($data['posts'])) {
			//get posts
			$data['posts'] = $this->post_model->get_paginated_category_posts($category_id, $pagination['per_page'], $pagination['offset']);
			
			set_cache_data($key . '_page' . $pagination['current_page'], $data['posts']);
		} 
		
		
		
		// get faqs 
		if ($data['category']->slug != 'government-jobs'){ 
		$data['faqs'] =  $this->faqs_model->get_faqs(isset($parent) ? 0 : $data['category']->id, isset($parent) ?  $category_id : 0 , null);
		}
		

		$filters = [];

		$filters['category_id'] = $category_id;

		if ($data['category']->parent_id == '0'){
			// unset($filters['category_id']);
		}
		

		$filters['is_govt_post'] = 1;

		// either parent id of entrance or its entrance itself
		if ($data['category']->parent_id == '1' || $data['category']->id == '1') {
			$filters['is_govt_post'] = 0;
		}
 
		// get paginated posts 
		$data['get_paginated_table_posts'] = $this->post_model->get_paginated_table_posts($filters, $pagination['per_page'], $pagination['offset']);
		
		$data['post_user'] = $this->auth_model->get_user('1');
 
		$this->load->view('partials/_header', $data);
		$this->load->view('category', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Subcategory Page
	 */
	public function subcategory($parent_slug, $slug)
	{
		get_method();
		$parent_slug = clean_slug($parent_slug);
		$slug = clean_slug($slug);
		$data['category'] = $this->category_model->get_category_by_slug($slug);
		//check category exists
		if (empty($data['category'])) {
			redirect(lang_base_url());
			exit();
		}
		
		$this->category($data['category']);
	}
 
 

	/**
	 * Add Comment
	 */
	public function add_comment_post()
	{
		post_method();
		if ($this->general_settings->comment_system != 1) {
			exit();
		}
		$limit = $this->input->post('limit', true);
		$post_id = $this->input->post('post_id', true);
		$ques_id = $this->input->post('ques_id', true);
		if (auth_check()) {
			$this->comment_model->add_comment();
		} else {
			if ($this->recaptcha_verify_request()) {
				$this->comment_model->add_comment();
			}
		}

		if ($this->general_settings->comment_approval_system == 1) {
			$data = array(
				'type' => 'message',
				'message' => "<p class='comment-success-message'><i class='icon-check'></i>&nbsp;&nbsp;" . trans("msg_comment_sent_successfully") . "</p>"
			);
			echo json_encode($data);
		} else {
			if ($post_id){
				$data["post"] = $this->post_model->get_post_by_id($post_id);
				$data['comment_count'] = $this->comment_model->post_comment_count($post_id);
				$data['comments'] = $this->comment_model->get_comments($post_id, $limit);
				$data['comment_limit'] = $limit;
			}

			if ($ques_id){
				$data["mcq"] = $this->mcqs_model->get_mcq($ques_id);
				$data['comment_count'] = $this->comment_model->mcq_comment_count($ques_id);
				$data['comments'] = $this->comment_model->get_mcq_comments($ques_id, $limit);
				$data['comment_limit'] = $limit;
			}

			$data_json = array(
				'type' => 'comments',
				'message' => $this->load->view('post/_comments', $data, true)
			);
			echo json_encode($data_json);
		}
	}

	//delete comment
	public function delete_comment_post()
	{
		post_method();
		$id = $this->input->post('id', true);
		$post_id = $this->input->post('post_id', true);
		$limit = $this->input->post('limit', true);

		$comment = $this->comment_model->get_comment($id);
		if (auth_check() && !empty($comment)) {
			if (user()->role == "admin" || user()->id == $comment->user_id) {
				$this->comment_model->delete_comment($id);
			}
		}

		$data["post"] = $this->post_model->get_post_by_id($post_id);
		$data['comments'] = $this->comment_model->get_comments($post_id, $limit);
		$data['comment_count'] = $this->comment_model->post_comment_count($post_id);
		$data['comment_limit'] = $limit;

		$this->load->view('post/_comments', $data);
	}

	//load subcomment box
	public function load_subcomment_box()
	{
		post_method();
		$comment_id = $this->input->post('comment_id', true);
		$limit = $this->input->post('limit', true);
		$data["parent_comment"] = $this->comment_model->get_comment($comment_id);
		$data["comment_limit"] = $limit;
		$this->load->view('post/_make_subcomment', $data);
	}

	//load more comment
	public function load_more_comment()
	{
		post_method();
		$post_id = $this->input->post('post_id', true);
		$limit = $this->input->post('limit', true);
		$new_limit = $limit + $this->comment_limit;
		$data["post"] = $this->post_model->get_post_by_id($post_id);
		$data["comments"] = $this->comment_model->get_comments($post_id, $new_limit);
		$data['comment_count'] = $this->comment_model->post_comment_count($post_id);
		$data['comment_limit'] = $new_limit;

		$this->load->view('post/_comments', $data);
	}
  
 

	private function checkPageAuth($page)
	{
		if (!empty($page)) {
			if (!auth_check() && $page->need_auth == 1) {
				$this->session->set_flashdata('error', trans("message_page_auth"));
				redirect(lang_base_url() . 'login');
			}
		}
	}

	public function mcq_main_page($slug = null )
	{
		$data['slug'] = $slug;
		
		if ($slug == 'general-knowledge') {
			$data['category'] = $this->category_model->get_category_by_slug($slug);
			$data['table_view'] = true; 
			$data['posts'] = $this->mcqcategory_model->get_mcq_categories($data['category']->id, $data['table_view'], 'name', 'asc');
 
			$temp_posts = $this->mcqs_model->get_mcqs_level_wise($data['category']->id); 
			$data['questions'] =  $this->transformQuestionsData($temp_posts );
			
			$data['meta_title'] = xss_clean($data['category']->meta_title);
			$data['meta_description'] = xss_clean($data['category']->meta_description);
			$data['keywords'] = xss_clean($data['category']->keywords);

			$this->load->view('partials/_header', $data);
			$this->load->view('mcq_main_page', $data);
			$this->load->view('partials/_footer');
		} else { 
			$data['slug'] = $slug;
			$data['category'] = $this->mcqcategory_model->get_category_by_slug($slug); 

			$data['table_view'] = true;
			 
			$data['posts'] = $this->mcqcategory_model->get_mcq_sub_categories( $data['category']->id, $data['table_view'],'name', 'asc');

			$data['category'] = $this->mcqcategory_model->get_category_by_slug($slug);
			
			if (empty($data['category'])) {
				$this->error_404();
			}
						
			$data['total_questions'] = $this->mcqs_model->get_mcqs_level_wise($data['category']->id,null,null,true); 
			$data['limit'] = $this->mcqs_limit;

			$pagination = $this->paginate(lang_base_url() .'mcqs/'.$slug.'/', $data['total_questions']);


			$data['offset'] = $pagination['offset']; 

			$temp_posts = $this->mcqs_model->get_mcqs_level_wise($data['category']->id,$this->mcqs_limit,$pagination['offset'], false); 
			
			$data['questions'] =  $this->transformQuestionsData($temp_posts );

			$extended_meta_title =  $data['category']->meta_title;
			$extended_meta_description = $data['category']->meta_description;

			if (!empty($pagination) && $pagination['current_page'] > 1) {
				$extended_meta_title = 'Page '.$pagination['current_page'].' of '. $data['category']->meta_title;
				$extended_meta_description = 'Page '.$pagination['current_page'].' of '. $data['category']->meta_description;
			}

			
			$data['current_page'] = $pagination['current_page'];

			// get faqs 
			$data['faqs'] =  $this->faqs_model->get_faqs('3', $data['category']->id, null);
			
			$data['meta_title'] = xss_clean( $extended_meta_title);
			$data['meta_description'] = xss_clean($extended_meta_description);
			$data['keywords'] = xss_clean($data['category']->keywords);
			 

			$this->load->view('partials/_header', $data);
			$this->load->view('mcq_question_section_page', $data);
			$this->load->view('partials/_footer');
		}  
	}


	public function mcq_questions_ajax()
	{
		$category_id = $this->input->post('category_id');
		$page = $this->input->post('page');
		$offset = ($page - 1) * $this->mcqs_limit;
 
		$temp_posts = $this->mcqs_model->get_mcqs_level_wise($category_id, $this->mcqs_limit, $offset,false);

		$questions = $this->transformQuestionsData($temp_posts);
		 

		$html = $this->load->view('partials/_ajax_questions', ['questions' => $questions,'offset' => $offset], true);

		echo json_encode([
			'status' => true,
			'html' => $html
		]);
	}

	public function mcq_question($slug, $quesid)
	{ 
		
		$slug = clean_slug($slug);
		//index page
		if (empty($slug)) {
			redirect(lang_base_url());
		}

		if (empty($quesid) || !isset ($quesid)) {
			redirect(lang_base_url());
		}

		if ($slug == $this->selected_lang->short_form) {
			redirect(base_url());
			exit();
		} 
		
		//get question
		$questions =  $this->mcqs_model->get_mcq($quesid);
		
		$data['category'] = new stdClass(); 
		$data['category']->id = $questions->subcategory_id ? $questions->subcategory_id : $questions->category_id;
		 
		
		if ($slug != $questions->slug) {
			// $this->error_404();
		}

		$filters = ['category_id'=> $questions->category_id,
					'subcategory_id'=>$questions->subcategory_id,
					'limit' => 5];

		$related_questions =  $this->mcqs_model->get_mcq_questions($filters );
		$data['questions']  =  $this->transformQuestionsData([$questions]);
		$data['related_questions']  =  $this->transformQuestionsData($related_questions);	
		 
		$data['related_mcq_cats'] =  $this->mcqcategory_model->get_all_category_details($data['category']->id); 

		if ( empty ($data['related_mcq_cats']) || count($data['related_mcq_cats']) == '1' ) {
			$data['related_mcq_cats'] = $this->mcqcategory_model->get_all_subcategories_by_parent_id('0');
		}
	 
		$data['meta_title'] = xss_clean($questions->meta_title);
		$data['meta_description'] = xss_clean($questions->meta_description); 


		$data['comment_count'] = $this->comment_model->mcq_comment_count($quesid);
		$data['comments'] = $this->comment_model->get_mcq_comments($quesid, $this->comment_limit);
		$data['comment_limit'] = $this->comment_limit;
 
		$this->load->view('partials/_header', $data);
		$this->load->view('mcq_question', $data);
		$this->load->view('partials/_footer');
	}


	function transformQuestionsData($data) {
		return array_map(function ($item) {
			$options = [];
			if (!empty($item->option_1)) {
				$options[] = ['id' => 1, 'text' => $item->option_1, 'is_correct' => $item->answer == 1];
			}
			if (!empty($item->option_2)) {
				$options[] = ['id' => 2, 'text' => $item->option_2, 'is_correct' => $item->answer == 2];
			}
			if (!empty($item->option_3)) {
				$options[] = ['id' => 3, 'text' => $item->option_3, 'is_correct' => $item->answer == 3];
			}
			if (!empty($item->option_4)) {
				$options[] = ['id' => 4, 'text' => $item->option_4, 'is_correct' => $item->answer == 4];
			}
	
			return [
				'id' => $item->id, 
				'slug' => $item->slug,
				'question' => $item->question,
				'options' => $options,
				'explanation' => $item->explanation,
				'answer' => $item->answer,
				'created_at' => $item->created_at,
			];
		}, $data);
	}
	

	public function error_404()
	{
		$data['title'] = "Error 404";
		$data['description'] = "Error 404";
		$data['keywords'] = "error, 404";

		$this->load->view('partials/_header', $data);
		$this->load->view('errors/error_404');
		$this->load->view('partials/_footer');
	}

	//download post file
	public function download_post_file()
	{
		post_method();
		$id = $this->input->post('id', true);
		$file = $this->file_model->get_file($id);
		if (!empty($file)) {
			$this->load->helper('download');
			force_download(FCPATH . FILES_DIRECTORY . $file->file_name, NULL);
		}
		redirect($this->agent->referrer());
	}

	public function sitemap()
	{
		$data['meta_title'] = "Sitemap - GKwizard";
		$data['meta_description'] = "Sitemap - GKwizard";
		$data['keywords'] = "sitemap";

		$this->load->view('partials/_header', $data);
		$this->load->view('sitemap');
		$this->load->view('partials/_footer');
	}
 
}
