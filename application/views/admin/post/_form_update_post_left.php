<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
	<div class="box-header with-border">
		<div class="left">
			<h3 class="box-title"><?php echo trans('post_details'); ?></h3>
		</div>
	</div><!-- /.box-header -->

	<div class="box-body">
		<!-- include message block -->
		<?php if (!empty($this->session->userdata('msg_error'))): ?>
			<div class="m-b-15">
				<div class="alert alert-danger alert-dismissable">
					<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
					<h4>
						<i class="icon fa fa-times"></i>
						<?php echo $this->session->userdata('msg_error');
						$this->session->unset_userdata('msg_error'); ?>
					</h4>
				</div>
			</div>
		<?php endif; ?>

		<!--print custom success message-->
		<?php if (!empty($this->session->userdata('msg_success'))): ?>
			<div class="m-b-15">
				<div class="alert alert-success alert-dismissable">
					<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
					<h4>
						<i class="icon fa fa-check"></i>
						<?php echo $this->session->userdata('msg_success');
						$this->session->unset_userdata('msg_success') ?>
					</h4>
				</div>
			</div>
		<?php endif; ?>

		<input type="hidden" name="id" value="<?php echo html_escape($post->id); ?>">
		<input type="hidden" name="referrer" class="form-control" value="<?php echo $this->agent->referrer(); ?>">

		<div class="form-group">
			<label class="control-label"><?php echo trans('title'); ?></label>
			<input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
				   value="<?php echo html_escape($post->title); ?>"   required>
		</div>

		<div class="form-group">
			<label class="control-label"><?php echo trans('slug'); ?>
				<small>(<?php echo trans('slug_exp'); ?>)</small>
			</label>
			<input type="text" class="form-control" name="title_slug" placeholder="<?php echo trans('slug'); ?>"
				   value="<?php echo html_escape($post->title_slug); ?>"  >
		</div>

		<div class="form-group">
		<label class="control-label"><?php echo trans('meta_description'); ?> (<?php echo trans('meta_tag'); ?>)</label>
			<textarea class="form-control text-area" name="meta_description"
					  placeholder="<?php echo trans('meta_description'); ?>  (<?php echo trans('meta_tag'); ?>)"  ><?php echo html_escape($post->meta_description); ?></textarea>
		</div>

		<div class="form-group">
			<label class="control-label"><?php echo trans('summary'); ?> & <?php echo trans("description"); ?>  </label>
			<textarea class="form-control text-area" name="summary"
					  placeholder="<?php echo trans('summary'); ?> & <?php echo trans("description"); ?>"  ><?php echo html_escape($post->summary); ?></textarea>
		</div>

		<div class="form-group">
			<label class="control-label"><?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)</label>
			<input type="text" class="form-control" name="keywords"
				   placeholder="<?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($post->keywords); ?>"  >
		</div>


		<?php if (is_admin()): ?>
			<div class="form-group">
				<div class="row">
					<div class="col-sm-3 col-xs-12">
						<label><?php echo trans('visibility'); ?></label>
					</div>
					<div class="col-md-2 col-sm-4 col-xs-12 col-option">
						<input type="radio" id="rb_visibility_1" name="visibility" value="1" class="square-purple" <?php echo ($post->visibility == 1) ? 'checked' : ''; ?>>
						<label for="rb_visibility_1" class="cursor-pointer"><?php echo trans('show'); ?></label>
					</div>
					<div class="col-md-2 col-sm-4 col-xs-12 col-option">
						<input type="radio" id="rb_visibility_2" name="visibility" value="0" class="square-purple" <?php echo ($post->visibility == 0) ? 'checked' : ''; ?>>
						<label for="rb_visibility_2" class="cursor-pointer"><?php echo trans('hide'); ?></label>
					</div>
				</div>
			</div>
		<?php else: ?>
			<input type="hidden" name="visibility" value="0">
		<?php endif; ?>

		<?php if (is_admin()): ?>
			<div class="form-group">
				<div class="row">
					<div class="col-sm-3 col-xs-12">
						<label><?php echo trans('add_slider'); ?></label>
					</div>
					<div class="col-md-2 col-sm-4 col-xs-12 col-option">
						<input type="checkbox" name="is_slider" value="1" class="square-purple" <?php echo ($post->is_slider == 1) ? 'checked' : ''; ?>>
					</div>
				</div>
			</div>
		<?php else: ?>
			<input type="hidden" name="is_slider" value="<?php echo $post->is_slider; ?>">
		<?php endif; ?>

		<?php if (is_admin()): ?>
			<div class="form-group">
				<div class="row">
					<div class="col-sm-3 col-xs-12">
						<label><?php echo trans('add_picked'); ?></label>
					</div>
					<div class="col-md-2 col-sm-4 col-xs-12 col-option">
						<input type="checkbox" name="is_picked" value="1" class="square-purple" <?php echo ($post->is_picked == 1) ? 'checked' : ''; ?>>
					</div>
				</div>
			</div>
		<?php else: ?>
			<input type="hidden" name="is_picked" value="<?php echo $post->is_picked; ?>">
		<?php endif; ?>

		<div class="form-group">
			<div class="row">
				<div class="col-sm-3 col-xs-12">
					<label><?php echo trans('is_govt_post'); ?></label>
				</div>
				<div class="col-md-2 col-sm-4 col-xs-12 col-option">
					<input type="checkbox" name="is_govt_post" value="1" class="square-purple" <?php echo ($post->is_govt_post == 1) ? 'checked' : ''; ?>>
				</div>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label"><?php echo trans('tags'); ?></label>
			<select class="form-control" id="tags_1"  multiple  name="tags[]">
					<?php foreach ($all_tags as $tag) { ?>
					<option value="<?php echo $tag->id; ?>" <?php if (in_array($tag->id, $post_tags)) { echo 'selected'; } else { '' ; }   ?> ><?php echo $tag->name; ?></option>
					<?php } ?>
			</select>
			<small>(<?php echo trans('type_tag'); ?>)</small>
		</div>

		<div class="form-group">
			<div class="row">
				<div class="col-sm-12">
					<label class="control-label"><?php echo trans('optional_breadcrumb'); ?></label>
					<input type="text" class="form-control"
						   name="optional_breadcrumb" placeholder="<?php echo trans('optional_breadcrumb'); ?>"
						   value="<?php echo html_escape($post->optional_breadcrumb); ?>"  >
					<small>(Enter only the last part i.e. like Title)</small>
				</div>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label"><?php echo trans('optional_url'); ?></label>
			<input type="text" class="form-control"
				   name="optional_url" placeholder="<?php echo trans('optional_url'); ?>"
				   value="<?php echo html_escape($post->optional_url); ?>"  >
			<small>(Enter complete URL starting from https)</small>				   
		</div>

		<div class="form-group">
			<div class="row"> 
					<div class="col-sm-3">
						<label class="control-label"><?php echo trans('company'); ?></label>
						<input type="text" class="form-control"
							name="company" 
							placeholder="<?php echo trans('company'); ?> "
							value="<?php echo html_escape($post->company); ?>" >
					</div> 
			 
					<div class="col-sm-3">
						<label class="control-label"><?php echo trans('education'); ?></label>
						<input type="text" class="form-control"
							name="education" 
							placeholder="<?php echo trans('education'); ?> "
							value="<?php echo html_escape($post->education); ?>" >
					</div> 
			 
					<div class="col-sm-3">
						<label class="control-label"><?php echo trans('total_post'); ?></label>
						<input type="text" class="form-control"
							name="total_post" 
							placeholder="<?php echo trans('total_post'); ?> "
							value="<?php echo html_escape($post->total_post); ?>" >
					</div> 
			 
					<div class="col-sm-3">
						<label class="control-label"><?php echo trans('location'); ?></label>
						<input type="text" class="form-control"
							name="location" 
							placeholder="<?php echo trans('location'); ?> "
							value="<?php echo html_escape($post->location); ?>" >
					</div> 
			</div>

			<br/>
			<div class="row"> 
                <div class="col-sm-4">
				<label class="control-label"><?php echo trans('post_last_date'); ?></label> 
                    <div class='input-group date' id='datetimepicker'>
                        <input type='text' class="form-control" name="post_last_date" placeholder="<?php echo trans("post_last_date"); ?>" value="<?php echo $post->post_last_date; ?>" />
                        <span class="input-group-addon">
							<span class="glyphicon glyphicon-calendar"></span>
						</span>
                    </div>
                </div>
            </div> 
		</div> 


	</div>
</div>

<div class="row">
	<div class="col-sm-12">
		<label class="control-label"><?php echo trans('content'); ?></label>
		<div class="row">
			<div class="col-sm-12 editor-buttons">
				<button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#image_file_manager" data-image-type="editor"><i class="fa fa-image"></i>&nbsp;&nbsp;&nbsp;<?php echo trans("add_image"); ?></button>
			</div>
		</div>
		<textarea class="tinyMCE form-control" name="content"><?php echo $post->content; ?></textarea>
	</div>
</div>
