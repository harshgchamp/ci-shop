<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sitemap_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->urls = [];
        $this->sitemaps = [];
    }

    // Input values
    public function input_values()
    {
        $valid_frequencies = ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'];
        $frequency = $this->input->post('frequency', true) ?: 'monthly';
        if (!in_array($frequency, $valid_frequencies)) {
            $frequency = 'monthly';
        }
        $priority = floatval($this->input->post('priority', true) ?: 1);
        if ($priority < 0.0 || $priority > 1.0) {
            $priority = 0.5;
        }
        return [
            'frequency' => $frequency,
            'last_modification' => $this->input->post('last_modification', true) ?: 'server_response',
            'lastmod_time' => $this->input->post('lastmod_time', true) ?: date("Y-m-d"),
            'priority' => 0.5,
        ];
    }

    // Add URL to sitemap
    public function add($loc, $changefreq = null, $lastmod = null, $priority = null, $priority_value = null, $lastmod_time = null)
    {
        try {
            $item = new stdClass();
            $item->loc = $loc;
            $item->lastmod = $lastmod;
            $item->lastmod_time = $lastmod_time;
            $item->changefreq = $changefreq;
            $item->priority = $priority;
            $item->priority_value = $priority_value;
            $this->urls[] = $item;
            return true;
        } catch (Exception $e) {
            log_message('error', 'Error adding URL ' . $loc . ': ' . $e->getMessage());
            return false;
        }
    }

    // Add sitemap to sitemap index
    public function add_sitemap($loc, $lastmod = null)
    {
        try {
            $item = new stdClass();
            $item->loc = $loc;
            $item->lastmod = $lastmod;
            $this->sitemaps[] = $item;
            log_message('debug', 'Added sitemap to index: ' . $loc);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Error adding sitemap ' . $loc . ': ' . $e->getMessage());
            return false;
        }
    }

    // Generate sitemap XML content
    public function generate_sitemap_content($urls)
    {
        try {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8" ?><urlset/>');
            $xml->addAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            if (!empty($urls)) {
                foreach ($urls as $url) {
                    $child = $xml->addChild('url');
                    $child->addChild('loc', strtolower($url->loc));

                    if (isset($url->lastmod) && $url->lastmod != 'none') {
                        if ($url->lastmod == 'server_response') {
                            $child->addChild('lastmod', date("Y-m-d"));
                        } else {
                            $child->addChild('lastmod', date("Y-m-d"));
                        }
                    }

                    if (isset($url->changefreq) && $url->changefreq != 'none') {
                        $child->addChild('changefreq', $url->changefreq);
                    }

                    if (isset($url->priority) && $url->priority != 'none') {
                        $child->addChild('priority', 0.5);
                    }
                }
            }
            return $xml;
        } catch (Exception $e) {
            log_message('error', 'Error generating sitemap content: ' . $e->getMessage());
            return null;
        }
    }

    // Generate sitemap index content
    public function generate_sitemap_index_content($sitemaps)
    {
        try {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8" ?><sitemapindex/>');
            $xml->addAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            if (!empty($sitemaps)) {
                foreach ($sitemaps as $sitemap) {
                    $child = $xml->addChild('sitemap');
                    $child->addChild('loc', $sitemap->loc);
                    if (isset($sitemap->lastmod)) {
                        $child->addChild('lastmod', $sitemap->lastmod);
                    }
                }
            }
            return $xml;
        } catch (Exception $e) {
            log_message('error', 'Error generating sitemap index content: ' . $e->getMessage());
            return null;
        }
    }

    // Output sitemap or sitemap index
    public function output($type = 'urlset', $urls = null)
    {
        try {
            if ($type == 'sitemapindex') {
                $xml = $this->generate_sitemap_index_content($this->sitemaps);
            } else {
                $xml = $this->generate_sitemap_content($urls ?? $this->urls);
            }
            if ($xml === null) {
                throw new Exception('Failed to generate XML content');
            }
            return $xml->saveXML();
        } catch (Exception $e) {
            log_message('error', 'Error outputting sitemap: ' . $e->getMessage());
            return '';
        }
    }

    // Clear URLs
    public function clear()
    {
        $this->urls = [];
        return true;
    }

    // Clear sitemaps
    public function clear_sitemaps()
    {
        $this->sitemaps = [];
        return true;
    }

    // Get base URL for language
    public function get_base_url($lang_id)
    {
        try {
            if ($lang_id == $this->general_settings->site_lang) {
                return base_url();
            } else {
                $lang = get_language($lang_id);
                if (!empty($lang)) {
                    return base_url() . $lang->short_form . "/";
                }
            }
            return base_url();
        } catch (Exception $e) {
            log_message('error', 'Error getting base URL for lang_id ' . $lang_id . ': ' . $e->getMessage());
            return base_url();
        }
    }

    // Fetch all MCQ categories as a tree
    public function get_mcq_category_tree()
    {
        try {
           // $this->db->order_by('id', 'ASC');
            // $this->db->where('id', 19);
            // $this->db->or_where('parent_id', 19);
            // $this->db->or_where('parent_id', 25);
            $query = $this->db->get('mcqcategories');
            $categories = $query->result();

            // Build tree
            $tree = [];
            $map = [];
            foreach ($categories as $category) {
                $category->children = [];
                $map[$category->id] = $category;
            }

            foreach ($categories as $category) {
                if ($category->parent_id == 0) {
                    $tree[$category->id] = $category;
                } elseif (isset($map[$category->parent_id])) {
                    $map[$category->parent_id]->children[] = $category;
                }
            }
 

            log_message('debug', 'MCQ category tree built with ' . count($tree) . ' top-level categories');
           

            return $tree;
        } catch (Exception $e) {
            log_message('error', 'Error fetching MCQ category tree: ' . $e->getMessage());
            return [];
        }
    }

    // Fetch MCQs by category ID (any level)
    public function get_mcqs_by_category($category_id, $subcategory_id = 0)
    {
        try {
            $this->db->group_start();
            $this->db->where('category_id', $category_id);
            $this->db->or_where('subcategory_id', $category_id);
            $this->db->group_end();
            $this->db->where('status', 1);
            $query = $this->db->get('mcqs');
            $result = $query->result();
            log_message('debug', 'MCQs for category_id ' . $category_id . ': ' . count($result));
            log_message('debug', 'Query: ' . $this->db->last_query());
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error fetching MCQs for category_id ' . $category_id . ': ' . $e->getMessage());
            return [];
        }
    }

    // Fetch active static pages
    public function get_active_static_pages()
    {
        try {
            $this->db->where('page_active', 1);
            $this->db->order_by('page_order', 'ASC');
            $query = $this->db->get('pages');
            $result = $query->result();
            log_message('debug', 'Active static pages fetched: ' . count($result));
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error fetching active static pages: ' . $e->getMessage());
            return [];
        }
    }

    // Fetch active tags
    public function get_active_tags()
    {
        try {
            $this->db->where('status', 1);
            $query = $this->db->get('tagging');
            $result = $query->result();
            log_message('debug', 'Active tags fetched: ' . count($result));
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error fetching active tags: ' . $e->getMessage());
            return [];
        }
    }

    // Add main MCQ page URL
    public function add_main_page_url($frequency, $last_modification, $priority, $lastmod_time)
    {
        try {
            $priority_value = 0.5;
            $this->add(base_url() . 'mcqs/general-knowledge', $frequency, $last_modification, $priority, $priority_value, $lastmod_time);
            log_message('debug', 'Added main page URL: ' . base_url() . 'mcqs/general-knowledge');
        } catch (Exception $e) {
            log_message('error', 'Error adding main page URL: ' . $e->getMessage());
        }
    }

    // Add tag URLs
    public function add_tag_urls($frequency, $last_modification, $lastmod_time, $priority)
    {
        try {
            $tags = $this->get_active_tags();
            if (empty($tags)) {
                log_message('debug', 'No active tags found for URL addition');
                return;
            }

            foreach ($tags as $tag) {
                if (empty($tag->slug)) {
                    log_message('debug', 'Skipping tag ID ' . $tag->id . ': Empty slug');
                    continue;
                }

                $base_url = $this->get_base_url($tag->lang_id);
                $tag_url = $base_url . "tags/" . $tag->slug;
                $this->add($tag_url, $frequency, $last_modification, $priority, 0.6, $lastmod_time);
                log_message('debug', 'Added tag URL: ' . $tag_url);
            }
        } catch (Exception $e) {
            log_message('error', 'Error adding tag URLs: ' . $e->getMessage());
        }
    }

    // Add static page URLs
    public function add_static_page_urls($frequency, $last_modification, $lastmod_time, $priority)
    {
        try {
            $pages = $this->get_active_static_pages();
            if (empty($pages)) {
                log_message('debug', 'No active static pages found for URL addition');
                return;
            }

            foreach ($pages as $page) {
                if (empty($page->slug)) {
                    log_message('debug', 'Skipping page ID ' . $page->id . ': Empty slug');
                    continue;
                }

                $base_url = $this->get_base_url($page->lang_id);
                $page_url = $base_url . $page->slug;
                $this->add($page_url, $frequency, $last_modification, $priority, 0.7, $lastmod_time);
                log_message('debug', 'Added static page URL: ' . $page_url);
            }
        } catch (Exception $e) {
            log_message('error', 'Error adding static page URLs: ' . $e->getMessage());
        }
    }

    // Add MCQ category URLs (n-level)
    public function add_mcq_category_urls($frequency, $last_modification, $lastmod_time, $priority)
    {
        try {
            $categories = $this->get_mcq_category_tree();
          

            if (empty($categories)) {
                log_message('debug', 'No MCQ categories found for URL addition');
                return;
            }

            foreach ($categories as $category) {
                $cat_slug = $category->slug;
                $cat_url = base_url() . "mcqs/" . $cat_slug;
                $this->add($cat_url, $frequency, $last_modification, $priority, 0.9, $lastmod_time);
                log_message('debug', 'Added MCQ category URL: ' . $cat_url);

                // Recursively add URLs for child categories
                $this->add_child_mcq_category_urls($category, $cat_slug, $frequency, $last_modification, $lastmod_time, $priority);
            }
        } catch (Exception $e) {
            log_message('error', 'Error adding MCQ category URLs: ' . $e->getMessage());
        }
    }

    // Recursively add child MCQ category URLs
    private function add_child_mcq_category_urls($category, $parent_slug, $frequency, $last_modification, $lastmod_time, $priority)
    {
        try {
            if (!empty($category->children)) {
                foreach ($category->children as $child) {
                    $child_slug = $child->slug;
                    $child_url = base_url() . "mcqs/" . $child_slug;
                    $this->add($child_url, $frequency, $last_modification, $priority, 0.8, $lastmod_time);
                    log_message('debug', 'Added MCQ child category URL: ' . $child_url);

                    // Recurse for deeper levels
                    $this->add_child_mcq_category_urls($child, $parent_slug . "/" . $child_slug, $frequency, $last_modification, $lastmod_time, $priority);
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Error adding child MCQ category URLs: ' . $e->getMessage());
        }
    }

    // Add category and subcategory URLs (for posts)
    public function add_category_urls($category, $frequency, $last_modification, $priority, $lastmod_time)
    {
        try {
            $priority_value = 0.5;
            $base_url = $this->get_base_url($category->lang_id);
            $cat_url = !empty($category->parent_slug) ? 
                $base_url . $category->parent_slug . "/" . $category->slug : 
                $base_url . $category->slug;
            $this->add($cat_url, $frequency, $last_modification, $priority, $priority_value, $lastmod_time);

            $subcategories = $this->category_model->get_subcategories_by_parent_id($category->id);
            if (!empty($subcategories)) {
                foreach ($subcategories as $subcategory) {
                    $subcat_url = $base_url . $category->slug . "/" . $subcategory->slug;
                    $this->add($subcat_url, $frequency, $last_modification, $priority, $priority_value, $lastmod_time);
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Error adding category URLs for ' . $category->slug . ': ' . $e->getMessage());
        }
    }

    // Add post URLs
    public function add_post_urls($category, $frequency, $last_modification, $priority, $lastmod_time)
    {
        try {
            $posts = $this->post_admin_model->get_sitemap_posts_by_category($category->id);
            $priority_value = 0.5;
            if (!empty($posts)) {
                foreach ($posts as $post) {
                    $base_url = $this->get_base_url($post->lang_id);
                    $this->add($base_url . $post->title_slug, $frequency, $last_modification, $priority, $priority_value, $lastmod_time);
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Error adding post URLs for category ' . $category->id . ': ' . $e->getMessage());
        }
    }

    // Generate main sitemap (for MCQ main page)
    public function generate_main_sitemap($data)
    {
        try {
            $this->clear();
            $this->add_main_page_url($data['frequency'], $data['last_modification'], $data['priority'], $data['lastmod_time']);
            $this->add_mcq_category_urls($data['frequency'], $data['last_modification'], $data['lastmod_time'], $data['priority']);
            $this->add_static_page_urls($data['frequency'], $data['last_modification'], $data['lastmod_time'], $data['priority']);
            $this->add_tag_urls($data['frequency'], $data['last_modification'], $data['lastmod_time'], $data['priority']);

            $filename = "sitemap-main.xml";
            $full_path = FCPATH . "sitemaps/" . $filename;
            
            if (!is_dir(FCPATH . "sitemaps")) {
                mkdir(FCPATH . "sitemaps", 0755, true);
                log_message('debug', 'Created sitemaps directory: ' . FCPATH . "sitemaps");
            }
            
            $xml = $this->generate_sitemap_content($this->urls);
            if ($xml === null) {
                throw new Exception('Failed to generate main sitemap content');
            }
            $xml->saveXML($full_path);
            
            $this->add_sitemap(base_url() . "sitemaps/" . $filename, $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']);
            log_message('debug', 'Generated main sitemap: ' . $filename);
        } catch (Exception $e) {
            log_message('error', 'Error generating main sitemap: ' . $e->getMessage());
        }
    }

    // Generate tag sitemap
    public function generate_tag_sitemap($data)
    {
        try {
            $this->clear();
            $this->add_tag_urls($data['frequency'], $data['last_modification'], $data['lastmod_time'], $data['priority']);
            
            $filename = "sitemap-tags.xml";
            $full_path = FCPATH . "sitemaps/" . $filename;
            
            if (!is_dir(FCPATH . "sitemaps")) {
                mkdir(FCPATH . "sitemaps", 0755, true);
                log_message('debug', 'Created sitemaps directory: ' . FCPATH . "sitemaps");
            }
            
            $xml = $this->generate_sitemap_content($this->urls);
            if ($xml === null) {
                throw new Exception('Failed to generate tag sitemap content');
            }
            $xml->saveXML($full_path);
            
            $this->add_sitemap(base_url() . "sitemaps/" . $filename, $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']);
            log_message('debug', 'Generated tag sitemap: ' . $filename);
        } catch (Exception $e) {
            log_message('error', 'Error generating tag sitemap: ' . $e->getMessage());
        }
    }

    // Generate MCQ category sitemap
    public function generate_mcq_category_sitemap($data)
    {
        try {
            $this->clear();
            $this->add_mcq_category_urls($data['frequency'], $data['last_modification'], $data['lastmod_time'], $data['priority']);
            
            $filename = "sitemap-mcq-categories.xml";
            $full_path = FCPATH . "sitemaps/" . $filename;
            
            if (!is_dir(FCPATH . "sitemaps")) {
                mkdir(FCPATH . "sitemaps", 0755, true);
                log_message('debug', 'Created sitemaps directory: ' . FCPATH . "sitemaps");
            }
            
            $xml = $this->generate_sitemap_content($this->urls);
            if ($xml === null) {
                throw new Exception('Failed to generate MCQ category sitemap content');
            }
            $xml->saveXML($full_path);
            
            $this->add_sitemap(base_url() . "sitemaps/" . $filename, $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']);
            log_message('debug', 'Generated MCQ category sitemap: ' . $filename);
        } catch (Exception $e) {
            log_message('error', 'Error generating MCQ category sitemap: ' . $e->getMessage());
        }
    }

    // Generate static page sitemap
    public function generate_static_page_sitemap($data)
    {
        try {
            $this->clear();
            $this->add_static_page_urls($data['frequency'], $data['last_modification'], $data['lastmod_time'], $data['priority']);
            
            $filename = "sitemap-static-pages.xml";
            $full_path = FCPATH . "sitemaps/" . $filename;
            
            if (!is_dir(FCPATH . "sitemaps")) {
                mkdir(FCPATH . "sitemaps", 0755, true);
                log_message('debug', 'Created sitemaps directory: ' . FCPATH . "sitemaps");
            }
            
            $xml = $this->generate_sitemap_content($this->urls);
            if ($xml === null) {
                throw new Exception('Failed to generate static page sitemap content');
            }
            $xml->saveXML($full_path);
            
            $this->add_sitemap(base_url() . "sitemaps/" . $filename, $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']);
            log_message('debug', 'Generated static page sitemap: ' . $filename);
        } catch (Exception $e) {
            log_message('error', 'Error generating static page sitemap: ' . $e->getMessage());
        }
    }

    // Generate MCQ sitemaps (n-level)
    public function generate_mcq_sitemaps($data)
    {
        try {
            $categories = $this->get_mcq_category_tree();
            
            if (empty($categories)) {
                log_message('debug', 'No MCQ categories found for sitemap generation');
                return;
            }

            $general_urls = [];
            foreach ($categories as $top_category) {
                $cat_slug = $top_category->slug;
                $cat_sitemap = "sitemap-mcq-$cat_slug-questions-and-answers.xml";
                $general_urls[] = (object)[
                    'loc' => base_url("sitemaps/$cat_sitemap"),
                    'lastmod' => $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']
                ];
                log_message('debug', 'Processing top-level category: ' . $top_category->name . ' (slug: ' . $cat_slug . ')');

                // Generate sitemaps for this category and its descendants
                $cat_urls = $this->generate_category_sitemaps($top_category, $data);
                
                if (!empty($cat_urls)) {
                    if (!$this->write_sitemap_index_file("sitemap-mcq-$cat_slug-questions-and-answers.xml", $cat_urls)) {
                        log_message('error', 'Failed to write sitemap index: sitemap-mcq-' . $cat_slug . '-questions-and-answers.xml');
                        continue;
                    }
                } else {
                    log_message('debug', 'No sitemap URLs generated for category: ' . $cat_slug);
                }
            }

            if (!$this->write_sitemap_index_file("sitemap-general-knowledge.xml", $general_urls)) {
                log_message('error', 'Failed to write sitemap index: sitemap-general-knowledge.xml');
            } else {
                $this->add_sitemap(base_url("sitemaps/sitemap-general-knowledge.xml"), $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']);
                log_message('debug', 'MCQ sitemaps generated and added to sitemap index');
            }
        } catch (Exception $e) {
            log_message('error', 'Error generating MCQ sitemaps: ' . $e->getMessage());
        }
    }

    // Recursively generate sitemaps for a category and its descendants
    private function generate_category_sitemaps($category, $data)
    {
        $cat_urls = [];
        try { 

            $slug = $category->slug;
            log_message('debug', 'Processing category: ' . $category->name . ' (slug: ' . $slug . ', id: ' . $category->id . ')');

            // Generate sitemap for MCQs in this category
            $mcqs = $this->get_mcqs_by_category($category->id);
         

            if (!empty($mcqs)) {
                $mcq_urls = [];
                foreach ($mcqs as $mcq) {
                    $mcq_slug = $mcq->slug;
                    $mcq_urls[] = (object)[
                        'loc' => base_url("q/$mcq_slug/{$mcq->id}"),
                        'lastmod' => $data['last_modification'] == 'server_response' ? date('Y-m-d') : ($mcq->updated_at ?? $mcq->created_at),
                        'changefreq' => $data['frequency'],
                        'priority' => $data['priority']
                    ];
                }

                $sitemap_filename = "sitemap-$slug-questions-and-answers.xml";
                if ($this->write_sitemap_file($sitemap_filename, $mcq_urls)) {
                    $cat_urls[] = (object)[
                        'loc' => base_url("sitemaps/$sitemap_filename"),
                        'lastmod' => $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']
                    ];
                    log_message('debug', 'Added sitemap for category: ' . $sitemap_filename);
                } else {
                    log_message('error', 'Failed to write sitemap: ' . $sitemap_filename);
                }
            } else {
                log_message('debug', 'No MCQs found for category: ' . $category->name . ' (id: ' . $category->id . ')');
            }

            // Recursively process child categories
            if (!empty($category->children)) {
                foreach ($category->children as $child) {
                    $child_urls = $this->generate_category_sitemaps($child, $data);
                    $cat_urls = array_merge($cat_urls, $child_urls);
                }
            }

            return $cat_urls;
        } catch (Exception $e) {
            log_message('error', 'Error generating sitemaps for category ' . $category->name . ': ' . $e->getMessage());
            return $cat_urls;
        }
    }

    // Generate category sitemap (for posts)
    public function generate_category_sitemap($category, $data)
    {
        try {
            $this->clear();
            $this->add_category_urls($category, $data['frequency'], $data['last_modification'], $data['priority'], $data['lastmod_time']);
            $this->add_post_urls($category, $data['frequency'], $data['last_modification'], $data['priority'], $data['lastmod_time']);
            
            $filename = "sitemap-category-" . $category->slug . ".xml";
            $full_path = FCPATH . "sitemaps/" . $filename;
            
            $xml = $this->generate_sitemap_content($this->urls);
            if ($xml === null) {
                throw new Exception('Failed to generate category sitemap content');
            }
            $xml->saveXML($full_path);
            
            $this->add_sitemap(base_url() . "sitemaps/" . $filename, $data['last_modification'] == 'server_response' ? date('Y-m-d') : $data['lastmod_time']);
            log_message('debug', 'Generated category sitemap: ' . $filename);
        } catch (Exception $e) {
            log_message('error', 'Error generating category sitemap for ' . $category->slug . ': ' . $e->getMessage());
        }
    }

    // Generate sitemap
    public function generate_sitemap()
    {
        try {
            $data = $this->input_values();
            $this->clear();
            $this->clear_sitemaps();

            // Generate main sitemap (MCQ main page)
            // $this->generate_main_sitemap($data);

            // Generate MCQ category sitemap
          $this->generate_mcq_category_sitemap($data);

            // Generate MCQ sitemaps
            $this->generate_mcq_sitemaps($data);

            // Generate category sitemaps (for posts)
            $categories = $this->category_model->get_sitemap_categories();
            if (!empty($categories)) {
                foreach ($categories as $category) {
                    $this->generate_category_sitemap($category, $data);
                }
            }

            // Generate static page sitemap
            $this->generate_static_page_sitemap($data);

            // Generate tag sitemap
            $this->generate_tag_sitemap($data);

            // Generate sitemap.xml (sitemap index)
            log_message('debug', 'Sitemaps before writing sitemap.xml: ' . print_r($this->sitemaps, true));
            $xml_content = $this->output('sitemapindex');
            if (empty($xml_content)) {
                throw new Exception('Failed to generate root sitemap content');
            }
            $full_path = FCPATH . "sitemap.xml";
            file_put_contents($full_path, $xml_content);
            log_message('debug', 'Root sitemap generated with ' . count($this->sitemaps) . ' sitemaps');
        } catch (Exception $e) {
            log_message('error', 'Error generating sitemap: ' . $e->getMessage());
            $this->session->set_flashdata('error', 'Failed to generate sitemap: ' . $e->getMessage());
        }
    }

    // Download sitemap.xml
    public function download_sitemap()
    {
        try {
            $full_path = FCPATH . "sitemap.xml";
            if (!file_exists($full_path)) {
                log_message('error', 'Sitemap file not found: ' . $full_path);
                show_404();
            }
            header('Content-Type: application/xml');
            header('Content-Disposition: attachment; filename="sitemap.xml"');
            readfile($full_path);
            exit;
        } catch (Exception $e) {
            log_message('error', 'Error downloading sitemap: ' . $e->getMessage());
            show_404();
        }
    }

    // Update sitemap
    public function update_sitemap()
    {
        try {
            $sitemap_dir = FCPATH . "sitemaps/";
            if (is_dir($sitemap_dir)) {
                $files = glob($sitemap_dir . "*.xml");
                foreach ($files as $file) {
                    if (file_exists($file)) {
                        unlink($file);
                    }
                }
            }
            $this->generate_sitemap();
        } catch (Exception $e) {
            log_message('error', 'Error updating sitemap: ' . $e->getMessage());
            $this->session->set_flashdata('error', 'Failed to update sitemap: ' . $e->getMessage());
        }
    }

    // Write sitemap file
    public function write_sitemap_file($filename, $urls)
    {
        try {
            if (empty($urls)) {
                log_message('debug', 'No URLs provided for sitemap file: ' . $filename . '. Skipping write.');
                return false;
            }

            if (!is_dir(FCPATH . "sitemaps")) {
                mkdir(FCPATH . "sitemaps", 0755, true);
                log_message('debug', 'Created sitemaps directory: ' . FCPATH . "sitemaps");
            }

            $max_urls = 400000000; // Note: This is unusually high; consider reducing to 50000 per sitemap.org
            $chunked_urls = array_chunk($urls, $max_urls);
            foreach ($chunked_urls as $index => $url_chunk) {
                $chunk_filename = $index > 0 ? str_replace('.xml', "-part" . ($index + 1) . ".xml", $filename) : $filename;
                $xml = $this->generate_sitemap_content($url_chunk);
                if ($xml === null) {
                    throw new Exception('Failed to generate sitemap content for ' . $chunk_filename);
                }

                $path = FCPATH . "sitemaps/" . $chunk_filename;
                $result = file_put_contents($path, $xml->saveXML());
                if ($result === false) {
                    throw new Exception('Failed to write sitemap file: ' . $path);
                }

                log_message('debug', 'Wrote sitemap file: ' . $path . ' with ' . count($url_chunk) . ' URLs');
            }
            return true;
        } catch (Exception $e) {
            log_message('error', 'Error writing sitemap file ' . $filename . ': ' . $e->getMessage());
            return false;
        }
    }

    // Write sitemap index file
    public function write_sitemap_index_file($filename, $sitemaps)
    {
        try {
            if (!is_dir(FCPATH . "sitemaps")) {
                mkdir(FCPATH . "sitemaps", 0755, true);
                log_message('debug', 'Created sitemaps directory: ' . FCPATH . "sitemaps");
            }

            $xml = $this->generate_sitemap_index_content($sitemaps);
            if ($xml === null) {
                throw new Exception('Failed to generate sitemap index content for ' . $filename);
            }

            $path = FCPATH . "sitemaps/" . $filename;
            $result = file_put_contents($path, $xml->saveXML());
            if ($result === false) {
                throw new Exception('Failed to write sitemap index file: ' . $path);
            }

            log_message('debug', 'Wrote sitemap index: ' . $path . ' with ' . count($sitemaps) . ' sitemaps');
            return true;
        } catch (Exception $e) {
            log_message('error', 'Error writing sitemap index ' . $filename . ': ' . $e->getMessage());
            return false;
        }
    }
}