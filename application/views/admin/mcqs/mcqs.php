<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
    <div class="box-header with-border">
        <div class="left">
            <h3 class="box-title"><?php echo trans('mcqs'); ?></h3>
        </div>
        <div class="right">
            <a href="<?php echo admin_url(); ?>add-mcqs" class="btn btn-success btn-add-new">
                <i class="fa fa-plus"></i>
                <?php echo trans('add_mcqs'); ?>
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
                            <!-- <th><?php echo trans('category'); ?></th> -->
                            <th><?php echo trans('question'); ?></th>
                            <th><?php echo trans('status'); ?></th>
                            <th><?php echo trans('date'); ?></th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($mcqs as $item): ?>
                            <tr>
                                <td><?php echo html_escape($item->id); ?></td>
                                <!-- <td>
									<?php
									$category_array = get_mcq_category_array($item->category_id);
									if (!empty($category_array['parent_category'])):?>
										<label class="label label-table m-r-5 bg-primary">
											<?php echo html_escape($category_array['parent_category']->name); ?>
										</label>
									<?php endif;
									if (!empty($category_array['subcategory'])):?>
										<label class="label label-table m-r-5 bg-gray">
											<?php echo html_escape($category_array['subcategory']->name); ?>
										</label>
									<?php endif; ?>
								</td> -->
                                <td class="break-word"><?php echo html_escape($item->question); ?>
                                </td>
                                <td>
                                    <?php if ($item->status == 1): ?>
                                        <label class="label label-success"><?php echo trans('active'); ?></label>
                                    <?php else: ?>
                                        <label class="label label-danger"><?php echo trans('inactive'); ?></label>
                                    <?php endif; ?>
                                </td>

                                <td class="nowrap"><?php echo formatted_date($item->created_at); ?></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn bg-purple dropdown-toggle btn-select-option"
                                                type="button"
                                                data-toggle="dropdown"><?php echo trans('select_option'); ?>
                                            <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu options-dropdown">
                                            <li>
                                                <a href="<?php echo admin_url(); ?>update-mcqs/<?php echo html_escape($item->id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0)" onclick="delete_item('faqs_controller/delete_faqs_post','<?php echo $item->id; ?>','<?php echo trans("confirm_faqs"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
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