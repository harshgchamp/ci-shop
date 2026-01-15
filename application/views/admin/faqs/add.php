<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">

            <div class="box-header with-border">
                <div class="left">
                    <h3 class="box-title"><?php echo trans('add_faqs'); ?></h3>
                </div>
                <div class="right">
                    <a href="<?php echo admin_url(); ?>faqs" class="btn btn-success btn-add-new">
                        <i class="fa fa-bars"></i>
                        <?php echo trans('faqs'); ?>
                    </a>
                </div>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open('faqs_controller/add_faqs_post'); ?>

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>
                

                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?></label>
                    <input type="text" class="form-control max-600" name="title" placeholder="<?php echo trans('title'); ?>"
                        value="<?php echo old('title'); ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('category'); ?></label>
                    <select id="categories" name="category_id" class="form-control max-600" onchange="get_sub_categories(this.value);"  >
                        <option value=""><?php echo trans('select'); ?></option>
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
                        <option value="0"><?php echo trans('select'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php echo trans("post"); ?></label>
                    <select name="post_id" class="form-control max-600">
                    <option value="0"><?php echo trans('select'); ?></option>
                        <?php
                         foreach ($posts as $item): ?>
                            <option value="<?php echo $item->id; ?>" ><?php echo $item->title; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="dynamic-fields-container">
                <div class="form-group question-answer-pair">
                <label class="control-label"><?php echo trans('question'); ?></label>
                <textarea class="form-control text-area"
                            name="questions[]" 
                            placeholder="<?php echo trans('question'); ?>" 
                            required><?php echo old('question'); ?></textarea>

                <label class="control-label"><?php echo trans('answer'); ?></label>
                <textarea class="form-control text-area"
                            name="answers[]" 
                            placeholder="<?php echo trans('answer'); ?>"  
                            required><?php echo old('answer'); ?></textarea>
                <button type="button" class="btn btn-danger btn-remove-field" style="margin-top:10px;">-</button>
                </div>
                </div>

                <!-- Add Button -->
                <div>
                <button type="button" id="btn-add-field" class="btn btn-success">+</button>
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
                <button type="submit" class="btn btn-primary pull-right"><?php echo trans('add_faqs'); ?></button>
            </div>
            <!-- /.box-footer -->
            <?php echo form_close(); ?><!-- form end -->
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const dynamicFieldsContainer = document.getElementById("dynamic-fields-container");
    const btnAddField = document.getElementById("btn-add-field");

    // Add a new question and answer field
    btnAddField.addEventListener("click", function () {
        const newFieldGroup = document.createElement("div");
        newFieldGroup.className = "form-group question-answer-pair";

        newFieldGroup.innerHTML = `
            <label class="control-label">Question</label>
            <textarea class="form-control text-area"
                      name="questions[]" 
                      placeholder="Enter question" 
                      required></textarea>
                      
            <label class="control-label">Answer</label>
            <textarea class="form-control text-area"
                      name="answers[]" 
                      placeholder="Enter answer" 
                      required></textarea>
                      
            <button type="button" class="btn btn-danger btn-remove-field" style="margin-top:10px;">-</button>
        `;

        // Append to the container
        dynamicFieldsContainer.appendChild(newFieldGroup);

        // Attach remove functionality to the new remove button
        newFieldGroup.querySelector(".btn-remove-field").addEventListener("click", function () {
            newFieldGroup.remove();
        });
    });

    // Remove question-answer field
    dynamicFieldsContainer.addEventListener("click", function (event) {
        if (event.target && event.target.classList.contains("btn-remove-field")) {
            event.target.closest(".question-answer-pair").remove();
        }
    });
});

</script>