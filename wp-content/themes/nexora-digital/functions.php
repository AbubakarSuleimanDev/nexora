<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function nexora_setup() {
 add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('custom-logo');
 add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
 register_nav_menus(array('primary'=>__('Primary Menu','nexora-digital')));
}
add_action('after_setup_theme','nexora_setup');
function nexora_assets() {
 wp_enqueue_style('nexora-style',get_stylesheet_uri(),array(),wp_get_theme()->get('Version'));
 wp_enqueue_script('nexora-nav',get_template_directory_uri().'/assets/js/navigation.js',array(),'1.0.1',true);
}
add_action('wp_enqueue_scripts','nexora_assets');
function nexora_page_url($slug) {
 $page = get_page_by_path(sanitize_title($slug));
 return $page ? get_permalink($page) : home_url('/');
}
function nexora_fallback_menu() {
 echo '<ul><li><a href="'.esc_url(home_url('/')).'">Home</a></li>';
 foreach(array('about','services','blog','contact') as $slug){$p=get_page_by_path($slug);if($p)echo '<li><a href="'.esc_url(get_permalink($p)).'">'.esc_html(get_the_title($p)).'</a></li>';}
 echo '</ul>';
}
/** Create missing starter pages and configure only unset theme settings. */
function nexora_first_run_setup() {
 if (get_option('nexora_setup_complete')) return;
 $pages = array(
  'home'=>array('title'=>'Home','content'=>''),
  'about'=>array('title'=>'About','content'=>'<h2>About Nexora Digital</h2><p>We help businesses make practical use of technology through thoughtful websites, useful software and clear digital guidance.</p><p>Our focus is on creating digital experiences that are simple to use, purposeful and built around real business needs.</p>'),
  'services'=>array('title'=>'Services','content'=>'<h2>What we do</h2><h3>Website Design</h3><p>Responsive websites that present your business clearly and help customers take the next step.</p><h3>Software Solutions</h3><p>Useful web applications that organise information and simplify everyday workflows.</p><h3>Digital Consulting</h3><p>Practical guidance to help your business choose and use digital tools effectively.</p>'),
  'blog'=>array('title'=>'Blog','content'=>''),
  'contact'=>array('title'=>'Contact','content'=>'<h2>Let’s talk about your project</h2><p>Have a question or an idea you would like to discuss? Add your preferred business email address, phone number and other contact details to this page.</p><p><strong>Note:</strong> This starter theme provides a contact information page, not a working contact form.</p>')
 );
 $ids=array();
 foreach($pages as $slug=>$d){
  $p=get_page_by_path($slug);
  if($p){$ids[$slug]=(int)$p->ID;continue;}
  $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$d['title'],'post_name'=>$slug,'post_content'=>$d['content']),true);
  if(!is_wp_error($id))$ids[$slug]=(int)$id;
 }
 if(!empty($ids['home']) && get_option('show_on_front')!=='page'){
  update_option('show_on_front','page'); update_option('page_on_front',$ids['home']);
 }
 if(!empty($ids['blog']) && !get_option('page_for_posts')) update_option('page_for_posts',$ids['blog']);
 $locations=get_nav_menu_locations();
 if(empty($locations['primary'])){
  $menu=wp_create_nav_menu('Nexora Main Menu');
  if(!is_wp_error($menu)){
   wp_update_nav_menu_item($menu,0,array('menu-item-title'=>'Home','menu-item-url'=>home_url('/'),'menu-item-status'=>'publish','menu-item-type'=>'custom'));
   foreach(array('about','services','blog','contact') as $slug){if(empty($ids[$slug]))continue;wp_update_nav_menu_item($menu,0,array('menu-item-title'=>$pages[$slug]['title'],'menu-item-object'=>'page','menu-item-object-id'=>$ids[$slug],'menu-item-type'=>'post_type','menu-item-status'=>'publish'));}
   $locations['primary']=(int)$menu; set_theme_mod('nav_menu_locations',$locations);
  }
 }
 update_option('nexora_setup_complete',1);
}
add_action('admin_init','nexora_first_run_setup');
