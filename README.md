# Multi-Course Progress Tracker (block_course_progress)

**Multi-Course Progress Tracker** is a Moodle block plugin designed to give students and administrators a unified, at-a-glance dashboard of course completion statuses. Using Moodle's external web services and AJAX, the block loads asynchronously to maintain fast page load times while aggregating completion data from all active enrollments.

## ✨ Features

* **Consolidated Dashboard**: Displays individual progress bars and completion badges (Completed / Not Completed) for every course a user is currently enrolled in.
* **Overall Completion Metric**: Automatically calculates an aggregated overall progress percentage based on the ratio of fully completed courses to total enrolled courses.
* **Administrator Monitoring**: Site administrators (users with the `moodle/site:config` capability) see a searchable dropdown menu allowing them to select and view the course progress of any active user on the platform.
* **Secure API Integration**: Backend data is strictly verified; users cannot query data for other IDs unless they hold explicit site configuration privileges.
* **Native Core Tracking**: Leverages Moodle's built-in `completion_info` and `\core_completion\progress` engines to guarantee accuracy without relying on third-party tracking logs.

## 📋 Requirements

* **Moodle Version:** 4.1 or higher (Requires minimum version `2022112800`).
* **Course Completion:** Ensure that "Enable completion tracking" is turned on at the site level and within the respective courses.

## 🚀 Installation

1. Download the plugin and extract the files.
2. Rename the extracted folder to `course_progress` (if it isn't already).
3. Place the `course_progress` folder into the `blocks/` directory of your Moodle installation.
    * The path should be: `[moodle_root]/blocks/course_progress`
4. Log in to your Moodle site as an Administrator.
5. Go to **Site administration > Notifications** to complete the plugin installation.

## ⚙️ Usage

Once installed, the block can be added to the Moodle Dashboard or inside specific courses:

1. Turn editing on within your Moodle course or on your Dashboard.
2. Click **Add a block** and select **Multi-Course Progress Tracker**.
3. For standard users, the block will immediately render their individual and overall completion statistics via AJAX.
4. For site administrators, a "Select User" dropdown will appear at the top of the block, allowing them to switch contexts and review another student's metrics instantly.

## 📄 License
This plugin is developed for Moodle and inherits the GNU General Public License (GPL) standards utilized by the Moodle core platform.
