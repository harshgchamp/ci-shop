<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Section: main -->
<style>
   /* Main container styling */
   #job-listing {
   margin: 20px 0;
   padding: 20px;
   background-color: #ffffff;
   border: 1px solid #e0e0e0;
   border-radius: 8px;
   box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
   transition: transform 0.2s, box-shadow 0.2s;
   }
   #job-listing:hover {
   transform: translateY(-5px);
   box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
   }
   /* Headings styling */
   #job-listing .col-lg-12 h4 a {
   color: #333;
   text-decoration: none;
   font-size: 20px;
   font-weight: bold;
   transition: color 0.2s;
   }
   #job-listing .col-lg-12 h4 a:hover {
   color: #007bff;
   }
   /* Job additional info styling */
   #job-listing .job-addtional-info {
   margin-bottom: 10px;
   padding: 10px;
   border: 1px solid #e9ecef;
   border-radius: 6px;
   background-color: #f8f9fa;
   text-align: center;
   }
   #job-listing .job-addtional-info label {
   font-weight: bold;
   color: #495057;
   display: block;
   margin-bottom: 5px;
   font-size: 14px;
   }
   #job-listing .job-addtional-info {
   font-size: 14px;
   color: #6c757d;
   }
   /* Tooltip styling for headings */
   #job-listing [data-toggle="tooltip"] {
   position: relative;
   cursor: pointer;
   text-decoration: none;
   }
   #job-listing [data-toggle="tooltip"]::after {
   content: attr(data-original-title);
   position: absolute;
   display: none;
   background-color: #343a40;
   color: #fff;
   font-size: 12px;
   padding: 5px 8px;
   border-radius: 4px;
   top: 110%;
   left: 50%;
   transform: translateX(-50%);
   white-space: nowrap;
   }
   #job-listing [data-toggle="tooltip"]:hover::after {
   display: block;
   }
   /* Responsive layout */
   @media (max-width: 768px) {
   #job-listing .col-lg-4 {
   width: 100%;
   margin-bottom: 10px;
   }
   }
</style>
<section id="main">
   <div class="container">
      <div class="row">
         <!-- breadcrumb -->
         <div class="page-breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item">
                  <a href="<?php echo lang_base_url(); ?>"><?php echo html_escape(trans("home")); ?></a>
               </li>
               
               <?php $category_array = get_category_array($category->id);
                  if (!empty($category_array['subcategory']) && !empty($category_array['parent_category'])): 
                  $page_category_display = html_escape($category_array['subcategory']->name);
                  ?>
               <li class="breadcrumb-item">
                  <a href="<?php echo generate_category_url(null, $category_array['parent_category']->slug); ?>"><?php echo html_escape($category_array['parent_category']->name); ?></a>
               </li>
               <li class="breadcrumb-item active">
                  <?php echo html_escape($category_array['subcategory']->name); ?>
               </li>
               <?php else:
                  if (!empty($category_array['parent_category'])):
                  $page_category_display = html_escape($category_array['parent_category']->name);
                  ?>
               <li class="breadcrumb-item active">
                  <?php echo html_escape($category_array['parent_category']->name); ?>
               </li>
               <?php endif;
                  endif; ?>
            </ol>
         </div>
         <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="content">
               <?php $this->load->view("partials/_socials"); ?>
			   <div class="text-justify">
               <?php echo  (isset($category->description) ?   $category->description .'<br/>' : ''); ?>
			   </div>
            </div>
 
            
            <!-- paginated posts start--> 
            <?php  
            $counter = 1 ; 
            if (isset($get_paginated_table_posts) && !empty($get_paginated_table_posts)) { ?>
            <br/>
            <h2>Upcoming <?php echo $page_category_display; ?></h2>
            <?php
            foreach ($get_paginated_table_posts as $k => $v) { ?> 
            <div class="row" id="job-listing">
               <div class="col-lg-12">
                  <h4>
                     <a class="no-bold" href="<?php echo generate_post_url($v); ?>"   title="<?php echo $v->title; ?>"  >
                     <?php echo $v->title; ?> <?php echo !empty($v->total_post) ? '- '. $v->total_post. ' Posts': ''; ?> 
                     </a>
                  </h4>
               </div>
               <?php if (!empty($v->education) && !empty($v->location) ) { ?>
               <div class="col-12 col-sm-4 job-addtional-info pl-10">
                  <label>Education</label>
                  <?php echo $v->education; ?>
               </div>
               <div class="col-12 col-sm-4 job-addtional-info pl-10">
                  <label>Location</label>
                  <?php echo $v->location; ?>
               </div>
               <div class="col-12 col-sm-4 job-addtional-info pl-10">
                  <label>Last Apply Date</label>
                  <?php echo helper_date_format($v->post_last_date); ?>
               </div>
               <?php } ?>
            </div>
            <?php } ?>
            <?php } ?> 
            <!-- paginated posts end -->
            
				<div class="text-justify">
               <?php echo  (isset($category->extra_description) ? $category->extra_description .'<br/>' : ''); ?>
			   </div>

            <?php $this->load->view("partials/_socials"); ?>

            <!-- faqs start -->
            <?php
            if (isset($faqs) && !empty($faqs)) {
            ?>
            <div class="panel-group" id="accordion">
               <h2 class="page-title"><?php echo $faqs[0]->title; ?></h2>
               <?php if (isset($faqs) && !empty($faqs)) { ?>
               <?php foreach ($faqs as $index => $faq) { ?>
               <div class="panel panel-default">
                  <div class="panel-heading">
                     <h4 class="panel-title">
                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $faq->id; ?>">
                        <span class="glyphicon <?php echo $index === 0 ? 'glyphicon-minus' : 'glyphicon-plus'; ?>"></span>
                        <?php echo $faq->question; ?>
                        </a>
                     </h4>
                  </div>
                  <div id="collapse<?php echo $faq->id; ?>" class="panel-collapse collapse <?php echo $index === 0 ? 'in' : ''; ?>">
                     <div class="panel-body">
                        <?php echo $faq->answer; ?>
                     </div>
                  </div>
               </div>
               <?php } ?>
               <?php } ?>
            </div>
            <?php } ?>
            <!-- faqs end -->

            <!--include about author -->
				<?php $this->load->view('post/_post_about_author', ['post_user' => $post_user]); ?>
            
         </div>
         <div class="col-xs-12 col-sm-12 col-md-4">
            <!--Sidebar-->
            <?php $this->load->view('partials/_sidebar'); ?>
         </div>
         <!--/col-->
      </div>
   </div>
</section>
<!-- /.Section: main -->