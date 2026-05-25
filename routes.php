<?php

return [
    '~^hello/(.*)$~' => [Controller::class, 'sayHello'],
    '~^bye/(.*)$~'   => [Controller::class, 'sayBye'],
    '~^$~'           => [Controller::class, 'main'],   // главная страница (просто /)
];