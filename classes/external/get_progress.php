<?php
// Defines the namespace for the plugin, ensuring this class doesn't conflict with other Moodle classes.
namespace block_course_progress\external;

// Security check: Prevents users from accessing this PHP file directly via a browser URL.
defined('MOODLE_INTERNAL') || die();

// Import necessary Moodle core classes for building external APIs (Web Services/AJAX).
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use core_external\external_single_structure;
use core_external\external_multiple_structure;

// Define the class, extending Moodle's base external_api so Moodle knows it can route AJAX calls here.
class get_progress extends external_api {
    
    // --------------------------------------------------------------------------------
    // 1. PARAMETERS: Defines what inputs this AJAX endpoint expects to receive.
    // --------------------------------------------------------------------------------
    public static function execute_parameters() {
        return new external_function_parameters([
            // We expect exactly one parameter: 'userid'. 
            // PARAM_INT ensures Moodle automatically strips out non-numeric characters (preventing SQL injection).
            // VALUE_REQUIRED means the AJAX call will fail immediately if this isn't provided.
            'userid' => new external_value(PARAM_INT, 'The ID of the user', VALUE_REQUIRED)
        ]);
    }

    // --------------------------------------------------------------------------------
    // 2. EXECUTE: The core logic that runs when the frontend calls this endpoint.
    // --------------------------------------------------------------------------------
    public static function execute($userid) {
        // Pull in Moodle's global variables:
        // $DB (Database interaction), $CFG (System configuration/paths), $USER (The currently logged-in user).
        global $DB, $CFG, $USER; 
        
        // Manually include Moodle's completion library because external APIs don't load it by default.
        require_once($CFG->libdir . '/completionlib.php');
        
        // Clean and validate the incoming 'userid' using the strict rules defined in execute_parameters().
        // Always use $params['userid'] from here on out, NEVER the raw $userid passed to the function.
        $params = self::validate_parameters(self::execute_parameters(), ['userid' => $userid]);

        // Security check: Is the logged-in user trying to look at someone else's data?
        if ($USER->id != $params['userid']) {
            // If they are, get the system-level context.
            $systemcontext = \context_system::instance();
            // Force the script to crash with a permission error if the user doesn't have site admin rights.
            require_capability('moodle/site:config', $systemcontext);
        }

        // Fetch an array of all courses the requested user is currently enrolled in.
        // The 'true' parameter means we only want active enrollments (not suspended ones).
        $courses = enrol_get_users_courses($params['userid'], true);
        
        // Initialize an empty array to store our final payload.
        $result = [];

        // Loop through each course object returned by the database.
        foreach ($courses as $course) {
            // Instantiate Moodle's completion tracking engine for this specific course.
            $completion = new \completion_info($course);
            
            // Set default fallback values in case completion tracking is turned off for this course.
            $percentage = 0; 
            $iscompleted = false; 
            
            // Check if "Enable completion tracking" is actually turned on in the course settings.
            if ($completion->is_enabled()) {
                // Calculate the 0-100 progress percentage based on completed activities vs total trackable activities.
                $percentage = \core_completion\progress::get_course_progress_percentage($course, $params['userid']);
                
                // If the course has tracking enabled but NO trackable activities, the above returns null. 
                // We convert null to 0, otherwise we round the percentage down to a whole integer (floor).
                $percentage = is_null($percentage) ? 0 : floor($percentage);
                
                // Ask Moodle if the user has met the specific "Course Completion" conditions (e.g., passing a specific quiz).
                // This returns a boolean (true/false).
                $iscompleted = $completion->is_course_complete($params['userid']);
            }
            
            // Get the specific context for this course. We need this for the format_string function below.
            $coursecontext = \context_course::instance($course->id);
            
            // Add the compiled data for this course to our result array.
            $result[] = [
                // format_string() cleans the course name of malicious HTML and applies multi-language filters if enabled.
                'fullname' => format_string($course->fullname, true, ['context' => $coursecontext]),
                'progress' => $percentage,
                'iscompleted' => $iscompleted 
            ];
        }
        
        // Return the final array. Moodle's external API engine will automatically convert this PHP array into a JSON response.
        return ['courses' => $result];
    }

    // --------------------------------------------------------------------------------
    // 3. RETURNS: Defines the exact structural blueprint of the JSON this endpoint returns.
    // --------------------------------------------------------------------------------
    public static function execute_returns() {
        // We are returning a single main object...
        return new external_single_structure([
            // ...that contains an array called 'courses'...
            'courses' => new external_multiple_structure(
                // ...and each item in that array is an object containing these specific fields:
                new external_single_structure([
                    'fullname' => new external_value(PARAM_TEXT, 'Course name'), // A safe text string
                    'progress' => new external_value(PARAM_INT, 'Progress percentage'), // A whole number
                    'iscompleted' => new external_value(PARAM_BOOL, 'Whether the course is completed') // A true/false flag
                ])
            )
        ]);
    }
}