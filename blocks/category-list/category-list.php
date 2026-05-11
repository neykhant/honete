<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';

?>


<div block-name="category-list" class="py-5 lg:py-10 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-md">
            <div class="flex justify-between items-start gap-[60px]">
                <div class="w-[25%] grid grid-cols-1 gap-10">
                    <input type="text" class="w-full focus:outline-none border border-black-20 p-6 text-black-80 font-primary text-body-md font-normal leading-150"
                        placeholder="Search by keyword...">
                    <div class="grid grid-cols-1 gap-3">
                        <div class="text-primary-dark-grey text-eyebrow flex justify-between  items-center font-secondary uppercase font-semibold leading-100">Watch Materials
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                            </svg>
                        </div>
                        <div class=" justify-self-start inline-block text-body-md font-primary 
                         underline hover:underline-offset-2 text-logo-orange  transition-all duration-300 cursor-pointer font-normal leading-150">View All </div>
                        <div class="text-black justify-self-start inline-block text-body-md font-primary  hover:text-black-40 transition-all duration-300 cursor-pointer font-normal leading-150">Stainless Steel </div>
                        <div class="text-black justify-self-start text-body-md font-primary  hover:text-black-40  transition-all duration-300 cursor-pointer font-normal leading-150">Plastic</div>
                        <div class="text-black justify-self-start text-body-md font-primary  hover:text-black-40  transition-all duration-300 cursor-pointer font-normal leading-150">Other</div>
                    </div>
                    <div class="grid grid-cols-1 gap-3">
                        <div class="text-primary-dark-grey flex justify-between items-center text-eyebrow font-secondary uppercase font-semibold leading-100">Watch Materials
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                            </svg>
                        </div>
                        <div class="text-black text-body-md font-primary hover:text-black-40  transition-all duration-300 cursor-pointer font-normal leading-150">Stainless Steel </div>
                        <div class="text-black text-body-md font-primary hover:text-black-40  transition-all duration-300 cursor-pointer font-normal leading-150">Plastic</div>
                        <div class="text-black text-body-md font-primary hover:text-black-40  transition-all duration-300 cursor-pointer font-normal leading-150">Other</div>
                    </div>
                </div>
                <div class="w-[70%]">
                    <div class="grid grid-cols-3 justify-between gap-y-10 gap-x-5">
                        <div class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                            <img src="<?= get_template_directory_uri() ?>/public/images/clocks.png"
                                alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[373/372] ">
                            <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120">Watch 04</div>
                        </div>
                        <div class="flex flex-col overflow-hidden items-center group gap-5 cursor-pointer">
                            <img src="<?= get_template_directory_uri() ?>/public/images/clocks.png"
                                alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300 aspect-[373/372] ">
                            <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120">Watch 04</div>
                        </div>
                        <div class="flex flex-col overflow-hidden items-center group gap-5 cursor-pointer">
                            <img src="<?= get_template_directory_uri() ?>/public/images/clocks.png"
                                alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300 aspect-[373/372] ">
                            <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120">Watch 04</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>