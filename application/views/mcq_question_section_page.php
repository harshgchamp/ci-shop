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
   background-color:<?php echo $general_settings->site_color; ?> ;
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

   .question-header {
   display: flex;
   align-items: center;
   margin-bottom: 20px;
   font-family: 'Arial', sans-serif;
   font-size: 18px;
   max-width: 100%; 
   }

   .question-number {
   background-color: <?php echo $general_settings->site_color; ?>;
   color: white;
   font-weight: bold;
   font-size: clamp(16px, 2vw, 20px);
   display: inline-flex;
   justify-content: center;
   align-items: center;
   min-width: 40px;  
   width: auto; 
   height: 40px;
   padding: 0 8px;  
   border-radius: 50%;
   margin-right: 15px;
   box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
   } 
   .question-main {
   max-width: 100%; 
   word-wrap: break-word; 
   color: #333; 
   font-weight: normal;
   line-height: 1.5;
   font-weight: 700;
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
               <?php $category_array = get_mcq_category_array($category->id);
                  if (!empty($category_array['subcategory']) && !empty($category_array['parent_category'])):?>
               <li class="breadcrumb-item">
                  <a href="<?php echo generate_mcq_category_url('mcqs/',  $category_array['parent_category']->slug); ?>"><?php $b_c_slug =$category_array['parent_category']->slug ;  echo html_escape($category_array['parent_category']->name); ?></a>
               </li>
               <li class="breadcrumb-item active">
                  <?php $b_s_slug =$category_array['subcategory']->slug ; echo html_escape($category_array['subcategory']->name); ?>
               </li>
               <?php else:
                  if (!empty($category_array['parent_category'])):?>
               <li class="breadcrumb-item active">
                  <?php $b_c_slug =$category_array['parent_category']->slug ; echo html_escape($category_array['parent_category']->name); ?>
               </li>
               <?php endif;
                  endif; ?>
            </ol>
         </div>
         <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="content">
               <?php $this->load->view("partials/_socials"); ?>
               <!-- <h1 class="page-title"><?php // echo html_escape($category->name); ?></h1> -->
               <?php echo  (isset($category->short_description) ? $category->short_description : ''); ?> 
               <!-- categories -->
               <?php
                  $bg_class_arr = ['success','danger','info','warning','active'];
                  if (isset($posts) && !empty($posts)   ) { ?>
               <h3><strong>Practice <?php echo  ($category->name); ?>  by Category</strong></h3>
               <table class="table">
                  <tbody>
                     <tr>
                        <?php  
                           $counter = 0; 
                           foreach ($posts as $k => $v) {
                              $prefix_url =  'mcqs'; 
                               ?>
                        <td class="<?php echo $bg_class_arr[mt_rand(0,4)] ?>"><a title="Practice MCQ Questions and Answers on <?php echo html_escape($v->name); ?> " href="<?php echo base_url($prefix_url.'/'.$v->slug); ?>">
                           <?php echo html_escape($v->name); ?>
                           </a>
                        </td>
                        <?php
                           if ($counter % 5 == 0) {
                              echo '</tr><tr>';
                           }
                           } ?>
                     </tr>
                  </tbody>
               </table>
               <?php } ?>  
               <!-- categories -->
               <!-- questions -->
               <?php if (!empty($questions)) { ?>
               <h3 id="mcqs-data-<?= $category->id ?>"><strong><?php echo  ($category->name); ?> Practice MCQ Question and Answer</strong></h3>
               <div class="col-xs-12 col-sm-12 posts">
                  <div class="row"> 
                        <?php 
                           $counter = 0 ; 
                           foreach ($questions as $question) {
                              $slug = clean_slug ($question['slug']);
                              $ques_slug = 'q'.'/'.$slug .'/'. $question['id'];
                              ?>
                        <article class="question single-question question-type-normal" data-question-id="<?= $question['id']; ?>">
                           <h2 class="question-header">
                            
                              <div class="question-number"><?= ++$offset; ?></div>
                              <div class="question-main"><?= $question['question']; ?></div>
                           </h2>
                           <div class="question-inner">
                              <div class="form-style form-style-3">
                                 <div class="form-inputs clearfix question-options">
                                    <?php foreach ($question['options'] as $option) { ?>
                                    <p>
                                       <label class="color" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>" style="margin: auto 0;">
                                       <?= chr(64 + $option['id']); ?>. 
                                       </label>
                                       <input type="radio" name="poll-radio-<?= $question['id']; ?>" 
                                          id="poll-<?= $question['id']; ?>-<?= $option['id']; ?>" 
                                          value="<?= $option['is_correct'] ? 'correct' : 'incorrect'; ?>">
                                       <label style="font-weight: 600;"  for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>"><?= $option['text']; ?></label>
                                    </p>
                                    <?php } ?>
                                 </div>
                              </div>
                           </div>
                            
                           <div class="question-bottom"> 
                              <button class="btn btn-info explanation-btn" data-question-id="<?= $question['id']; ?>">Answer & Explanation</button>
                              <button  class="btn btn-info explanation-btn"  onclick="window.location.href='<?php echo base_url($ques_slug); ?>'"
                                 >Discuss in Board</button>
                           </div>
                           <div class="row answer-container" id="explanation_<?= $question['id']; ?>" style="display:none;">
                              <div class="col-md-12">
                                 <div>
                                    <div>
                                       <h3 class="t_left">Answer & Solution</h3>
                                    </div>
                                    <div><span class="color">Answer:</span><strong> Option <?php echo chr(64 + $question['answer']); ?></strong></div>
                                    <?php if ($question['explanation'] == '') {  ?>
                                    <div>No explanation is given for this question <a style="color:#0053f9;font-weight:700;" href="<?php echo base_url( ($ques_slug )); ?>"> Let's Discuss on Board</a></div>
                                    <?php } else { ?>
                                    <div><?= $question['explanation']; ?></div>
                                    <?php } ?>
                                 </div>
                              </div>
                           </div>
                        </article>
                        <div class="row">
    <div class="col-xs-12 alert-box" id="save_alert_<?= $question['id']; ?>" style="display:none;"></div>
</div>
                        <hr/>
                        <?php
                           }
                           ?> 
                  </div>
               </div>
               <br/>
               <div class="col-xs-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <?php echo $this->pagination->create_links(); ?>
                            </div>
                        </div>
				
               <?php } else { ?>
               <!-- <h3>No records found.</h3> -->
               <?php } ?>
               <!-- questions -->
 
               <?php $this->load->view("partials/_socials"); ?> 

               <?php echo  (isset($category->description) ?   $category->description : ''); ?>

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
											<h3 class="panel-title">
												<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $faq->id; ?>">
													<span class="glyphicon <?php echo $index === 0 ? 'glyphicon-minus' : 'glyphicon-plus'; ?>"></span>
													<?php echo $faq->question; ?>
												</a>
											</h3>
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
<script>document.addEventListener('DOMContentLoaded', function () {
    bindQuestionEvents(); // Initial call on page load
});

// Bind question events function
function bindQuestionEvents() {
    // Explanation toggle
    document.querySelectorAll('.explanation-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const questionId = btn.getAttribute('data-question-id');
            const explanationContainer = document.getElementById(`explanation_${questionId}`);

            if (explanationContainer) {
                const isVisible = explanationContainer.style.display === 'block';
                explanationContainer.style.display = isVisible ? 'none' : 'block';
            } else {
                console.warn('Explanation container not found for question:', questionId);
            }
        });
    });

    // Radio input feedback
    document.querySelectorAll('input[type="radio"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const name = radio.name;
            const questionId = name.replace('poll-radio-', '');
            const alertBox = document.getElementById(`save_alert_${questionId}`);

            if (!alertBox) {
                console.warn('No alert box found for question:', questionId);
                return;
            }

            if (radio.value === 'correct') {
                alertBox.style.display = 'block';
                alertBox.className = 'alert-box alert-success';
                alertBox.textContent = 'Correct Answer!';
            } else {
                alertBox.style.display = 'block';
                alertBox.className = 'alert-box alert-danger';
                alertBox.textContent = 'Incorrect Answer. Try again!';
            }
        });
    });
}
 
</script>