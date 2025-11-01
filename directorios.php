<?php
$base_dir = $_SERVER["DOCUMENT_ROOT"] . "/mvc";
# ---------------------------------------------------
# Recursos
# ---------------------------------------------------
$recursos_dir = $base_dir . "/recursos";

#Bootstrap
$recursos_bs_css  = "vendor/bootstrap/css/bootstrap.min.css";
$recursos_bs_js   = "vendor/bootstrap/js/bootstrap.min.js";
$recursos_bs_jq   = "vendor/bootstrap/js/jquery-3.2.1.slim.min.js";
$recursos_pop_js  = "vendor/bootstrap/js/popper.min.js";

# Templates
$templates_dir = $base_dir . "/views/template";

$templates_navbar = $base_dir . "/views/template/navbar.php";
$templates_header = $base_dir . "/views/template/header.php";
$templates_footer = $base_dir . "/views/template/footer.php";

$templates_navbar_alu = $base_dir . "/views/template/navbar_alu.php";
$templates_header_alu = $base_dir . "/views/template/header_alu.php";
$templates_footer_alu = $base_dir . "/views/template/footer_alu.php";

$templates_navbar_pro = $base_dir . "/views/template/navbar_pro.php";
$templates_header_pro = $base_dir . "/views/template/header_pro.php";
$templates_footer_pro = $base_dir . "/views/template/footer_pro.php";

$templates_navbar_adm = $base_dir . "/views/template/navbar_adm.php";
$templates_header_adm = $base_dir . "/views/template/header_adm.php";
$templates_footer_adm = $base_dir . "/views/template/footer_adm.php";
