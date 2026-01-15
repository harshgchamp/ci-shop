<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Start Footer Section -->
<style>
	.imp-links a {
		
		font-weight: 500;
    font-size: 14px;
    line-height: 15px;
    letter-spacing: 0.03em;
	}

	.imp-links li {
		padding: 8px 0px;
	}

	hr { background-color: <?php echo $general_settings->site_color; ?>; height: 1px; border: 0; }

</style>
<footer id="footer">
    <div class="container">

	<div class="row imp-links">
		<div class="row widget-title text-center" style="color:<?php echo $general_settings->site_color; ?>"><strong>IMPORTNAT LINKS</strong></div>
		<br/>
            <?php
            $max_columns = 6;
            $max_items_per_column = 5; 
            
            $chunks = array_chunk($this->implinks, $max_items_per_column); // 6 items per column

            $columns = array_slice($chunks, 0, $max_columns);
			
            foreach ($columns as $col_links): ?>
                <div class="col-md-2 col-sm-6 mb-3">
					<ul class="f-random-list">
                        <?php foreach ($col_links as $link): ?>
                            <li>
								<p class="title">
                                <a title="<?= $link['link_text'] ?>" href="<?= $link['link_url'] ?>" class="imp-links"><?= $link['link_text'] ?></a>
								</p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

		<hr/>

        <div class="row footer-widgets">
            <!-- footer widget about-->
            <div class="col-sm-3 col-xs-12">
                <div class="footer-widget f-widget-about">
                    <div class="col-sm-12">
                        <div class="row">
                            <h4 class="title"><?php echo html_escape(trans("about")); ?></h4>
                            <div class="title-line"></div>
                            <p>
                                <?php echo html_escape($settings->about_footer); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div> 
            <?php for ($ij=2; $ij<5; $ij++) {
                $column_heading = $this->footlinks[$ij][0]->heading;
            ?>
            <!-- footer widget  posts-->
            <div class="col-sm-2 col-xs-12">
                <?php $this->load->view('partials/_footer_random_posts',['column'=> $ij,'column_heading'=>$column_heading]); ?>
            </div> 
            <?php } ?>
            <!-- footer widget follow us-->
            <div class="col-sm-3 col-xs-12">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="footer-widget f-widget-follow">
                            <div class="col-sm-12">
                                <div class="row">
                                    <h4 class="title"><?php echo html_escape(trans("social_media")); ?></h4>
                                    <div class="title-line"></div>
                                    <ul>
                                        <?php $this->load->view("partials/_social_links"); ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <p><?php echo html_escape(trans("newsletter_exp")); ?></p>
                        <?php echo form_open('home_controller/add_to_newsletter'); ?>
                        <div class="newsletter">
                            <div class="left">
                                <input type="email" name="email" id="newsletter_email" maxlength="199" placeholder="<?php echo html_escape(trans("email")); ?>" required <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                            </div>
                            <div class="right">
                                <button type="submit" class="newsletter-button"><?php echo trans("subscribe"); ?></button>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                    <div class="row">
                        <p id="newsletter">
                            <?php
                                if ($this->session->flashdata('news_error')):
                                	echo '<span class="text-danger">' . $this->session->flashdata('news_error') . '</span>';
                                endif;
                                
                                if ($this->session->flashdata('news_success')):
                                	echo '<span class="text-success">' . $this->session->flashdata('news_success') . '</span>';
                                endif;
                                ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- .col-md-3 -->
    </div>
    <!-- .row -->
    <!-- Copyright -->
    <div class="footer-bottom">
        <div class="row">
            <div class="col-md-12">
                <div class="footer-bottom-left">
                    <p><?php echo $settings->copyright; ?></p>
                </div>
                <div class="footer-bottom-right">
                    <ul class="nav-footer">
                        <?php foreach ($main_menu as $menu_item): ?>
                        <?php if ($menu_item->item_location == "footer"): ?>
                        <li>
                            <a href="<?php echo generate_menu_item_url($menu_item); ?>"><?php echo html_escape($menu_item->item_name); ?> </a>
                        </li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <!-- .row -->
    </div>
    </div>
</footer>
<!-- End Footer Section -->
 
<!-- Scroll Up Link -->
<a href="#" class="scrollup"><i class="icon-arrow-up"></i></a>
<!-- Slider js -->
<script src="<?php echo base_url(); ?>assets/vendor/slick/slick.min.js"></script>
<!-- Bootstrap js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<!-- Plugins -->
<script src="<?php echo base_url(); ?>assets/js/plugins.js"></script>
<!-- Theme js -->
<script src="<?php echo base_url(); ?>assets/js/script-3.9.min.js"></script>
<?php if (isset($page_type)):
    echo $general_settings->facebook_comment;
    endif; ?>
<script>$('<input>').attr({type: 'hidden', name: 'lang_folder', value: '<?php echo $this->selected_lang->folder_name; ?>'}).appendTo('form[method=post]');</script>
 
<?php if (isset($faqs) && !empty($faqs)) { ?>
<script>
    $(document).ready(function(){
        
    $('.collapse').on('shown.bs.collapse', function(){
     $(this).parent().find(".glyphicon-plus").removeClass("glyphicon-plus").addClass("glyphicon-minus");
     }).on('hidden.bs.collapse', function(){
     $(this).parent().find(".glyphicon-minus").removeClass("glyphicon-minus").addClass("glyphicon-plus");
     }); 
     });
</script>
<?php } ?>
</body>
</html>