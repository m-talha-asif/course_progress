<?php
// Defines an array of external functions provided by this plugin.
$functions = [
    // The specific name of the AJAX function we are registering.
    'block_course_progress_get_progress' => [
        // The PHP class that contains the logic for this function.
        'classname'   => 'block_course_progress\external\get_progress',
        // The specific method inside that class to execute.
        'methodname'  => 'execute',
        // The file path where this class is located.
        'classpath'   => 'blocks/course_progress/classes/external/get_progress.php',
        // A human-readable description of what this endpoint does.
        'description' => 'Get course progress for a user via AJAX',
        // The type of operation (read-only in this case).
        'type'        => 'read',
        // Explicitly allows this function to be called by frontend AJAX scripts.
        'ajax'        => true,
    ]
];