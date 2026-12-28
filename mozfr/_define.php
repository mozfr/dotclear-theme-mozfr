<?php

/**
 * MozFR: theme of the mozfr.org blogs, matching www.mozfr.org.
 */
if (isset($this) && is_object($this) && method_exists($this, 'registerModule') && isset($this->id) && is_string($this->id)) {
    $this->registerModule(
        'MozFR',                        // Name
        'Thème des blogs de mozfr.org', // Description
        'MozFR',                        // Author
        '1.1',                          // Version
        [                               // Properties
            'type'   => 'theme',
            'tplset' => 'dotty',
        ]
    );
}
