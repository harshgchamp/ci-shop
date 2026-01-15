<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Section: main -->
 <style>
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
               <li class="breadcrumb-item active">
                  <?php echo html_escape($category->name); ?>
               </li>
            </ol>
         </div>
         <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="content">
               <?php $this->load->view("partials/_socials"); ?>
               <!-- <h1 class="page-title"><?php // echo html_escape($category->name); ?></h1> -->
               
               <div class="text-justify">
            <?php echo  (isset($category->description) ?  $category->description : ''); ?>
            </div>

               <div class="text-justify">
               <?php echo  (isset($category->short_description) ? $category->short_description : ''); ?>
               </div>

               

               <!-- posts -->
               <h3><?php echo  ($category->name); ?> Practice MCQ Question and Answer</h3>
                
                        <?php
                           $bg_class_arr = ['success','danger','info','warning','active'];
                           if (isset($posts) && !empty($posts) && $table_view ===  false) {
                           $prefix_url =  'mcqs'; 
                           foreach ($posts as $item) { ?> 
                           <article class="col-sm-12  ">
                           <h3 style="margin-top: 10px;"> 
                              <a title="Practice MCQ Questions and Answers on <?php echo html_escape($category->name); ?> - <?php echo html_escape($item->name); ?>" href="<?php echo base_url($prefix_url.'/'.$item->slug); ?>">
                              <img src="<?php echo base_url(); ?>assets/img/mcq-question-answer.png" class="margin-bottom-5" class="img-responsive"><?php echo html_escape($item->name); ?></a>
                           </h3>
                        </article>
                        <?php } ?> 
                        <?php } else { ?> 
                        <table class="mcqcategories table">
                           <tbody>
                              <tr >
                                 <?php  
                                    $counter = 0;
                                    foreach ($posts as $k => $v) {
                                       $prefix_url =  'mcqs';  ?>
                                 <td class="<?php echo $bg_class_arr[mt_rand(0,4)] ?>"><a title="Practice MCQ Questions and Answers on <?php echo html_escape($v->name); ?> " href="<?php echo base_url($prefix_url.'/'.$v->slug); ?>">
                                    <?php echo html_escape($v->name); ?>
                                    </a>
                                 </td>
                                 <?php
                                    
                                    $counter++;

                                    if ($counter % 4 == 0) {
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
               <!-- /.posts -->
 
            <?php $this->load->view("partials/_socials"); ?>                       
            </div>
            <div class="text-justify">
               <?php echo  (isset($category->extra_description) ? $category->extra_description .'<br/>' : ''); ?>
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