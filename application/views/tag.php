<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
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
<!-- Section: main -->
<section id="main">
    <div class="container">
        <div class="row">
            <!-- breadcrumb -->
            <div class="page-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?php echo lang_base_url(); ?>"><?php echo html_escape(trans("home")); ?></a>
                    </li>
                    <li class="breadcrumb-item active"><?php echo html_escape($tag->name); ?></li>
                    </li>
                </ol>
            </div>

            <div class="page-content">
                <div class="col-xs-12 col-sm-12 col-md-8">

                    <div class="content">  
                        <?php $this->load->view("partials/_socials"); ?>  
                        <div class="text-justify">
                        <?php echo  (isset($tag->short_description) ?   $tag->short_description .'' : ''); ?>
                        </div>

                        <!-- posts -->
                        <div class="col-xs-12 col-sm-12 posts <?php echo ($layout == "layout_3" || $layout == "layout_6") ? 'p-0 posts-boxed' : ''; ?>">
                            <div class="row">
                                 <!-- paginated table posts start--> 
            <?php  
            $counter = 1 ; 
            if (isset($get_paginated_table_posts) && !empty($get_paginated_table_posts)) { ?>
          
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
            </div>
            <?php } ?>
            <?php } ?> 
            <!-- paginated table posts end -->
                            </div>

                        </div><!-- /.posts -->

                        <div class="col-xs-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <?php $this->load->view("partials/_ad_spaces", ["ad_space" => "tag_bottom"]); ?>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div class="col-xs-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <?php echo $this->pagination->create_links(); ?>
                            </div>
                        </div>
                        <?php $this->load->view("partials/_socials"); ?>
                        <div class="text-justify">
                        <?php echo  (isset($tag->description) ?   $tag->description .'<br/>' : ''); ?>
                        </div> 
                    </div> 
                </div>
 
                <div class="col-xs-12 col-sm-12 col-md-4">
                    <!--Sidebar-->
                    <?php $this->load->view('partials/_sidebar'); ?>
                </div><!--/col-->

            </div>
        </div>
    </div>
</section>
<!-- /.Section: main -->