<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';

?>

<div block-name="search-result" class="py-[100px]">
    <div class="container-base">
        <div class="container-xs">
            <div class="flex justify-start items-center gap-[10px] mb-[10px]"><img src="<?= get_template_directory_uri() ?>/public/images/icons/left-arrow.svg"
                    alt="left-arrow" class="  aspect-[20/20] ">
                <span class="text-black-80 text-center text-button font-secondary leading-100 font-semibold">Back</span>
            </div>
            <div class="flex justify-start items-center mb-5">
                <div class="text-black text-body-md font-primary font-normal leading-150 opacity-50">Home</div>
                <div class="mx-[10px] text-black text-body-md font-primary font-normal leading-150 opacity-50">/</div>
                <div class="text-logo-orange text-body-md font-primary font-normal leading-150">Search Result</div>
            </div>
            <div class="mb-2 text-black heading4 font-secondary font-semibold leading-150">Search Result about “Honnete”</div>
            <div class="text-black-60 text-body-md font-primary font-normal leading-150">28 Related Results</div>
            <div class="w-full bg-black-20 h-[1px] my-[60px]"></div>
            <div class="flex flex-col justify-start items-center gap-10">
                <div class="flex flex-col justify-start gap-2">
                    <div class="heading5 text-black font-semibold leading-120"> <span class="bg-logo-orange opacity-100">Honnete</span> offers OEM manufacturing solutions across two core product categories.</div>
                    <div class="text-black-60 text-body-md font-primary font-normal opacity-80 leading-160">http://honneteco.com</div>
                    <div class="text-black-80 text-body-md font-primary font-normal opacity-80 leading-150"> <span class="text-logo-orange">Honnete</span> offers OEM manufacturing solutions across two core product categories—watches and jewelry—combining precision production, quality materials, and reliable processes to support diverse brand needs.</div>
                </div>

                <div class="flex flex-col justify-start gap-2">
                    <div class="heading5 text-black font-semibold leading-120"> <span class="bg-logo-orange opacity-100">Honnete</span> offers OEM manufacturing solutions across two core product categories.</div>
                    <div class="text-black-60 text-body-md font-primary font-normal opacity-80 leading-160">http://honneteco.com</div>
                    <div class="text-black-80 text-body-md font-primary font-normal opacity-80 leading-150"> <span class="text-logo-orange">Honnete</span> offers OEM manufacturing solutions across two core product categories—watches and jewelry—combining precision production, quality materials, and reliable processes to support diverse brand needs.</div>
                </div>
            </div>

        </div>
    </div>
</div>