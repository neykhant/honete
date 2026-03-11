<?php

/** 
 * Header Template
 */

$header_image = !empty(get_field('header_logo', 'option')) ? get_field('header_logo', 'option') : null;
$header_mobile_image = !empty(get_field('header_mobile_logo', 'option')) ? get_field('header_mobile_logo', 'option') : null;
$header_contact_us = !empty(get_field('header_contact_us', 'option')) ? get_field('header_contact_us', 'option') : [];


?>


<header id="header" x-header :class="$store.header.isScrollDown ? 'scrolled-down' : 'scrolled-up'">
   <div class="bg-logo-orange h-[10px] w-full"></div>
   <div class="container-base">
      <div class="container-md border-b border-b-black-20">
         <div class="flex items-center justify-between py-4">
            <a href="<?php echo home_url(); ?>" class=" flex  justify-center items-center">
               <img src="<?= esc_url($header_image['url']) ?>"
                  alt="<?= esc_attr($header_image['alt'] ?? '') ?>" class="  aspect-[230/54] ">
            </a>
            <div>
               <div class="hidden xl:block">
                  <?php
                  if (has_nav_menu('primary')):
                     wp_nav_menu(array(
                        "container_class" => "primary-menu",
                        "theme_location" => "primary",
                        "menu_class" => "menu"
                     ));
                  endif;
                  ?>
               </div>
            </div>
            <div class="flex gap-[15px] 4xl:gap-[32px] items-center justify-between">
               <div class="flex justify-center items-center cursor-pointer search-icons">
                  <img src="<?= get_template_directory_uri() ?>/public/images/icons/search.svg"
                     alt="header-f" class="  aspect-[24/24] ">
               </div>
               <div class="flex xl:hidden justify-center items-center cursor-pointer humbager-icons-toggele">
                  <img src="<?= get_template_directory_uri() ?>/public/images/icons/humbager.svg"
                     alt="header-f" class="  aspect-[24/24] ">
               </div>

               <!-- //for mobile -->
               <div class="fixed   top-0  h-full opacity-0 right-0  translate-x-full transition-all duration-300 header-fixed-bar lg:max-h-full w-full sm:max-w-[540px] max-w-full z-20">
                  <div class="px-5 bg-white py-[10px] flex items-center justify-between shadow-[0_0_20px_4px_rgba(0_0_0_0.07)]">
                     <img src="<?= esc_url($header_mobile_image['url']) ?>"
                        alt="<?= esc_attr($header_mobile_image['alt'] ?? '') ?>"
                        class="  aspect-[756/180] max-h-[180px] cursor-pointer inline-block">
                     <div class="flex gap-3 justify-between items-center">
                        <img src="<?= get_template_directory_uri() ?>/public/images/icons/search.svg"
                           alt="header-f" class="  aspect-[24/24] cursor-pointer  inline-block">
                        <img src="<?= get_template_directory_uri() ?>/public/images/icons/cross.svg"
                           alt="header-f" class="  aspect-[24/24] cursor-pointer header-fixed-close inline-block">
                     </div>
                  </div>
                  <div class="bg-white h-full border-t border-t-[rgba(0_0_0_0.25)] shadow-[0_-1px_3.6px_0_rgba(0_0_0_0.25)] px-[20px] py-[22px]">
                     <?php
                     if (has_nav_menu('primary')):
                        wp_nav_menu(array(
                           "container_class" => "primary-menu-mobile",
                           "theme_location" => "primary",
                           "menu_class" => "menu-mobile"
                        ));
                     endif;
                     ?>

                     <?php if ($header_contact_us):
                        $link_url = $header_contact_us['url'];
                        $link_title = $header_contact_us['title'];
                        $link_target = $header_contact_us['target'] ? $header_contact_us['target'] : '_self'; ?>

                        <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="text-black group px-[28px] gap-3 mt-[28px] py-4 inline-flex w-full justify-center items-center bg-logo-orange hover:bg-logo-green transition-colors duration-300">
                           <span class="text-black group-hover:text-white "><?= $link_title ?></span>
                           <svg class="text-black group-hover:text-white group-hover:translate-x-2 transition-all duration-300" xmlns="http://www.w3.org/2000/svg" width="15" height="13" viewBox="0 0 15 13" fill="none">
                              <path d="M2.47955e-05 6.21397C2.47955e-05 6.37973 0.0658722 6.5387 0.183083 6.65591C0.300293 6.77312 0.459264 6.83897 0.625025 6.83897H12.8672L8.30471 11.3937C8.18735 11.5121 8.12151 11.6722 8.12151 11.839C8.12151 12.0057 8.18735 12.1658 8.30471 12.2843C8.42417 12.3998 8.58385 12.4644 8.75002 12.4644C8.9162 12.4644 9.07587 12.3998 9.19534 12.2843L14.8203 6.65928C14.9377 6.54078 15.0035 6.38074 15.0035 6.21397C15.0035 6.04719 14.9377 5.88715 14.8203 5.76865L9.19534 0.143653C9.0739 0.0439885 8.91974 -0.00694389 8.76283 0.000762405C8.60592 0.0084687 8.45749 0.0742627 8.34641 0.185347C8.23532 0.296431 8.16953 0.444863 8.16182 0.601771C8.15411 0.758678 8.20505 0.912843 8.30471 1.03428L12.8672 5.58897H0.625025C0.459264 5.58897 0.300293 5.65481 0.183083 5.77202C0.0658722 5.88923 2.47955e-05 6.0482 2.47955e-05 6.21397Z"
                                 fill="currentColor" />
                           </svg>
                        </a>
                     <?php endif; ?>

                  </div>
               </div>



               <?php if ($header_contact_us):
                  $link_url = $header_contact_us['url'];
                  $link_title = $header_contact_us['title'];
                  $link_target = $header_contact_us['target'] ? $header_contact_us['target'] : '_self'; ?>

                  <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="hidden xl:flex gap-3 group hover:bg-logo-green transition-all duration-300 bg-logo-orange text-black text-button leading-100 font-secondary font-semibold leading- py-4 px-[28px] justify-center items-center">
                     <span class="text-black group-hover:text-white "><?= $link_title ?></span>
                     <svg class="text-black group-hover:text-white group-hover:translate-x-2 transition-all duration-300" xmlns="http://www.w3.org/2000/svg" width="15" height="13" viewBox="0 0 15 13" fill="none">
                        <path d="M2.47955e-05 6.21397C2.47955e-05 6.37973 0.0658722 6.5387 0.183083 6.65591C0.300293 6.77312 0.459264 6.83897 0.625025 6.83897H12.8672L8.30471 11.3937C8.18735 11.5121 8.12151 11.6722 8.12151 11.839C8.12151 12.0057 8.18735 12.1658 8.30471 12.2843C8.42417 12.3998 8.58385 12.4644 8.75002 12.4644C8.9162 12.4644 9.07587 12.3998 9.19534 12.2843L14.8203 6.65928C14.9377 6.54078 15.0035 6.38074 15.0035 6.21397C15.0035 6.04719 14.9377 5.88715 14.8203 5.76865L9.19534 0.143653C9.0739 0.0439885 8.91974 -0.00694389 8.76283 0.000762405C8.60592 0.0084687 8.45749 0.0742627 8.34641 0.185347C8.23532 0.296431 8.16953 0.444863 8.16182 0.601771C8.15411 0.758678 8.20505 0.912843 8.30471 1.03428L12.8672 5.58897H0.625025C0.459264 5.58897 0.300293 5.65481 0.183083 5.77202C0.0658722 5.88923 2.47955e-05 6.0482 2.47955e-05 6.21397Z"
                           fill="currentColor" />
                     </svg>
                  </a>
               <?php endif; ?>

            </div>
         </div>
      </div>
   </div>
</header>