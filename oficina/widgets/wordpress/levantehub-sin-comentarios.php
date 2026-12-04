<?php
/**
 * Plugin Name: LevanteHUB · Sin comentarios
 * Description: Las webs no admiten comentarios: se cierran en todas las entradas y páginas, también en las nuevas.
 */
add_filter('comments_open','__return_false',20,2);
add_filter('pings_open','__return_false',20,2);
add_filter('comments_array','__return_empty_array',20,2);
add_filter('get_comments_number','__return_zero',20);
add_filter('wp_insert_post_data',function($d){$d['comment_status']='closed';$d['ping_status']='closed';return $d;},20);
add_action('init',function(){foreach(get_post_types() as $pt){if(post_type_supports($pt,'comments')){remove_post_type_support($pt,'comments');remove_post_type_support($pt,'trackbacks');}}},100);
add_action('admin_menu',function(){remove_menu_page('edit-comments.php');},999);
add_action('admin_bar_menu',function($b){$b->remove_node('comments');},999);
add_action('wp_head',function(){echo "<style>#comments,.comments-area,.comment-respond{display:none!important}</style>\n";},99);
