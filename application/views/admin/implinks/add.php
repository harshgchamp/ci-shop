<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">

            <div class="box-header with-border">
                <div class="left">
                    <h3 class="box-title"><?php echo trans('add_implinks'); ?></h3>
                </div>
                <div class="right">
                    <a href="<?php echo admin_url(); ?>implinks" class="btn btn-success btn-add-new">
                        <i class="fa fa-bars"></i>
                        <?php echo trans('implinks'); ?>
                    </a>
                </div>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open('implinks_controller/add_implinks_post'); ?>

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>
                 
                <div class="form-group">
                    <label class="control-label"><?php echo trans('link_text'); ?></label>
                    <input type="text" class="form-control max-600" name="link_text" placeholder="<?php echo trans('link_text'); ?>"
                        value="<?php echo old('link_text'); ?>"   required>
                </div> 

                <div class="form-group">
                    <label class="control-label"><?php echo trans('link_url'); ?></label>
                    <input type="text" class="form-control max-600" name="link_url" placeholder="<?php echo trans('link_url'); ?>"
                        value="<?php echo old('link_url'); ?>"   required>
                </div> 

                <div class="form-group">
                    <label><?php echo trans('order'); ?></label>
                    <input type="number" class="form-control" name="link_order" placeholder="<?php echo trans('order'); ?>" value="1" min="1" style="width: 300px;max-width: 100%;" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="box-imper">
                <button type="submit" class="btn btn-primary pull-right"><?php echo trans('add_implinks'); ?></button>
                </div>
 

            </div>
            <!-- /.box-body -->
            
            <!-- /.box-imper -->
            <?php echo form_close(); ?><!-- form end -->
        </div>
    </div>
</div>