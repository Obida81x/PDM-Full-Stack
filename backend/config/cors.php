<?php

/**
 * CORS is off on purpose: the website, the dashboard and the API are served from the same domain,
 * so browsers never need cross-origin access (and other sites cannot call the API with a visitor's cookies).
 */
return [
    'paths' => [],
];
