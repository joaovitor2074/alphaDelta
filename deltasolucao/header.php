<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- Top Bar -->
<div class="bg-gradient-to-r from-orange-600 to-blue-500 text-white py-2 px-6">
  <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
    
    <div class="flex items-center space-x-4 mb-2 md:mb-0">
      <div class="flex items-center space-x-2">
        <i class="fas fa-phone text-xs"></i>
        <span class="text-sm">(11) 99999-9999</span>
      </div>

      <div class="hidden md:flex items-center space-x-2">
        <i class="fas fa-envelope text-xs"></i>
        <span class="text-sm">contato@alphadelta.com</span>
      </div>
    </div>

    <a 
      href="https://wa.me/5511999999999"
      target="_blank"
      class="bg-white/20 hover:bg-white/30 px-4 py-1 rounded-full text-sm flex items-center space-x-2 transition-all"
    >
      <i class="fab fa-whatsapp"></i>
      <span>Fale Conosco</span>
    </a>
  </div>
</div>

<!-- Main Header -->
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg">
  <div class="container mx-auto px-6 py-4">
    <div class="flex items-center justify-between">

      <!-- Logo -->
      <div class="flex items-center space-x-4">
        <div class="flex items-center space-x-3">
          <img 
            src="<?php echo get_template_directory_uri(); ?>/assets/img/Alpha_delta_2.png"
            alt="Alpha Delta"
            class="h-12 w-auto"
            onerror="this.src='https://via.placeholder.com/150x60/FF6B00/ffffff?text=Alpha+Delta'"
          />

          <div class="hidden md:block">
            <div class="text-2xl font-bold">
              <span class="text-orange-600">Alpha</span>
              <span class="text-blue-600">Delta</span>
            </div>
            <div class="text-xs text-gray-600">Sistemas Inteligentes & IA</div>
          </div>
        </div>
      </div>

      <!-- Des
