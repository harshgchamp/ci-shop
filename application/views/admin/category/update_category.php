<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
   <div class="col-lg-7 col-md-5">
      <div class="box box-primary">
         <div class="box-header with-border">
            <h3 class="box-title"><?php echo trans("update_category"); ?></h3>
         </div>
         <!-- /.box-header -->
         <!-- form start -->
         <?php echo form_open('category_controller/update_category_post'); ?>
         <input type="hidden" name="id" value="<?php echo html_escape($category->id); ?>">
         <input type="hidden" name="parent_id" value="0">
         <input type="hidden" name="redirect_url" value="<?php echo $this->input->get('redirect_url'); ?>">
         <div class="box-body">
            <!-- include message block -->
            <?php $this->load->view('admin/includes/_messages'); ?>
            <div class="form-group">
               <label><?php echo trans("language"); ?></label>
               <select name="lang_id" class="form-control">
                  <?php foreach ($languages as $language): ?>
                  <option value="<?php echo $language->id; ?>" <?php echo ($category->lang_id == $language->id) ? 'selected' : ''; ?>><?php echo $language->name; ?></option>
                  <?php endforeach; ?>
               </select>
            </div>
            <div class="form-group">
               <label><?php echo trans("category_name"); ?></label>
               <input type="text" class="form-control" name="name" placeholder="<?php echo trans("category_name"); ?>"
                  value="<?php echo html_escape($category->name); ?>" maxlength="200" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans("slug"); ?>
               <small>(<?php echo trans("slug_exp"); ?>)</small>
               </label>
               <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                  value="<?php echo html_escape($category->slug); ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('meta_title'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="meta_title"
                  placeholder="<?php echo trans('meta_title'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($category->meta_title); ?>"  >
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="meta_description"
                  placeholder="<?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($category->meta_description); ?>" >
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="keywords"
                  placeholder="<?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($category->keywords); ?>"  >
            </div>
            <div class="form-group">
               <label><?php echo trans('order'); ?></label>
               <input type="number" class="form-control" name="category_order" placeholder="<?php echo trans('order'); ?>"
                  value="<?php echo html_escape($category->category_order); ?>" min="1"   required>
            </div>
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-12">
                     <label class="control-label"><?php echo trans('short_description'); ?></label>
                     <div class="row">
                        <div class="col-sm-12 editor-buttons">
                        </div>
                     </div>
                     <textarea class="tinyMCE form-control" name="short_description"><?php echo $category->short_description; ?></textarea>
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
                     <textarea class="tinyMCE form-control" name="description"><?php echo $category->description; ?></textarea>
                  </div>
               </div>
            </div>
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-12">
                     <label class="control-label"><?php echo trans('extra_description'); ?></label>
                     <div class="row">
                        <div class="col-sm-12 editor-buttons">
                        </div>
                     </div>
                     <textarea class="tinyMCE form-control" name="extra_description"><?php echo $category->extra_description; ?></textarea>
                  </div>
               </div>
            </div>
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-4 col-xs-12">
                     <label><?php echo trans('is_mcq_cat'); ?></label>
                  </div>
                  <div class="col-md-4 col-sm-4 col-xs-12 col-option">
                     <input type="radio" id="is_mcq_cat_1" name="is_mcq_cat" value="1" class="square-purple" <?php echo ($category->is_mcq_cat == '1') ? 'checked' : ''; ?>>
                     <label for="is_mcq_cat_1" class="cursor-pointer"><?php echo trans('yes'); ?></label>
                  </div>
                  <div class="col-md-4 col-sm-4 col-xs-12 col-option">
                     <input type="radio" id="is_mcq_cat_2" name="is_mcq_cat" value="0" class="square-purple" <?php echo ($category->is_mcq_cat != '1') ? 'checked' : ''; ?>>
                     <label for="is_mcq_cat_2" class="cursor-pointer"><?php echo trans('no'); ?></label>
                  </div>
               </div>
            </div>
            <div class="form-group">
               <div class="row">
                  <div class="col-sm-4 col-xs-12">
                     <label><?php echo trans('show_on_menu'); ?></label>
                  </div>
                  <div class="col-md-4 col-sm-4 col-xs-12 col-option">
                     <input type="radio" id="rb_show_on_menu_1" name="show_on_menu" value="1" class="square-purple" <?php echo ($category->show_on_menu == '1') ? 'checked' : ''; ?>>
                     <label for="rb_show_on_menu_1" class="cursor-pointer"><?php echo trans('yes'); ?></label>
                  </div>
                  <div class="col-md-4 col-sm-4 col-xs-12 col-option">
                     <input type="radio" id="rb_show_on_menu_2" name="show_on_menu" value="0" class="square-purple" <?php echo ($category->show_on_menu != '1') ? 'checked' : ''; ?>>
                     <label for="rb_show_on_menu_2" class="cursor-pointer"><?php echo trans('no'); ?></label>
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