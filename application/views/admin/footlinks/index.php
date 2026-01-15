<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
    <div class="box-header with-border">
        <div class="left">
            <h3 class="box-title"><?php echo trans('footlinks'); ?></h3>
        </div>
        <div class="right">
            <a href="<?php echo admin_url(); ?>add-footlinks" class="btn btn-success btn-add-new">
                <i class="fa fa-plus"></i>
                <?php echo trans('add_footlinks'); ?>
            </a>
        </div>
    </div><!-- /.box-header -->


    <div class="box-body">
        <div class="row">
            <!-- include message block -->
            <div class="col-sm-12">
                <?php $this->load->view('admin/includes/_messages'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped dataTable" id="cs_datatable_lang" role="grid"
                           aria-describedby="example1_info">
                        <thead>
                        <tr role="row">
                            <th width="20"><?php echo trans('id'); ?></th>
                            <th><?php echo 'Column Area'; ?></th>
                            <th><?php echo trans('title'); ?></th>
                            <th><?php echo trans('link_text'); ?></th>
                            <th><?php echo trans('link_url'); ?></th>
                            <th><?php echo trans('order'); ?></th>
                            <th><?php echo trans('date'); ?></th>
                            <th class="max-width-50"><?php echo trans('options'); ?></th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($footlinks as $item): ?>
                            <tr>
                                <td><?php echo html_escape($item->id); ?></td>
                                <td><?php echo $footlinks_areas[$item->footlinks_areas_id]; ?></td>
                                <td><?php echo html_escape($item->heading); ?></td>
                                <td><?php echo html_escape($item->link_text); ?></td>
                                <td><?php echo html_escape($item->link_url); ?></td>
                                <td><?php echo html_escape($item->link_order); ?></td>

                                <td class="nowrap"><?php echo helper_date_format($item->created_at); ?></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn bg-purple dropdown-toggle btn-select-option"
                                                type="button"
                                                data-toggle="dropdown"><?php echo trans('select_option'); ?>
                                            <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu options-dropdown">
                                            <li>
                                                <a href="<?php echo admin_url(); ?>update-footlinks/<?php echo html_escape($item->id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0)" onclick="delete_item('footlinks_controller/delete_footlinks_post','<?php echo $item->id; ?>','<?php echo trans("confirm_footlinks"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div><!-- /.box-body -->
</div>