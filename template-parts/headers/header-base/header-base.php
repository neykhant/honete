<?php

/** 
 * Header Template
 */

$header_image = !empty(get_field('header_logo', 'option')) ? get_field('header_logo', 'option') : null;
$header_mobile_image = !empty(get_field('header_mobile_logo', 'option')) ? get_field('header_mobile_logo', 'option') : null;
$header_contact_us = !empty(get_field('header_contact_us', 'option')) ? get_field('header_contact_us', 'option') : [];
$chat_bot = !empty(get_field('chat_bot', 'option')) ? get_field('chat_bot', 'option') : [];

?>


<header id="header" x-header :class="$store.header.isScrollDown ? 'scrolled-down' : 'scrolled-up'">
   <div id="site-header" class="z-[9999]  top-0 fixed w-full bg-[#fff]">
      <div class="bg-logo-orange  h-[10px] w-full"></div>
      <div class="container-bases px-[4%] lg:px-[5%] 4xl:px-[8.51%] border-b border-b-black-20 ">
         <div class="container-mds ">
            <div class="flex items-center justify-between py-4">
               <a href="<?php echo home_url(); ?>" class=" flex  justify-center items-center">
                  <!-- for mobile -->
                  <img src="<?= esc_url($header_mobile_image['url']) ?>"
                     alt="<?= esc_attr($header_mobile_image['alt'] ?? '') ?>"
                     class="  aspect-[153/36] inline-block md:hidden max-h-[180px] cursor-pointer">
                  <!-- for deskto -->
                  <img src="<?= esc_url($header_image['url']) ?>"
                     alt="<?= esc_attr($header_image['alt'] ?? '') ?>" class=" md:inline-block hidden aspect-[230/54] ">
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
                  <div class="flex group justify-center items-center cursor-pointer search-icons">
                     <svg class="text-black block aspect-[24/24] search-icons-header min-w-6 max-w-6 max-h-6 duration-300 transition-all group-hover:text-logo-orange" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M16.6 18L10.3 11.7C9.8 12.1 9.225 12.4167 8.575 12.65C7.925 12.8833 7.23333 13 6.5 13C4.68333 13 3.14583 12.3708 1.8875 11.1125C0.629167 9.85417 0 8.31667 0 6.5C0 4.68333 0.629167 3.14583 1.8875 1.8875C3.14583 0.629167 4.68333 0 6.5 0C8.31667 0 9.85417 0.629167 11.1125 1.8875C12.3708 3.14583 13 4.68333 13 6.5C13 7.23333 12.8833 7.925 12.65 8.575C12.4167 9.225 12.1 9.8 11.7 10.3L18 16.6L16.6 18ZM6.5 11C7.75 11 8.8125 10.5625 9.6875 9.6875C10.5625 8.8125 11 7.75 11 6.5C11 5.25 10.5625 4.1875 9.6875 3.3125C8.8125 2.4375 7.75 2 6.5 2C5.25 2 4.1875 2.4375 3.3125 3.3125C2.4375 4.1875 2 5.25 2 6.5C2 7.75 2.4375 8.8125 3.3125 9.6875C4.1875 10.5625 5.25 11 6.5 11Z"
                           fill="CurrentColor" />
                     </svg>

                     <svg class="text-black cross-btn-header hidden aspect-[24/24] min-w-6 max-w-6 max-h-6 duration-300 transition-all group-hover:text-logo-orange" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M1.4 14L0 12.6L5.6 7L0 1.4L1.4 0L7 5.6L12.6 0L14 1.4L8.4 7L14 12.6L12.6 14L7 8.4L1.4 14Z"
                           fill="CurrentColor" />
                     </svg>
                  </div>
                  <div class="flex xl:hidden justify-center w-4 h-4 lg:w-6 lg:h-6 items-center cursor-pointer ">
                     <img src="<?= get_template_directory_uri() ?>/public/images/icons/humbager.svg"
                        alt="open-header-f" class="humbager-icons-toggele object-contain inline-block w-full aspect-[24/24] ">
                     <img src="<?= get_template_directory_uri() ?>/public/images/icons/cross.svg"
                        alt="close-header-f" class="w-full object-contain aspect-[26/26] cursor-pointer header-fixed-close hidden">
                  </div>

                  <!-- //for search dropdown -->
                  <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="fixed search-dropdown z-[99999] w-full left-0 border-t border-black-20 right-0
                          top-[78px] md:top-[92px] flex transition-all duration-300 translate-y-[-300px]
                           search-dropdown bg-white py-5 lg:py-10 px-[5%] lg:px-[8%] xl:px-[10.814%] 3xl:px-[12%]  justify-between items-center">
                     <input type="text" name="s" id="header-search-input" placeholder="Type here to search..."
                        class="dropdown-search pb-[10px] border-b border-b-black-60 w-full focus:outline-none text-black-40 text-body-lg font-primary font-normal  leading-150 bg-cold-white"
                        value="<?php echo esc_attr(get_search_query()); ?>">

                     <button type="submit" class="search-submit-btn bg-transparent border-none p-0 cursor-pointer">
                        <img src="<?= get_template_directory_uri() ?>/public/images/icons/search.svg"
                           alt="Icon-search" class="aspect-[24/24] cursor-pointer mb-[10px]">
                     </button>
                  </form>

                  <!-- //for mobile -->
                  <div class="fixed mt-[78px] md:mt-[90px]  top-0  h-full opacity-0 right-0 
                   -translate-y-[300%] transition-all duration-300 header-fixed-bar lg:max-h-full w-full 
                   sm:max-w-[540pxs] max-w-full z-20">
                     <!-- <div class="px-5 bg-white py-[10px] flex items-center justify-between shadow-[0_0_20px_4px_rgba(0_0_0_0.07)]">
                        <img src="<?= esc_url($header_mobile_image['url']) ?>"
                           alt="<?= esc_attr($header_mobile_image['alt'] ?? '') ?>"
                           class="  aspect-[153/36] max-h-[180px] cursor-pointer inline-block">
                        <div class="flex gap-3 group justify-between items-center">
                           
                           <img src="<?= get_template_directory_uri() ?>/public/images/icons/cross.svg"
                              alt="header-f" class="  aspect-[24/24] cursor-pointer header-fixed-close inline-block">
                        </div>
                     </div> -->
                     <div class="bg-white h-fulls border-t border-t-[rgba(0_0_0_0.25)] shadow-[0_-1px_3.6px_0_rgba(0_0_0_0.25)] px-[20px] py-[22px]">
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

                     <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="hidden xl:flex gap-3 group hover:bg-logo-green transition-all duration-300
                      bg-logo-orange text-black text-button leading-100 font-secondary font-semibold leading- py-4 px-[28px] justify-center items-center">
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
   </div>
</header>

<?php if ($chat_bot):
   $link_url = $chat_bot['url'];
   $link_title = $chat_bot['title'];
   $link_target = $chat_bot['target'] ? $chat_bot['target'] : '_self'; ?>

   <a href="<?= $link_url ?>" target="<?= $link_target ?>">
      <div block-name="chat-bot" class="fixed border border-white bg-primary-dark-grey
       cursor-pointer z-[991] hover:scale-110 hover:bg-logo-orange transition-all 
         duration-300 shadow-[0_0_9.1px_0_rgba(0,0,0,0.15)] w-[55px] md:w-[68px]
          h-[55px] md:h-[68px] rounded-[100px]
         md:right-[40px] right-5 bottom-5 md:bottom-[72px]">
         <div class="relative w-full h-full">
            <img src="<?= get_template_directory_uri() ?>/public/images/icons/msg-img.svg"
               alt="msg-f" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2  aspect-[27/27] ">
         </div>
      </div>
   </a>
<?php endif; ?>

