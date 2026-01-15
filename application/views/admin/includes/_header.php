<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="robots" content="noindex, nofollow">
      <title><?php echo htmlspecialchars($title); ?> - <?php echo trans("admin"); ?>&nbsp;<?php echo htmlspecialchars($settings->site_title); ?></title>
      <!-- Tell the browser to be responsive to screen width -->
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="shortcut icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>assets/img/favicon-16x16.png"/>
	<link rel="shortcut icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>assets/img/favicon-32x32.png"/>
	<link rel="shortcut icon" type="image/png" sizes="96x96" href="<?php echo base_url(); ?>assets/img/favicon-96x96.png"/>
      <!-- Google Font -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
      <!-- Bootstrap 3.3.7 -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap/css/bootstrap.min.css">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/font-awesome/css/font-awesome.min.css">
      <!-- Theme style -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/AdminLTE.min.css">
      <!-- AdminLTE Skins -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/_all-skins.min.css">
      <!-- Datatables -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/datatables/dataTables.bootstrap.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/datatables/jquery.dataTables_themeroller.min.css">
      <!-- iCheck -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/icheck/square/purple.css">
      <!-- Page -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/pace/pace.min.css">
      <!-- Tags Input -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/tagsinput/jquery.tagsinput.min.css">
      <!-- File Manager css -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/file-manager/file-manager-1.2.css">
      <!-- Custom css -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css">
      <!-- Datetimepicker css -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/custom.css">
      
      <!-- jQuery 2.1.4 -->
      <script src="<?php echo base_url(); ?>assets/admin/js/jquery.min.js"></script>
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
      <![endif]-->
      <script>
         var csfr_token_name = '<?php echo $this->security->get_csrf_token_name(); ?>';
         var csfr_cookie_name = '<?php echo $this->config->item('csrf_cookie_name'); ?>';
         var base_url = '<?php echo base_url(); ?>';
      </script>
   </head>
   <body class="hold-transition skin-blue sidebar-mini">
      <div class="wrapper">
      <header class="main-header">
         <!-- Logo -->
         <a href="<?php echo admin_url(); ?>" class="logo">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini"></span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg"><b><?php echo html_escape($settings->application_name); ?></b> <?php echo trans("panel"); ?></span>
         </a>
         <!-- Header Navbar: style can be found in header.less -->
         <nav class="navbar navbar-static-top" role="navigation">
            <!-- Sidebar toggle button-->
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <i class="fa fa-bars" aria-hidden="true"></i>
            </a>
            <div class="navbar-custom-menu">
               <ul class="nav navbar-nav">
                  <li>
                     <a class="btn btn-sm btn-success pull-left btn-site-prev" target="_blank" href="<?php echo base_url(); ?>"><i class="fa fa-eye"></i> <?php echo trans("view_site"); ?></a>
                  </li>
                  <li class="dropdown user user-menu">
                     <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                     <img src="<?php echo get_user_avatar(user()); ?>" class="user-image" alt="">
                     <span class="hidden-xs"><?php echo user()->username; ?> <i class="fa fa-caret-down"></i> </span>
                     </a>
                     <ul class="dropdown-menu  pull-right" role="menu" aria-labelledby="user-options">
                        <li>
                           <a href="<?php echo base_url(); ?>profile/<?php echo user()->slug; ?>"><i class="fa fa-user"></i> <?php echo trans("profile"); ?></a>
                        </li>
                        <li class="divider"></li>
                        <li>
                           <a href="<?php echo base_url(); ?>logout"><i class="fa fa-sign-out"></i> <?php echo trans("logout"); ?></a>
                        </li>
                     </ul>
                  </li>
               </ul>
            </div>
         </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
         <!-- sidebar: style can be found in sidebar.less -->
         <section class="sidebar">
            <!-- Sidebar user panel -->
            <div class="user-panel">
               <div class="pull-left image">
                  <img src="<?php echo get_user_avatar(user()); ?>" class="img-circle" alt="User Image">
               </div>
               <div class="pull-left info">
                  <p><?php echo html_escape(user()->username); ?></p>
                  <a href="#"><i class="fa fa-circle text-success"></i> <?php echo trans("online"); ?></a>
               </div>
            </div>
            <!-- sidebar menu: : style can be found in sidebar.less -->
            <ul class="sidebar-menu" data-widget="tree">
               <!-- <li class="header"><?php echo trans("main_navigation"); ?></li> -->
               <li>
                  <a href="<?php echo admin_url(); ?>">
                  <i class="fa fa-home"></i>
                  <span><?php echo trans("home"); ?></span>
                  </a>
               </li>
               <?php if (is_admin()): ?>
               <li>
                  <a href="<?php echo admin_url(); ?>navigation">
                  <i class="fa fa-th"></i>
                  <span><?php echo trans("navigation"); ?></span>
                  </a>
               </li>
               <?php if (is_admin()): ?>
               <li class="treeview">
                  <a href="#">
                  <i class="fa fa-folder-open"></i> <span><?php echo trans("categories"); ?></span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                  </a>
                  <ul class="treeview-menu">
                     <li class="active">
                        <a href="<?php echo admin_url(); ?>categories">
                        <?php echo trans("categories"); ?>
                        </a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>subcategories">
                        <?php echo trans("subcategories"); ?>
                        </a>
                     </li>
                  </ul>
               </li>
               <?php endif; ?>
               <li class="treeview">
                  <a href="#">
                  <i class="fa fa-leaf"></i> <span><?php echo trans("pages"); ?></span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                  </a>
                  <ul class="treeview-menu">
                     <li>
                        <a href="<?php echo admin_url(); ?>add-page"><?php echo trans("add_page"); ?></a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>pages"><?php echo trans("pages"); ?></a>
                     </li>
                  </ul>
               </li>
               <?php endif; ?>
               <li class="treeview">
                  <a href="#">
                  <i class="fa fa-file"></i> <span><?php echo trans("add_post"); ?></span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                  </a>
                  <ul class="treeview-menu">
                     <li>
                        <a href="<?php echo admin_url(); ?>add-post"><?php echo trans("add_post"); ?></a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>pending-posts"><?php echo trans("pending_posts"); ?></a>
                     </li>
                  </ul>
               </li>
               <li>
                  <a href="<?php echo admin_url(); ?>drafts">
                  <i class="fa fa-file-text-o" aria-hidden="true"></i> <span><?php echo trans("drafts"); ?></span>
                  </a>
               </li>
               <li class="treeview">
                  <a href="#">
                  <i class="fa fa-comments"></i> <span><?php echo trans("comments"); ?></span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                  </a>
                  <ul class="treeview-menu">
                     <li>
                        <a href="<?php echo admin_url(); ?>pending-comments"><?php echo trans("pending_comments"); ?></a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>comments"><?php echo trans("approved_comments"); ?></a>
                     </li>
                  </ul>
               </li>
               <li class="treeview">
                  <a href="#">
                  <i class="fa fa-list"></i> <span><?php echo trans("faqs"); ?></span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                  </a>
                  <ul class="treeview-menu">
                     <li>
                        <a href="<?php echo admin_url(); ?>add-faqs"><?php echo trans("add_faqs"); ?></a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>faqs"><?php echo trans("faqs"); ?></a>
                     </li>
                  </ul>
               </li>
               <li class="treeview">
                  <a href="#">
                  <i class="fa fa-list"></i> <span><?php echo trans("mcqs"); ?></span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                  </a>
                  <ul class="treeview-menu">
                     <li class="">
                        <a href="<?php echo admin_url(); ?>mcqcategories">
                        <?php echo trans("categories"); ?>
                        </a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>mcqsubcategories">
                        <?php echo trans("subcategories"); ?>
                        </a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>add-mcqs"><?php echo trans("add_mcqs"); ?></a>
                     </li>
                     <li>
                        <a href="<?php echo admin_url(); ?>mcqs"><?php echo trans("mcqs"); ?></a>
                     </li>
                  </ul>
               </li>
               <li>
                  <a href="<?php echo admin_url(); ?>font-options"><i class="fa fa-font" aria-hidden="true"></i>
                  <span><?php echo trans("font_options"); ?></span>
                  </a>
               </li>

               <li>
                  <a href="<?php echo admin_url(); ?>footlinks">
                  <i class="fa fa-home"></i>
                  <span><?php echo trans("footlinks"); ?></span>
                  </a>
               </li>

               <li>
                  <a href="<?php echo admin_url(); ?>implinks">
                  <i class="fa fa-home"></i>
                  <span><?php echo trans("implinks"); ?></span>
                  </a>
               </li>

               <li>
                  <a href="<?php echo admin_url(); ?>tagging">
                  <i class="fa fa-tag"></i>
                  <span><?php echo trans("tagging"); ?></span>
                  </a>
               </li>
               
               <li>
						<a href="<?php echo admin_url(); ?>seo-tools"><i class="fa fa-wrench"></i>
							<span><?php echo trans("seo_tools"); ?></span>
						</a>
				</li>

            </ul>
         </section>
         <!-- /.sidebar -->
      </aside>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
      <!-- Main content -->
      <section class="content">