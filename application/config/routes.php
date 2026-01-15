<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

include_once "route_slugs.php";
//routes
$r_admin = $custom_slug_array["admin"];

$route['default_controller'] = 'home_controller';
$route['404_override'] = 'home_controller/error_404';
$route['translate_uri_dashes'] = FALSE;
$route['index'] = 'home_controller/index';
$route['error-404'] = 'home_controller/error_404';

$route['mcqs/ajax/get-questions'] = 'home_controller/mcq_questions_ajax';
$route['mcqs/(:any)'] = 'home_controller/mcq_main_page/$1';
$route['q/(:any)/(:num)'] = 'home_controller/mcq_question/$1/$2';
 
$route['contact-us'] = 'home_controller/contact';
$route['profile/(:any)'] = 'profile_controller/profile/$1';
$route['tags/(:any)'] = 'home_controller/tag/$1'; 
$route['search'] = 'home_controller/search';
 

//auth routes
$route['login'] = 'auth_controller/login';
$route['admin/login'] = 'auth_controller/admin_login'; 
$route['logout'] = 'auth_controller/logout'; 


$route['sitemap'] = 'home_controller/sitemap'; 


 
/*
 *
 * ADMIN ROUTES
 *
 */
//admin
$route[$r_admin] = 'admin_controller/index';
/*navigation routes*/
$route[$r_admin . '/navigation'] = 'admin_controller/navigation';
$route[$r_admin . "/update-menu-link/(:num)"] = 'admin_controller/update_menu_link/$1';

//page
$route[$r_admin . "/add-page"] = 'page_controller/add_page';
$route[$r_admin . "/update-page/(:num)"] = 'page_controller/update_page/$1';
$route[$r_admin . "/pages"] = 'page_controller/pages';

//category
$route[$r_admin . "/categories"] = 'category_controller/categories';
$route[$r_admin . "/categories"] = 'category_controller/categories';
$route[$r_admin . "/subcategories"] = 'category_controller/subcategories';
$route[$r_admin . "/update-category/(:num)"] = 'category_controller/update_category/$1';
$route[$r_admin . "/update-subcategory/(:num)"] = 'category_controller/update_subcategory/$1';


//mcq category
$route[$r_admin . "/mcqcategories"] = 'mcqcategory_controller/categories';
$route[$r_admin . "/mcqcategories"] = 'mcqcategory_controller/categories';
$route[$r_admin . "/mcqsubcategories"] = 'mcqcategory_controller/subcategories';
$route[$r_admin . "/update-mcq-category/(:num)"] = 'mcqcategory_controller/update_category/$1';
$route[$r_admin . "/update-mcq-subcategory/(:num)"] = 'mcqcategory_controller/update_subcategory/$1';

//post
$route[$r_admin . "/add-post"] = 'post_controller/add_post';
$route[$r_admin . "/add-video"] = 'post_controller/add_video';
$route[$r_admin . "/posts"] = 'post_controller/posts';
$route[$r_admin . "/slider-posts"] = 'post_controller/slider_posts';
$route[$r_admin . "/featured-posts"] = 'post_controller/featured_posts';
$route[$r_admin . "/our-picks"] = 'post_controller/our_picks';
$route[$r_admin . "/pending-posts"] = 'post_controller/pending_posts';
$route[$r_admin . "/drafts"] = 'post_controller/drafts';
$route[$r_admin . "/update-post/(:num)"] = 'post_controller/update_post/$1';

//footlinks
$route[$r_admin . "/add-footlinks"] = 'footlinks_controller/add_footlinks';
$route[$r_admin . "/footlinks"] = 'footlinks_controller/footlinks';
$route[$r_admin . "/update-footlinks/(:num)"] = 'footlinks_controller/update_footlinks/$1';

//implinks
$route[$r_admin . "/add-implinks"] = 'implinks_controller/add_implinks';
$route[$r_admin . "/implinks"] = 'implinks_controller/implinks';
$route[$r_admin . "/update-implinks/(:num)"] = 'implinks_controller/update_implinks/$1';

//tagging
 
$route[$r_admin . "/add-tagging"] = 'tagging_controller/add_tagging';
$route[$r_admin . "/tagging"] = 'tagging_controller/tagging';
$route[$r_admin . "/update-tagging/(:num)"] = 'tagging_controller/update_tagging/$1';

//faqs
$route[$r_admin . "/add-faqs"] = 'faqs_controller/add_faqs';
$route[$r_admin . "/faqs"] = 'faqs_controller/faqs';
$route[$r_admin . "/update-faqs/(:num)"] = 'faqs_controller/update_faqs/$1';

//mcqs
$route[$r_admin . "/add-mcqs"] = 'mcqs_controller/add_mcqs';
$route[$r_admin . "/mcqs"] = 'mcqs_controller/mcqs';
$route[$r_admin . "/update-mcqs/(:num)"] = 'mcqs_controller/update_mcqs/$1';

$route[$r_admin . '/comments'] = 'admin_controller/comments';
$route[$r_admin . '/pending-comments'] = 'admin_controller/pending_comments'; 
$route[$r_admin . '/contact-messages'] = 'admin_controller/contact_messages';
$route[$r_admin . "/users"] = 'admin_controller/users';

$route[$r_admin . "/font-options"] = 'admin_controller/font_options'; 

$route[$r_admin . "/seo-tools"] = 'admin_controller/seo_tools';
 
$route['(:any)/(:any)']['GET'] = 'home_controller/subcategory/$1/$2';
$route['(:any)']['GET'] = 'home_controller/any/$1';