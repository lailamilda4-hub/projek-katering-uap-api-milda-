
<?php

// Ambil kredensial dari environment Apache agar tidak tersimpan di JavaScript.
define('OMNI_API_KEY', getenv('OMNI_API_KEY') ?: '');
define('OMNI_MODEL', getenv('OMNI_MODEL') ?: '');
define('OMNI_ENDPOINT', getenv('OMNI_ENDPOINT') ?: 'https://omni.ib-center.com/v1/chat/completions');
