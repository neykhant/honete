<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$iframe_src = !empty(get_field('iframe_src')) ? get_field('iframe_src') : '';
$numberList = !empty(get_field('contact_list')) ? get_field('contact_list') : [];
$description = !empty(get_field('form_description')) ? get_field('form_description') : 'Your text here...';
$title_form = !empty(get_field('form_title')) ? get_field('form_title') : "";
$success_title = !empty(get_field('success_title')) ? get_field('success_title') : "";
$success_description = !empty(get_field('success_description')) ? get_field('success_description') : 'Your text here...';
$form_id = !empty(get_field('form_id')) ? get_field('form_id') : '';
?>

<?php if ($form_id): ?>
    <?php echo do_shortcode('[gravityform id="' . $form_id . '" ajax="true"]'); ?>
<?php endif; ?>


<div block-name="contact-us-form" class="py-[40px] lg:py-[100px]">
    <div class="container-base">
        <div class="container-md">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-[60px]">
                <div class="order-2 lg:order-1 flex flex-col gap-10 items-start justify-center lg:pr-[60px] lg:border-r lg:border-r-black-20">
                    <div class="relative w-full  h-[474px] max-h-[474px] overflow-hidden">
                        <iframe
                            class="w-full h-full"
                            src='<?= $iframe_src ?>'
                            frameborder='0'
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="flex flex-col justify-center items-start gap-5">
                        <?php foreach ($numberList as $index => $item_list):
                            $img = $item_list['icon']['url'];
                            $alt = $item_list['icon']['alt'];
                            $title = $item_list['title'];
                            $des = $item_list['text'];
                        ?>
                            <div class="flex flex-row justify-center items-center gap-5">
                                <div class="bg-logo-orange flex justify-center items-center min-w-[74px] w-[74px] h-[74px] rounded-[8px]">
                                    <img src="<?= $img ?>"
                                        alt="<?= $alt ?>"
                                        class="inline-block aspect-[32/30] ">
                                </div>
                                <?php
                                $key = strtolower(trim($title));
                                switch ($key):
                                    case "email":
                                ?>
                                        <div class="flex flex-col justify-center gap-1 items-start ">
                                            <div class="text-black heading6 font-semibold leading-120 font-secondary"><?= $title ?></div>
                                            <a class="text-black-60 text-body-md font-normal leading-150 font-primary w-full max-w-[526px]" href="mailto:<?= $des ?>"><?= $des ?></a>
                                        </div>
                                    <?php
                                        break;
                                    case "phone":
                                    ?>
                                        <div class="flex flex-col justify-center gap-1 items-start ">
                                            <div class="text-black heading6 font-semibold leading-120 font-secondary"><?= $title ?></div>
                                            <a class="text-black-60 text-body-md font-normal leading-150 font-primary w-full max-w-[526px]" href="tel:<?= $des ?>"><?= $des ?></a>
                                        </div>
                                    <?php
                                        break;
                                    case "location":
                                    ?>
                                        <div class="flex flex-col justify-center gap-1 items-start ">
                                            <div class="text-black heading6 font-semibold leading-120 font-secondary"><?= $title ?></div>
                                            <div class="text-black-60 text-body-md  font-normal leading-150 font-primary w-full max-w-[526px]"><?= $des ?></div>
                                        </div>
                                <?php
                                        break;
                                endswitch;
                                ?>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
                <div class="order-1 lg:order-2 flex flex-col items-start gap-8 w-full max-w-[720px]">
                    <div class="flex flex-col items-start gap-4">
                        <div class="text-black heading1 font-secondary font-semibold leading-120"><?= $title_form ?></div>
                        <div class="text-black-80 text-body-md font-primary font-normal leading-150 mb-[32px]"><?= $description ?></div>
                        <?php
                        if (true) {
                            gravity_form(
                                1,        // Form ID
                                false,           // Display title
                                false,           // Display description
                                false,           // Display inactive
                                '',              // Field values (array/string)
                                true,            // AJAX enabled
                                1                // Tab index start
                            );
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div id="successPopup" class="hidden z-[91]  fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-white p-10 w-full  relative max-w-[600px] grid grid-cols-1 items-center justify-center place-items-center">
        <div onclick="closePopup()" class="flex justify-end cursor-pointer items-center w-full">
            <img src="<?= get_template_directory_uri() ?>/public/images/icons/cross.svg"
                              alt="success-cross-f" class="  aspect-[24/24]  inline-block">
        </div>
        <img src="<?= get_template_directory_uri() ?>/public/images/icons/success.svg"
                           alt="Icon-search" class="aspect-[80/80] object-cover mb-[10px]">

        <h2 class="text-black leading-120 font-semibold heading4 font-secondary mb-5 text-center"><?=  $success_title ?></h2>
        <div class="text-black-80 text-body-md font-primary font-normal leading-150 text-center"><?=  $success_description ?></div>

        <button onclick="closePopup()" class="mt-10 px-7 py-4 w-full bg-primary-dark-grey hover:text-black hover:bg-primary-orange transition-all duration-300 text-white
         text-button font-secondary font-semibold leading-100">
            Close
        </button>
    </div>
</div>


<script>
    function openPopup() {
        document.getElementById('successPopup').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePopup() {
        document.getElementById('successPopup').classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function() {


        let hasTriggered = false;

        const observer = new MutationObserver(function() {
            if (hasTriggered) return;

            const message = document.querySelector('#gform_confirmation_message_1');

            if (message) {
                hasTriggered = true; // 🔒 lock it
                console.log("sdf8888888");
                alert('Success!');
                openPopup();
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    });
</script>