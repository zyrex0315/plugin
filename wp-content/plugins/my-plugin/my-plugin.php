<?php
/**
 * Plugin Name: My Plugin
 * description: This is a test plug in.
 * version: 1.0
 * Author: Suman
 * Author URI: https://suman.tachamo.com.np/
 */   
if(!defined('ABSPATH') ){
    header("Location: /template");
    die();
} 
//for plug in activation ........
function my_plugin_activation(){
    global $wpdb, $table_prefix;
    $wp_emp = $table_prefix.'emp';
  

    //plug in activate huda database create hunxa yesle........
    $q="CREATE TABLE IF NOT EXISTS `$wp_emp` (`Id` INT NOT NULL , `Name` VARCHAR(50) NOT NULL , `Email` VARCHAR
    (100) NOT NULL , `Phone` VARCHAR(10) NOT NULL, `Status` BOOLEAN NOT NULL ) ENGINE = InnoDB;";
    $wpdb->query($q);

   
    $data = array(
        'name' => 'Suman',
        'email' => 'tachamosumu@gmail.com',
        'phone' => '9869131853',
        'status' => 1
    );
    $wpdb->insert($wp_emp, $data);
}
register_activation_hook(__FILE__,'my_plugin_activation');


//plug in deactivation hook.......
function my_plugin_deactivation(){
 global $wpdb, $table_prefix;
 $wp_emp = $table_prefix.'emp';
   

    //plug in deactivate garyo vni database clear hunxa not delete..........

 $q = "TRUNCATE `$wp_emp`";
  $wpdb->query($q);
}
register_deactivation_hook(__FILE__,'my_plugin_deactivation');

// shortcode banauni formate......
function my_shortcode($atts){
   $atts = array_change_key_case((array)$atts, CASE_LOWER);

   $atts=shortcode_atts(array(
    'type'  =>  'slider',
   ), $atts);

  
   include $atts['type'].'.php';
    
}
add_shortcode('style', 'my_shortcode');


// to include js file in plug in



function my_custom_scripts(){
$path_js= plugins_url('js/main.js', __FILE__);
$path_style= plugins_url('css/style.css', __FILE__);
$dep = array('jquery');
$ver_js = filemtime(plugin_dir_path(__FILE__).'js/main.js');
$ver_style = filemtime(plugin_dir_path(__FILE__).'css/style.css');
$is_login=is_user_logged_in() ? 1 : 0;

wp_enqueue_style('my_custom_style', $path_style,'',$ver_style);

wp_enqueue_script('my_custom_js',$path_js, $dep, $ver_js, true);
wp_add_inline_script('my_custom_js', 'var is_login ='.$is_login .';', 'before');
}
add_action('wp_enqueue_scripts', 'my_custom_scripts');


function template(){
     global $wpdb, $table_prefix;
    $wp_emp = $table_prefix.'emp';
    $q ="SELECT *FROM `wp_emp`;";
    $results = $wpdb->get_results($q);
    

    ob_start()
    ?>
    <table>
        <thead>
            <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>
        </thead>
        <tbody>
            <?php
            foreach($results as $row):
            ?>
            <tr>
                <td><?php echo $row-> Id;?></td>
                <td><?php echo $row-> Name;?></td>
                <td><?php echo $row-> Email;?></td>
                <td><?php echo $row-> Phone;?></td>
            </tr>
             <?php
             endforeach;
            ?>
        </tbody>
    </table>
    <?php
    $html = ob_get_clean();
        return $html;
}

add_shortcode('template','template');




function my_posts() {
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 2, 
    );
    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) :
        echo '<ul>';
        while ($query->have_posts()) {
            $query->the_post();
            echo '<li> <a href="'.get_the_permalink().'">' . get_the_title().'</a> ->' . get_the_content(). '</li>';
        }
        echo '</ul>';
    endif;

    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('my_posts', 'my_posts');

function head_fun(){
 


}
add_action('wp_head','head_fun');




// for admin meneu page

function my_plugin_subpage_func(){
    echo 'submenu demo ';
}
function my_plugin_page_func(){
include'admin/admincontrol.php';
}
function my_plugin_menu(){

    add_menu_page('My Plugin Page','My Plugin Page','manage_options', 'my-plugin-page',
    'my_plugin_page_func','', 6);

    add_submenu_page('my-plugin-page','My Plugin Main Page','My Plugin Main Page','manage_options','my-plugin-page',
    'my_plugin_page_func');



    add_submenu_page('my-plugin-page','My Plugin Sub Page','My Plugin Sub Page','manage_options','my-plugin-subpage',
    'my_plugin_subpage_func');
}
add_action('admin_menu','my_plugin_menu');