<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Section: main -->
<style>
   .alert-box {
   padding: 10px;
   margin: 10px 30px;
   border-radius: 4px;
   font-weight: bold;
   }
   .alert-success {
   background-color: #d4edda;
   color: #155724;
   }
   .alert-danger {
   background-color: #f8d7da;
   color: #721c24;
   }
   .alert-warning {
   background-color: #fff3cd;
   color: #856404;
   }
   .btn {
   display: inline-block;
   margin: 5px;
   padding: 10px 15px;
   font-size: 14px;
   text-align: center;
   cursor: pointer;
   border-radius: 4px;
   border: none;
   }
   .btn-primary {
   background-color:<?php echo $general_settings->site_color; ?>;
   color: white;
   }
   .btn-info {
   background-color:<?php echo $general_settings->site_color; ?>;
   color: white;
   }
   .answer-container { 
   background-color: #f9f9f9;
   padding: 10px;
   border: 1px solid #ddd;
   border-radius: 4px;
   }
   /* General question header styling */
   .question-header {
   display: flex;
   align-items: center;
   margin-bottom: 20px;
   font-family: 'Arial', sans-serif;
   font-size: 18px;
   max-width: 100%; /* Prevents overflow */
   }
   /* Styling for question number */
   .question-number {
    background-color:<?php echo $general_settings->site_color; ?>;
    color: white;
    font-weight: bold;
    font-size: clamp(16px, 2vw, 20px); /* Responsive font size */
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 40px; /* Minimum width, adjusts for larger numbers */
    width: auto; /* Allows width to grow with content */
    height: 40px;
    padding: 0 8px; /* Adds horizontal padding for four-digit numbers */
    border-radius: 50%;
    margin-right: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
   }
   /* Styling for the main question text */
   .question-main {
      max-width: 100%; /* Prevents overflow */
      word-wrap: break-word; /* Allows text to wrap naturally */
   color: #333; /* Dark text color */
   font-weight: 700;
   line-height: 1.5;

   }
</style>
<style>
   .sq-container {
   background-color: #2c3e50;
   color: #ecf0f1;
   padding: 20px;
   border-radius: 10px;
   font-family: Arial, sans-serif;
   box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
   margin-bottom: 20px;
   }
   .q-author-container {
   display: flex;
   align-items: center;
   margin-bottom: 15px;
   }
   .question-author {
   margin-right: 10px;
   }
   .question-author-img img {
   border-radius: 50%;
   width: 50px;
   height: 50px;
   border: 2px solid #ecf0f1;
   }
   .q-author-name {
   font-size: 16px;
   font-weight: bold;
   color: #1abc9c;
   }
   .q-author-time {
   font-size: 12px;
   color: #bdc3c7;
   }
   .sq-inner {
   background: #34495e;
   padding: 15px;
   border-radius: 8px;
   }
   .question-title {
   font-size: 20px;
   margin-bottom: 15px;
   color: #f39c12;
   }
   .question-options p {
   margin: 5px 0;
   font-size: 16px;
   }
   .question-options span {
   font-weight: bold;
   color: #e74c3c;
   margin-right: 10px;
   }
   .answer span {
   color: #e67e22;
   font-weight: bold;
   }
   .alert-message.info {
   background: #16a085;
   color: #fff;
   padding: 10px;
   margin-top: 20px;
   border-radius: 5px;
   font-size: 14px;
   }
   .alert-message.info a {
   color: #fff;
   text-decoration: underline;
   }
   .alert-message.info a:hover {
   color: #f1c40f;
   }
 
   .mcqcategories > tbody > tr > td {padding: 5px;border: 1px solid #000;}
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
					<?php
               $category_array = get_mcq_category_array($category->id); 
               
					if (!empty($category_array['subcategory']) && !empty($category_array['parent_category'])):?>
						<li class="breadcrumb-item">
							<a href="<?php echo generate_mcq_category_url('mcqs/',  $category_array['parent_category']->slug); ?>"><?php $b_c_slug =$category_array['parent_category']->slug ;  echo html_escape($category_array['parent_category']->name); ?></a>
						</li>
						<li class="breadcrumb-item  ">
                  <a href="<?php echo generate_mcq_category_url('mcqs/',  $category_array['subcategory']->slug); ?>"> <?php $b_s_slug = $category_array['subcategory']->slug ; echo html_escape($category_array['subcategory']->name); ?></a>
							
						</li>
					<?php else:
					if (!empty($category_array['parent_category'])):?>
						<li class="breadcrumb-item  ">
							<?php $b_c_slug =$category_array['parent_category']->slug ; echo html_escape($category_array['parent_category']->name); ?>
						</li>
					<?php endif;
					endif; ?>
               <li class="breadcrumb-item active"><?php echo $questions[0]['question']; ?></li>
				</ol>
         </div>
         <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="content">
               <?php $this->load->view("partials/_socials"); ?>
               <?php 
                  $counter = 0 ;
                  foreach ($questions as $question) {   ?>
               <article class="sq-container">
                  <div class="q-author-container">
                     <div class="question-author">
                        <a class="question-author-img tooltip-n" href="javascript:void(0);">
                        <span></span>
                        <img src="<?php echo get_logo($general_settings); ?>" alt="logo">
                        </a>
                     </div>
                     <div class="q-author">
                        <div class="q-author-name"><?php echo html_escape($this->settings->site_title); ?></div>
                     </div>
                  </div>
                  <div class="sq-inner">
                     <h1 class="question-title"><?php echo html_escape($question['question']); ?> </h1>
                     <div class="question-options">
                        <?php
                           foreach ($question['options'] as $option) { 
                              $single_page_ques = $question['id']; 
                              ?>
                        <p>
                           <label class="color" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>" style="margin: auto 0;">
                           <?= chr(64 + $option['id']); ?>. 
                           </label>
                           <label style="font-weight:500;" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>"><?= $option['text']; ?></label>
                        </p>
                        <?php } ?>
                     </div>
                     <p class="answer">
                        <strong><span>Answer:</span> Option <?php echo chr(64 + $question['answer']); ?></strong>
                     </p>
                     <?php if ($question['explanation'] != '') {  ?>
                        <div><?= $question['explanation']; ?></div>
                     <?php } ?>
                  </div>
               </article>
               <?php } ?>

               <div class="col-sm-12 col-xs-12">
						<div class="row">
							<div class="comment-section">
								<?php if ($general_settings->comment_system == 1 ): ?>
									<ul class="nav nav-tabs">
										<?php if ($general_settings->comment_system == 1): ?>
											<li class="active"><a data-toggle="tab" href="#comments">Discussion</a></li>
										<?php endif; ?>
									 
									</ul>

									<div class="tab-content">
										<?php if ($general_settings->comment_system == 1): ?>
											<div id="comments" class="tab-pane fade in active">
												<!-- include comments -->
												<?php $this->load->view('post/_make_comment',['source'=>'mcqs', 'mcq_id' =>  $question['id']]); ?>
												<div id="comment-result">
													<?php $this->load->view('post/_comments',['source'=>'mcqs', 'mcq_id' =>  $question['id']]); ?>
												</div>
											</div>
										<?php endif; ?>
										 
										<?php if ($general_settings->comment_system == 1): ?>
											<div id="facebook_comments" class="tab-pane <?php echo ($general_settings->comment_system != 1) ? 'active' : 'fade'; ?>">
												<div class="fb-comments" data-href="<?php echo current_url(); ?>" data-width="100%" data-numposts="5"
													 data-colorscheme="light"></div>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
               
               <!-- /.posts -->
               <article>
                  <div class="related-question" >Related Questions on <?php echo ($category_array['subcategory']->name) ? $category_array['subcategory']->name : $category_array['parent_category']->name; ?></div>
               </article>
               <div class="col-xs-12 col-sm-12 posts <?php echo ($layout == "layout_3" || $layout == "layout_6") ? 'p-0 posts-boxed' : ''; ?>">
                  <div class="row">
                     <div class="col-sm-12 col-xs-12">
                        <?php 
                           $counter = 0 ;
                           foreach ($related_questions as $question) {
                              if ( $single_page_ques  == $question['id']) {
                                 continue;
                              }
                              
                              $slug = clean_slug ($question['slug']);
                              $ques_slug = 'q'.'/'.$slug .'/'. $question['id'];
                              ?>
                        <article class="question single-question question-type-normal" data-question-id="<?= $question['id']; ?>">
                           <h2 class="question-header">
                              <div class="question-number"><?= ++$counter; ?></div>
                              <div class="question-main"><?= $question['question']; ?></div>
                           </h2>
                           <div class="question-inner">
                              <div class="form-style form-style-3">
                                 <div class="form-inputs clearfix question-options qon">
                                    <?php foreach ($question['options'] as $option) { ?>
                                    <p>
                                       <label class="color" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>" style="margin: auto 0;">
                                       <?= chr(64 + $option['id']); ?>. 
                                       </label> 
                                       <label style="font-weight:500" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>"><?= $option['text']; ?></label>
                                    </p>
                                    <?php } ?>
                                 </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-xs-12 alert-box" id="save_alert_<?= $question['id']; ?>" style="display:none;"></div>
                           </div>
                           <div class="question-bottom">
                              <button  class="btn btn-info explanation-btn"  onclick="window.location.href='<?php echo base_url($ques_slug); ?>'"
                                 >View Answer</button>
                           </div>
                        </article>
                    
                        <?php
                           }
                           ?>
                     </div>
                  </div>
               </div>
               <?php $this->load->view("partials/_socials"); ?>
               <article>
                  <div  class="related-question">Read More: MCQ Type Questions and Answers</div>
               </article>
               

               <?php
               
                  if (isset($related_mcq_cats) && !empty($related_mcq_cats)) {
                           $bg_class_arr = ['success','danger','info','warning','active'];
                            ?> 
                        <table class="mcqcategories table">
                           <tbody>
                              <tr >
                                 <?php  
                                    $counter = 0;
                                    foreach ($related_mcq_cats as $k => $v) {
                                       $prefix_url =  'mcqs';  ?>
                                 <td class="<?php echo $bg_class_arr[mt_rand(0,4)] ?>"><a title="Practice MCQ Questions and Answers on <?php echo html_escape($v->name); ?> " href="<?php echo base_url($prefix_url.'/'.$v->slug); ?>">
                                    <?php echo html_escape($v->name); ?>
                                    </a>
                                 </td>
                                 <?php
                                    
                                    $counter++;

                                    if ($counter % 2 == 0) {
                                       echo '</tr><tr>';
                                    }
                                    } 
                                    
                                    if ($counter % 4 != 0) {
                                       echo '</tr>'; // Close the last row if it was not closed inside the loop
                                   }
                                   
                                   ?>
                              </tr>
                           </tbody>
                        </table>
                        <?php } ?>
            </div>
         </div>
         <div class="col-xs-12 col-sm-12 col-md-4">
            <!--Sidebar--> <?php $this->load->view('partials/_sidebar'); ?>
         </div>
         <!--/col-->
      </div>
   </div>
</section>
<!-- /.Section: main -->