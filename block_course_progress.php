<?php
// Defines the class for the block, extending Moodle's base block class.
class block_course_progress extends block_base {
    
    // The init function is called automatically to set up basic block properties.
    public function init() {
        // Sets the block's title by fetching the 'pluginname' string from the language file.
        $this->title = get_string('pluginname', 'block_course_progress');
    }

    // This function generates the HTML content displayed inside the block.
    public function get_content() {
        // Bring in global Moodle variables for the User, Database, and Page setup.
        global $USER, $DB, $PAGE;

        // If the content has already been generated during this page load, return it to save processing.
        if ($this->content !== null) {
            return $this->content;
        }

        // Initialize a standard object to hold the block's content.
        $this->content = new stdClass;
        
        // Get the system context to check for site-wide permissions.
        $context = context_system::instance();
        // Check if the current user has admin rights (moodle/site:config capability).
        $is_admin = has_capability('moodle/site:config', $context);

        // Start building the HTML wrapper.
        $html = '<div id="course-progress-container">';
        
        // If the user is an admin, build a dropdown menu to select different users.
        if ($is_admin) {
            // Query the database for all users who are not deleted and not suspended.
            $users = $DB->get_records('user', ['deleted' => 0, 'suspended' => 0], 'lastname ASC', 'id, firstname, lastname, middlename, alternatename, firstnamephonetic, lastnamephonetic');
            
            // Add a label for the dropdown.
            $html .= '<label for="user-selector">' . get_string('selectuser', 'block_course_progress') . '</label>';
            // Create the select dropdown element.
            $html .= '<select id="user-selector" class="form-control mb-3">';
            
            // Loop through every user returned from the database.
            foreach ($users as $u) {
                // If the user in the loop matches the currently logged-in user, mark them as the default 'selected' option.
                $selected = ($u->id == $USER->id) ? 'selected' : '';
                // Add the option tag with the user's ID as the value and their full name as the display text.
                $html .= "<option value='{$u->id}' {$selected}>" . fullname($u) . "</option>";
            }
            // Close the select dropdown.
            $html .= '</select>';
        }

        // Create an empty placeholder div. The Javascript will inject the actual progress data here later.
        $html .= '<div id="progress-report-output"><i class="fa fa-spinner fa-spin"></i> Loading...</div>';
        // Close the main wrapper div.
        $html .= '</div>';

        // Instruct Moodle's Page object to load our custom AMD JavaScript file ('loader.js') 
        // and execute its 'init' function, passing the current user's ID as an argument.
        $PAGE->requires->js_call_amd('block_course_progress/loader', 'init', [$USER->id]);

        // Assign the generated HTML to the content object's text property.
        $this->content->text = $html;
        // Return the fully built content to Moodle so it can be rendered.
        return $this->content;
    }
}