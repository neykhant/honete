<?php

/** 
 * Header Template
 */

 ?>

<header id="header">
   Header of the website
    <div x-data="{ open: false }">
        <button @click="open = true">Expand</button>
    
        <span x-show="open">
            Content...
        </span>
    </div>
</header>