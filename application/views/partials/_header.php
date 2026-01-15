<?php  defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="<?php echo $this->selected_lang->short_form ?>">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo  xss_clean($meta_title)  ?></title>
	<meta name="description" content="<?php echo  xss_clean(@$meta_description); ?>"/>
	<meta name="keywords" content="<?php echo xss_clean($keywords); ?>"/>
	<meta name="author" content="<?php echo $settings->application_name; ?>"/>
	<meta name="robots" content="index, follow">

	<meta property="og:locale" content="en-IN">
	<meta property="og:site_name" content="Gk Wizard">
	<?php if (isset($page_type)) { ?> 
    <meta property="og:title" content="<?php echo xss_clean($meta_title); ?>"/>
    <meta property="og:description" content="<?php echo xss_clean($meta_description); ?>"/>
    <meta property="og:url" content="<?php echo current_full_url(); ?>"/>
    <meta property="og:image" content="<?php echo $og_image; ?>"/> 
	
    <meta name="twitter:site" content="<?php echo $settings->application_name; ?>"/>
    <meta name="twitter:title" content="<?php echo xss_clean($post->summary); ?>"/>
    <meta name="twitter:description" content="<?php echo xss_clean($post->summary); ?>"/>
    <meta name="twitter:image" content="<?php echo $og_image; ?>"/>
<?php } else { ?>
    <meta property="og:image" content="<?php echo get_logo($general_settings); ?>"/> 
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="<?php echo xss_clean($meta_title); ?>"/>
    <meta property="og:description" content="<?php echo xss_clean(@$meta_description); ?>"/>
    <meta property="og:url" content="<?php echo current_full_url(); ?>"/>

    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:site" content="<?php echo $settings->application_name; ?>"/>
    <meta name="twitter:title" content="<?php echo xss_clean($meta_title); ?>"/>
    <meta name="twitter:description" content="<?php echo xss_clean(@$meta_description); ?>"/>
    <meta name="twitter:image" content="<?php echo get_logo($general_settings); ?>"/>
<?php } ?>

	<?php if (!empty($canonical_url)) { ?>
	<link rel="canonical" href="<?php echo $canonical_url; ?>"/>
	<?php } else { ?>
	<link rel="canonical" href="<?php echo current_full_url(); ?>"/>
	<?php } ?>

	<?php if (isset($current_page) && $current_page >= 2) { ?> 
		<link rel="prev" href="<?php echo current_url(); ?>/?page=<?php echo ($current_page -1); ?>" />
		<link rel="next" href="<?php echo current_url(); ?>/?page=<?php echo ($current_page +1); ?>" />
	<?php } elseif (isset($current_page) && $current_page <= 1 ) { ?>  
		<link rel="next" href="<?php echo current_url(); ?>/?page=<?php echo ($current_page +1); ?>" />
	<?php } ?>

	<link rel="alternate" hreflang="en-IN" href="<?php echo current_url(); ?>"/>
	
    <link rel="shortcut icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>assets/img/favicon-16x16.png"/>
	<link rel="shortcut icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>assets/img/favicon-32x32.png"/>
	<link rel="shortcut icon" type="image/png" sizes="96x96" href="<?php echo base_url(); ?>assets/img/favicon-96x96.png"/>
	
	<link rel="apple-touch-icon" sizes="60x60" href="<?php echo base_url(); ?>assets/img/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="120x120" href="<?php echo base_url(); ?>assets/img/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url(); ?>assets/img/apple-icon-180x180.png">

	<link rel="icon" type="image/png" sizes="48x48" href="<?php echo base_url(); ?>assets/img/android-icon-48x48.png">
	<link rel="icon" type="image/png" sizes="96x96" href="<?php echo base_url(); ?>assets/img/android-icon-96x96.png">
	<link rel="icon" type="image/png" sizes="192x192" href="<?php echo base_url(); ?>assets/img/android-icon-192x192.png">

    <?php echo $primary_font_url; ?>
    <?php echo $secondary_font_url; ?>
	<!-- Icons -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/font-icons/css/icons.min.css"/>
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap/css/bootstrap.min.css">
	<!-- Slider CSS -->
	<link href="<?php echo base_url(); ?>assets/vendor/slick/slick.min.css" rel="stylesheet"/>
	<!-- Magnific Popup CSS -->
	<link href="<?php echo base_url(); ?>assets/css/magnific-popup.min.css" rel="stylesheet"/>
	<!-- Style CSS -->
	<link href="<?php echo base_url(); ?>assets/css/style-3.9.min.css?1=3" rel="stylesheet"/>
<?php if ($this->general_settings->dark_mode == 1): ?>
    <link href="<?php echo base_url(); ?>assets/css/dark.min.css" rel="stylesheet"/>
<?php endif; ?>
	<!-- Color CSS -->
<?php if ($general_settings->site_color == '') : ?>
    <link href="<?php echo base_url(); ?>assets/css/colors/default.min.css" rel="stylesheet"/>
<?php else : ?>
    <link href="<?php echo base_url(); ?>assets/css/colors/<?php echo html_escape($general_settings->site_color); ?>.min.css" rel="stylesheet"/>
<?php endif; ?>

<link href="<?php echo base_url(); ?>assets/css/colors/gkwizard.css" rel="stylesheet"/>
	 
    <?php $this->load->view('partials/_font_style'); ?>
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
	<!-- Jquery -->
	<script src="<?php echo base_url(); ?>assets/js/jquery-1.12.4.min.js"></script>
	<?php echo $general_settings->head_code; ?>
<?php if ($selected_lang->text_direction == "rtl"): ?>
    <script>var rtl = true;</script>
<?php else: ?>
    <script>var rtl = false;</script>
<?php endif; ?>
	<script>var csfr_token_name = '<?php echo $this->security->get_csrf_token_name(); ?>';var csfr_cookie_name = '<?php echo $this->config->item('csrf_cookie_name'); ?>';var base_url = '<?php echo base_url(); ?>';var is_recaptcha_enabled = false;var lang_folder = '<?php echo $this->selected_lang->folder_name; ?>';<?php if ($recaptcha_status == true): ?>is_recaptcha_enabled = true;<?php endif; ?></script>
	
<?php echo $general_settings->google_analytics; ?>

</head>
<body>
<!-- header -->
<header id="header">
	<nav class="navbar navbar-inverse" role="banner">
		<div class="container nav-container">
			<div class="navbar-header logo-cnt">
				<a title="<?php echo $settings->application_name; ?>" class="navbar-brand" href="<?php echo lang_base_url(); ?>">
					<img src="<?php echo get_logo($general_settings); ?>" alt="<?php echo $settings->application_name; ?>">
				</a>
			</div>
			<?php
			$active_page = uri_string();
			if ($general_settings->site_lang != $selected_lang->id) {
				$active_page = $this->uri->segment(2);
			}

			$this->load->view("partials/_nav", ['active_page' => $active_page]); ?>
		</div>
		<div class="mobile-nav-container">
			<?php $this->load->view("partials/_nav_mobile", ['active_page' => $active_page]); ?>
		</div>
	</nav><!--/nav-->
	<!--search modal-->
	<div class="modal-search">
		<?php echo form_open(lang_base_url() . 'search', ['method' => 'get']); ?>
		<div class="container">
			<input type="text" name="q" class="form-control" maxlength="300" pattern=".*\S+.*"
				   placeholder="<?php echo html_escape(trans("search_exp")); ?>" required  >
			<i class="icon-close s-close"></i>
		</div>
		<?php echo form_close(); ?>
	</div><!-- /.modal-search -->
</header>
<!-- /.header-->
<div id="overlay_bg" class="overlay-bg"></div>





