<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">

            <div class="box-header with-border">
                <h3 class="box-title"><?php echo trans('update_faqs'); ?></h3>
            </div>
            <!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open('faqs_controller/update_faqs_post'); ?>

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>

                <input type="hidden" name="id" value="<?php echo html_escape($faqs->id); ?>">
                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?></label>
                    <input type="text" class="form-control max-600" name="title" placeholder="<?php echo trans('title'); ?>"
                        value="<?php echo html_escape($faqs->title); ?>"   required>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('category'); ?></label>
                    <select id="categories" name="category_id" class="form-control max-600" onchange="get_sub_categories(this.value);"  >
                        <option value=""><?php echo trans('select'); ?></option>
                        <?php foreach ($categories as $item): ?>
                            <option value="<?php echo html_escape($item->id); ?>" <?php echo ($item->id == $category_id) ? 'selected' : ''; ?>><?php echo html_escape($item->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('subcategory'); ?></label>
                    <select id="subcategories" name="subcategory_id" class="form-control max-600">
                        <option value="0"><?php echo trans('select'); ?></option>
                        <?php foreach ($subcategories as $item): ?>
                            <option value="<?php echo html_escape($item->id); ?>" <?php echo ($item->id == $subcategory_id) ? 'selected' : ''; ?>><?php echo html_escape($item->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php echo trans("post"); ?></label>
                    <select name="post_id" class="form-control max-600">
                    <option value="0"><?php echo trans('select'); ?></option>
                        <?php foreach ($posts as $item): ?>
                            <option value="<?php echo $item->id; ?>" <?php echo ($faqs->post_id == $item->id) ? 'selected' : ''; ?>><?php echo $item->title; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('question'); ?></label>
                    <textarea class="form-control text-area"
                              name="questions[]" placeholder="<?php echo trans('question'); ?>"  required><?php echo html_escape($faqs->question); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('answer'); ?></label>
                    <textarea class="form-control text-area"
                              name="answers[]" placeholder="<?php echo trans('answer'); ?>"   required><?php echo html_escape($faqs->answer); ?></textarea>
                </div>
                
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-3 col-xs-12">
                            <label><?php echo trans('status'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" id="rb_status_1" name="status" value="1" class="square-purple" <?php echo ($faqs->status == "1") ? 'checked' : ''; ?>>
                            <label for="rb_status_1" class="cursor-pointer"><?php echo trans('active'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" id="rb_status_2" name="status" value="0" class="square-purple" <?php echo ($faqs->status == "0") ? 'checked' : ''; ?>>
                            <label for="rb_status_2" class="cursor-pointer"><?php echo trans('inactive'); ?></label>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <button type="submit" class="btn btn-primary pull-right"><?php echo trans('save_changes'); ?></button>
            </div>
            <!-- /.box-footer -->
            <?php echo form_close(); ?><!-- form end -->
        </div>
    </div>
</div>