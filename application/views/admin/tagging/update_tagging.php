<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
   <div class="col-lg-7 col-md-5">
      <div class="box box-primary">
         <div class="box-header with-border">
            <h3 class="box-title"><?php echo trans("update_tagging"); ?></h3>
         </div>
         <!-- /.box-header -->
         <!-- form start -->
         <?php echo form_open('tagging_controller/update_tagging_post'); ?>
         <input type="hidden" name="id" value="<?php echo html_escape($tagging->id); ?>"> 
         <input type="hidden" name="redirect_url" value="<?php echo $this->input->get('redirect_url'); ?>">
         <div class="box-body">
            <!-- include message block -->
            <?php $this->load->view('admin/includes/_messages'); ?>
             
            <div class="form-group">
               <label><?php echo trans("tagging_name"); ?></label>
               <input type="text" class="form-control" name="name" placeholder="<?php echo trans("name"); ?>"
                  value="<?php echo html_escape($tagging->name); ?>" maxlength="200" required>
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans("slug"); ?>
               <small>(<?php echo trans("slug_exp"); ?>)</small>
               </label>
               <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                  value="<?php echo html_escape($tagging->slug); ?>"  >
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('meta_title'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="meta_title"
                  placeholder="<?php echo trans('meta_title'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($tagging->meta_title); ?>"  >
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="meta_description"
                  placeholder="<?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($tagging->meta_description); ?>" >
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="keywords"
                  placeholder="<?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($tagging->keywords); ?>"  >
            </div> 
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-12">
                     <label class="control-label"><?php echo trans('short_description'); ?></label>
                     <div class="row">
                        <div class="col-sm-12 editor-buttons">
                        </div>
                     </div>
                     <textarea class="tinyMCE form-control" name="short_description"><?php echo $tagging->short_description; ?></textarea>
                  </div>
               </div>
            </div>
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-12">
                     <label class="control-label"><?php echo trans('description'); ?></label>
                     <div class="row">
                        <div class="col-sm-12 editor-buttons">
                        </div>
                     </div>
                     <textarea class="tinyMCE form-control" name="description"><?php echo $tagging->description; ?></textarea>
                  </div>
               </div>
            </div>
             
             
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-4 col-xs-12">
                     <label><?php echo trans('status'); ?></label>
                  </div>
                  <div class="col-md-4 col-sm-4 col-xs-12 col-option">
                     <input type="radio" id="status_1" name="status" value="1" class="square-purple" <?php echo ($tagging->status == '1') ? 'checked' : ''; ?>>
                     <label for="status_1" class="cursor-pointer"><?php echo trans('yes'); ?></label>
                  </div>
                  <div class="col-md-4 col-sm-4 col-xs-12 col-option">
                     <input type="radio" id="status_2" name="status" value="0" class="square-purple" <?php echo ($tagging->status != '1') ? 'checked' : ''; ?>>
                     <label for="status_2" class="cursor-pointer"><?php echo trans('no'); ?></label>
                  </div>
               </div>
            </div>
         </div>
         <!-- /.box-body -->
         <div class="box-footer">
            <button type="submit" class="btn btn-primary pull-right"><?php echo trans('save_changes'); ?> </button>
         </div>
         <!-- /.box-footer -->
         <?php echo form_close(); ?><!-- form end -->
      </div>
      <!-- /.box -->
   </div>
</div>