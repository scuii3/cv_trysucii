<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
 
// 1. RUTE DEFAULT /
// Saat user mengakses URL dasar proyek Anda (misalnya: localhost:8081), 
// ini akan diarahkan ke Halaman Intro Anda.
$routes->get('/', 'Cv::index');

// 2. RUTE CV LENGKAP
// Saat user mengakses URL '/cv/lengkap' (dari tombol), 
// ini akan diarahkan ke Method lengkap() di Controller Cv.
$routes->get('cv/lengkap', 'Cv::lengkap');

// 3. RUTE CV INDEX (opsional, tapi disarankan)
// Ini adalah cara lain mengakses halaman Intro.
$routes->get('cv', 'Cv::index');