<?php
/**
 * The Blank Header for our theme.
 * @package allmart
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
$favicon = cs_get_option('allmart-favicon', 'url');
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="ltr">
<head>


    <!-- Basic Page Info -->
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicon -->
    
    <?php
    wp_head(); ?>
</head>

<!-- Begin Main Layout -->
<body <?php
body_class(); ?>>