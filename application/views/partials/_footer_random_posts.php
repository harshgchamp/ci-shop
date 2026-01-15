<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!--Partial: Footer Random Posts-->
<div class="footer-widget f-widget-random">
    <div class="col-sm-12">
        <div class="row">
            <h4 class="title"><?php echo html_escape($column_heading); ?></h4>
            <div class="title-line"></div>
            <ul class="f-random-list">
                <?php 
                    if (!empty($this->footlinks[$column])){ 
                        foreach ($this->footlinks[$column] as $item){ ?>
                <li>
                    <p class="title">
                        <a title="<?php echo html_escape($item->link_text); ?>" href="<?php echo html_escape($item->link_url); ?>"><?php echo html_escape($item->link_text); ?>
                        </a>
                    </p>
                </li>
                <?php 
                    }
                    } ?>
            </ul>
        </div>
    </div>
</div>