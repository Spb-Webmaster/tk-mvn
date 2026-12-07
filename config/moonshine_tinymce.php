<?php

return [
    'token' => env('TINYMCE_TOKEN', ''),
    /*
     | Плагин `autoresize` намеренно убран: с ним редактор растягивается
     | под объём текста и форма превращается в бесконечную ленту.
     | Без него высота фиксированная (см. options.height), а длинный текст
     | листается прокруткой внутри редактора.
     */
    'plugins' => [
        'anchor', 'autolink', 'charmap', 'codesample', 'code', 'emoticons', 'image', 'link',
        'lists', 'advlist', 'media', 'searchreplace', 'table', 'wordcount', 'directionality',
        'fullscreen', 'help', 'nonbreaking', 'pagebreak', 'preview', 'visualblocks', 'visualchars'
    ],
    'menubar' => 'file edit insert view format table tools',
    'toolbar' => 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | '
        . 'link image media table tabledelete hr nonbreaking pagebreak | align lineheight | '
        . 'numlist bullist indent outdent | emoticons charmap | removeformat | codesample | ltr rtl | '
        . 'tableprops tablerowprops tablecellprops | tableinsertrowbefore tableinsertrowafter tabledeleterow | '
        . 'tableinsertcolbefore tableinsertcolafter tabledeletecol | '
        . 'fullscreen preview print visualblocks visualchars code | help',
    'options' => [
        // высота редактора вместе с меню и панелью кнопок, пикселей
        'height' => 500,
        'resize' => true,
    ],
    'callbacks' => [],
];
