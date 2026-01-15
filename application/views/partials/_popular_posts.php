<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!--Partial: Popular Posts-->
<div class="widget-title widget-popular-posts-title">
    <h4 class="title"><?php echo html_escape(trans("popular_posts")); ?></h4>
</div>

<div class="col-sm-12 widget-body">
    <div class="row">
        <ul class="widget-list w-popular-list">

            <!--List  popular posts-->
            <?php if (!empty($this->popular_posts)):
                foreach ($this->popular_posts as $item): ?>
                    <li>
                         
                        <div class="left">
                            <h3 class="title p-10">
                                <a  title="<?php echo html_escape( $item->title); ?>" href="<?php echo generate_post_url($item); ?>">
                                    <?php echo html_escape(character_limiter($item->title, 55, '...')); ?>
                                </a>
                            </h3>
                             
                        </div>
                    </li>
                <?php endforeach;
            endif; ?>
        </ul>
    </div>
</div>
