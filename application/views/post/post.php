<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Section: main -->
<section id="main">
	<div class="container">
		<div class="row">
			<!-- breadcrumb -->
			<div class="page-breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo lang_base_url(); ?>"> <?php echo html_escape(trans("home")); ?></a></li>
					<?php $category_array = get_category_array($post->category_id);
					if (!empty($category_array['parent_category'])):?>
						<li class="breadcrumb-item">
							<a href="<?php echo generate_category_url(null, $category_array['parent_category']->slug); ?>"><?php echo html_escape($category_array['parent_category']->name); ?></a>
						</li>
					<?php endif; ?>
					<?php if (!empty($category_array['subcategory'])): ?>
						<li class="breadcrumb-item">
							<a href="<?php echo generate_category_url($category_array['parent_category']->slug, $category_array['subcategory']->slug); ?>"><?php echo html_escape($category_array['subcategory']->name); ?></a>
						</li>
					<?php endif; ?>
					<li class="breadcrumb-item active"><?php echo html_escape($post->optional_breadcrumb ? $post->optional_breadcrumb : $post->title ); ?></li>
				</ol>
			</div>

			<div class="col-sm-12 col-md-8">
				<div class="content">
					<?php $this->load->view("partials/_socials"); ?>
					<div class="post-content">
						<div class="post-title">
							<h1 class=""><?php echo html_escape($post->title); ?></h1>
						</div>
						<div class="post-meta">
							 <span>
								<a href="<?php echo lang_base_url(); ?>profile/<?php echo html_escape($post->user_slug); ?>">
								<?php echo html_escape($post->username); ?>
								</a>
							</span>
							<span><i class="icon-clock"></i>&nbsp;&nbsp;<?php echo helper_date_format($post->created_at); ?></span>

							<?php if ($general_settings->comment_system == 1) : ?>
								<span><i class="icon-comment"></i>&nbsp;&nbsp;<?php echo helper_get_comment_count($post->id); ?> </span>
							<?php endif; ?>

							<!--Show if enabled-->
							<?php if ($general_settings->show_pageviews == 1) : ?>
								<span><i class="icon-eye"></i>&nbsp;&nbsp;<?php echo $post->hit; ?></span>
							<?php endif; ?> 
							 
						</div>
						<?php if (!empty($post->summary)): ?>
							<div class="post-summary">
								<p>
									<?php echo $post->summary; ?>
								</p>
							</div>
						<?php endif; ?>
						<?php if (!empty($post->video_embed_code)): ?>
							<div class="post-video">
								<div class="embed-responsive embed-responsive-16by9">
									<iframe class="embed-responsive-item" src="<?php echo $post->video_embed_code; ?>" allowfullscreen></iframe>
								</div>
							</div>
						<?php else: ?>
							<div class="post-image">
								<?php if (!empty($additional_images)) :
									$this->load->view("post/_post_details_slider", ["ad_space" => "post_top"]);
								else:
									if (!empty($post->image_big)): ?>
										<img src="<?php echo get_post_image($post, 'big'); ?>" class="img-responsive center-image" alt="<?php echo html_escape($post->title); ?>"/>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>
 
						<div class="post-text text-style">

							<?php echo $post->content; ?>
							 
						</div>
 
						<!-- faqs start -->
						<?php  
						if (isset($faqs) && !empty($faqs)) {
						?>
						<div class="panel-group" id="accordion">
						<h2 class="page-title"><?php echo $faqs[0]->title; ?></h2>
								
							<?php if (isset($faqs) && !empty($faqs)) { ?>
								<?php foreach ($faqs as $index => $faq) { ?>
									<div class="panel panel-default">
										<div class="panel-heading">
											<h3 class="panel-title">
												<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $faq->id; ?>">
													<span class="glyphicon <?php echo $index === 0 ? 'glyphicon-minus' : 'glyphicon-plus'; ?>"></span>
													<?php echo $faq->question; ?>
												</a>
											</h3>
										</div>
										<div id="collapse<?php echo $faq->id; ?>" class="panel-collapse collapse <?php echo $index === 0 ? 'in' : ''; ?>">
											<div class="panel-body">
												<?php echo $faq->answer; ?>
											</div>
										</div>
									</div>
								<?php } ?>
							<?php } ?>
						</div> 
						<?php } ?>
						<!-- faqs end -->

						<?php  
                        if (isset($post_tags) && !empty($post_tags)) { ?>
						<div class="post-tags">
							<h3 class="tags-title"><?php echo html_escape(trans("tags")); ?></h3>
							<br/><br/>
							<ul class="tag-list">
								<?php
								 foreach ($post_tags as $tag) { ?>
									<li>
										<a href="<?php echo lang_base_url() . 'tags/' . html_escape($tag->slug); ?>">
											<?php echo html_escape($tag->name); ?>
										</a>
									</li>
								<?php } ?>
							</ul>
						</div>
						<?php } ?>

						<div class="col-sm-12 col-xs-12">
							<div class="row">
								<div class="bn-bottom-post">
									<?php $this->load->view("partials/_ad_spaces", ["ad_space" => "post_bottom"]); ?>
								</div>
							</div>
						</div>
									
					</div><!--/post-content-->

					<!--include about author -->
					<?php $this->load->view('post/_post_about_author', ['post_user' => $post_user]); ?>

					<?php $this->load->view("partials/_socials"); ?>
					
					<div class="related-posts">
						<div class="related-post-title">
							<h4 class="title"><?php echo html_escape(trans("related_posts")); ?></h4>
						</div>
						<div class="row related-posts-row">
							<ul class="post-list">
								<?php foreach ($related_posts as $item): ?>

									<li class="col-sm-4 col-xs-12 related-posts-col">
										<a href="<?php echo lang_base_url() . html_escape($item->title_slug); ?>">
											<?php $this->load->view("post/_post_image", ['post_item' => $item, 'type' => 'mid']); ?>
										</a>
										<h5>
											<a href="<?php echo lang_base_url() . html_escape($item->title_slug); ?>">
												<?php echo html_escape(character_limiter($item->title, 70, '...')); ?>
											</a>
										</h5>
									</li>

								<?php endforeach; ?>
							</ul>
						</div>
					</div>
					

					<div class="col-sm-12 col-xs-12">
						<div class="row">
							<div class="comment-section">
								<?php if ($general_settings->comment_system == 1 || $general_settings->facebook_comment == 1): ?>
									<ul class="nav nav-tabs">
										<?php if ($general_settings->comment_system == 1): ?>
											<li class="active"><a data-toggle="tab" href="#comments"><?php echo trans("comments"); ?></a></li>
										<?php endif; ?>
									 
									</ul>

									<div class="tab-content">
										<?php if ($general_settings->comment_system == 1): ?>
											<div id="comments" class="tab-pane fade in active">
												<!-- include comments -->
												<?php $this->load->view('post/_make_comment'); ?>
												<div id="comment-result">
													<?php $this->load->view('post/_comments'); ?>
												</div>
											</div>
										<?php endif; ?>
										<?php if ($general_settings->facebook_comment == 1): ?>
											<div class="tab-pane container " id="facebook_comments">

											</div>
										<?php endif; ?>
										<?php if ($general_settings->comment_system == 1): ?>
											<div id="facebook_comments" class="tab-pane <?php echo ($general_settings->comment_system != 1) ? 'active' : 'fade'; ?>">
												<div class="fb-comments" data-href="<?php echo current_url(); ?>" data-width="100%" data-numposts="5"
													 data-colorscheme="light"></div>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>


				</div>

			</div>

			<div class="col-sm-12 col-md-4">
				<!--Sidebar-->
				<?php $this->load->view('partials/_sidebar'); ?>
			</div><!--/col-->
		</div>
	</div>
</section>
<!-- /.Section: main -->
<script>
    $(".fb-comments").attr("data-href", window.location.href);
</script>
<?php
if ($general_settings->facebook_comment == 1) {
	echo $general_settings->facebook_comment;
} ?>
