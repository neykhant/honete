<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$video = !empty(get_field('video')) ? get_field('video') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';

// echo '<script>';
// echo 'console.log("mmm434m66", ' . json_encode($video) . ');';
// echo '</script>';

?>


<section slice-name="banner" class="mt-0 relative overflow-hidden h-screen ">
    <div class="container-base">
        <div class="container-md">
            <video class="absolute left-0 w-full h-full object-cover" autoplay muted loop playsinline>
                <!-- src="<?= get_template_directory_uri() ?>/public/videos/Homepage-Banner.mp4" -->
                <source src="<?= $video['url'] ?>"
                    type="video/mp4" />
                <!-- src="./images/banner/Homepage-Banner.mp4" -->
            </video>

            <div class="absolute z-10 flex flex-col gap-5 justify-center items-center w-10/12 h-full md:w-1/2
                        text-white px-4">
                <div>
                    <h1 class="heading1">
                        <?= $title ?>
                    </h1>
                    <div class="text-body-lg pt-5">
                        <?= $description ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute inset-0 bg-orange-fade backdrop-blur-sm"></div>
    </div>
    </div>
</section>