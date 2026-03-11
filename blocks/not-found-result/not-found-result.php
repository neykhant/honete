<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';

?>

<div block-name="not-found-result" class="py-[100px]">
    <div class="container-base">
        <div class="container-xs">
            <div class="flex justify-start items-center gap-[10px] mb-[10px]">
                <img src="<?= get_template_directory_uri() ?>/public/images/icons/left-arrow.svg"
                    alt="left-arrow" class="  aspect-[20/20] ">
                <span class="text-black-80 text-center text-button font-secondary leading-100 font-semibold">Back</span>
            </div>
            <div class="flex justify-start items-center mb-5">
                <div class="text-black text-body-md font-primary font-normal leading-150 opacity-50">Home</div>
                <div class="mx-[10px] text-black text-body-md font-primary font-normal leading-150 opacity-50">/</div>
                <div class="text-logo-orange text-body-md font-primary font-normal leading-150">Search Result</div>
            </div>
            <div class="mb-2 text-black heading4 font-secondary font-semibold leading-150">Search Result about “Honnete”</div>
            <div class="text-black-60 text-body-md font-primary font-normal leading-150">0 Related Result</div>
            <div class="w-full bg-black-20 h-[1px] my-[60px]"></div>
            <div>
                <div class="flex flex-col justify-center items-center gap-5">
                    <div class="text-black-80 heading1 font-secondary leading-120 font-semibold">No Search Result</div>
                    <div class="text-black-60 text-body-md font-secondary leading-150 font-normal">Try adjusting your search or filter to find what you're looking for.</div>
                    <button class="text-black max-w-[484px] hover:bg-logo-green transition-all duration-300 text-button w-full font-secondary group flex justify-center items-center leading-100 font-semibold mt-5 bg-logo-orange px-[28px] py-4">
                        <span class="group-hover:text-white inline-block mr-2 transition-all duration-300">Back to Home</span>
                        <svg class="text-black group-hover:text-white group-hover:translate-x-2 transition-all duration-300" xmlns="http://www.w3.org/2000/svg" width="15" height="13" viewBox="0 0 15 13" fill="none">
                            <path d="M2.47955e-05 6.21397C2.47955e-05 6.37973 0.0658722 6.5387 0.183083 6.65591C0.300293 6.77312 0.459264 6.83897 0.625025 6.83897H12.8672L8.30471 11.3937C8.18735 11.5121 8.12151 11.6722 8.12151 11.839C8.12151 12.0057 8.18735 12.1658 8.30471 12.2843C8.42417 12.3998 8.58385 12.4644 8.75002 12.4644C8.9162 12.4644 9.07587 12.3998 9.19534 12.2843L14.8203 6.65928C14.9377 6.54078 15.0035 6.38074 15.0035 6.21397C15.0035 6.04719 14.9377 5.88715 14.8203 5.76865L9.19534 0.143653C9.0739 0.0439885 8.91974 -0.00694389 8.76283 0.000762405C8.60592 0.0084687 8.45749 0.0742627 8.34641 0.185347C8.23532 0.296431 8.16953 0.444863 8.16182 0.601771C8.15411 0.758678 8.20505 0.912843 8.30471 1.03428L12.8672 5.58897H0.625025C0.459264 5.58897 0.300293 5.65481 0.183083 5.77202C0.0658722 5.88923 2.47955e-05 6.0482 2.47955e-05 6.21397Z"
                                fill="currentColor" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>