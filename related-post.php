<?php
/*
Plugin Name: Related Posts Plugin
Description: Displays related posts at the end of a single post page.
Version: 1.0
Author: Mubbashir Hassan
*/


add_filter('the_content', 'related_posts');

function related_posts($content) {
    if (is_single() && in_the_loop() && is_main_query()) {
        global $post;

        // Gettting categories of current post
        $categories = wp_get_post_categories($post->ID);

        if ($categories) {
            $args = array(
                'category__in'   => $categories,  
                'post__not_in'   => array($post->ID), 
                'posts_per_page' => 3,
            );

            $related_posts = get_posts($args);

            if ($related_posts) {
                $content .= '<h3>Related Posts:</h3><ul>';

                foreach ($related_posts as $rpost) {
                    $content .= '<li><a href="' . get_permalink($rpost->ID) . '">' . esc_html($rpost->post_title) . '</a></li>';
                }

                $content .= '</ul>';
            }
            else {
                $content .= '<h3>No Related Posts Found</h3>';
            }
        }
    }
    return $content;
}
