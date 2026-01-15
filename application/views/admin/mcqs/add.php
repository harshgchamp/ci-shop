<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">

            <div class="box-header with-border">
                <div class="left">
                    <h3 class="box-title"><?php echo trans('add_mcqs'); ?></h3>
                </div>
                <div class="right">
                    <a href="<?php echo admin_url(); ?>mcqs" class="btn btn-success btn-add-new">
                        <i class="fa fa-bars"></i>
                        <?php echo trans('mcqs'); ?>
                    </a>
                </div>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open('mcqs_controller/add_mcqs_post'); ?>

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>
                 

                <div class="form-group">
                    <label class="control-label"><?php echo trans('category'); ?></label>
                    <select id="categories" name="category_id" class="form-control max-600" onchange="get_mcq_sub_categories(this.value);" required>
                        <option   value=""><?php echo trans('select'); ?></option>
                        <?php foreach ($top_categories as $item): ?>
                            <?php if ($item->id == old('category_id')): ?>
                                <option value="<?php echo html_escape($item->id); ?>"
                                        selected><?php echo html_escape($item->name); ?></option>
                            <?php else: ?>
                                <option value="<?php echo html_escape($item->id); ?>"><?php echo html_escape($item->name); ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('subcategory'); ?></label>
                    <select id="subcategories" name="subcategory_id" class="form-control max-600">
                        <option  value="0"><?php echo trans('select'); ?></option>
                    </select>
                </div>

                
            <div class="form-group">
               <label class="control-label"><?php echo trans('meta_title'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="meta_title"
                  placeholder="<?php echo trans('meta_title'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo old('meta_title'); ?>"  >
            </div>
            <div class="form-group">
               <label class="control-label"><?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)</label>
               <input type="text" class="form-control" name="meta_description"
                  placeholder="<?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo old('meta_description'); ?>" >
            </div>

            <div class="form-group">
               <label class="control-label"><?php echo trans("slug"); ?>
              
               </label>
               <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                  value="<?php echo old('slug'); ?>"  >
            </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('question'); ?></label> 
                    <textarea class="tinyMCE form-control" name="question"><?php echo old('question'); ?></textarea>
                </div> 

                <div class="form-group">
                    <label class="control-label"><?php echo trans('option_1'); ?></label>
                    <input type="text" class="form-control" name="option_1" placeholder="<?php echo trans('option_1'); ?>"
                        value="<?php echo old('option_1'); ?>"   >
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('option_2'); ?></label>
                    <input type="text" class="form-control" name="option_2" placeholder="<?php echo trans('option_2'); ?>"
                        value="<?php echo old('option_2'); ?>"   >
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('option_3'); ?></label>
                    <input type="text" class="form-control" name="option_3" placeholder="<?php echo trans('option_3'); ?>"
                        value="<?php echo old('option_3'); ?>"   >
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('option_4'); ?></label>
                    <input type="text" class="form-control" name="option_4" placeholder="<?php echo trans('option_4'); ?>"
                        value="<?php echo old('option_4'); ?>"   >
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('answer'); ?></label>
                    <select id="answer" name="answer" class="form-control max-600"   required>
                        <option disabled value=""><?php echo trans('select'); ?></option>
                        <option value="1"><?php echo trans('option_1'); ?></option>
                        <option value="2"><?php echo trans('option_2'); ?></option>
                        <option value="3"><?php echo trans('option_3'); ?></option>
                        <option value="4"><?php echo trans('option_4'); ?></option>
                        
                    </select>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('explanation'); ?></label>
                    <textarea class="tinyMCE form-control" name="explanation"><?php echo old('explanation'); ?></textarea>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-3 col-xs-12">
                            <label><?php echo trans('status'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" id="rb_status_1" name="status" value="1" class="square-purple" checked>
                            <label for="rb_status_1" class="cursor-pointer"><?php echo trans('active'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" id="rb_status_2" name="status" value="0" class="square-purple">
                            <label for="rb_status_2" class="cursor-pointer"><?php echo trans('inactive'); ?></label>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <button type="submit" class="btn btn-primary pull-right"><?php echo trans('add_mcqs'); ?></button>
            </div>
            <!-- /.box-footer -->
            <?php echo form_close(); ?><!-- form end -->
        </div>
    </div>
</div>