<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="widget-title">
	<h4 class="title"><?php echo html_escape(trans("random_posts")); ?></h4>
</div>
<div class="col-sm-12 widget-body">
	<div class="row">
        <?php if (!empty($this->random_posts)):?> 
					<?php $count = 0;
						foreach ($this->random_posts as $item) :
							if ($count < 5): ?> 
										<p >
											<a title="<?php echo html_escape($item->title); ?>" href="<?php echo generate_post_url($item); ?>">
												<?php echo html_escape($item->title); ?>
											</a>
										</p>  
							<?php
							endif;
							$count++;
						endforeach; ?> 
        <?php endif; ?>
	</div>
</div>
