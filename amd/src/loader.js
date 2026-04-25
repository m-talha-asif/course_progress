define(['jquery', 'core/ajax', 'core/notification'], function($, Ajax, Notification) {
    return {
        init: function(currentUserId) {
            var self = this;

            // Initial load
            self.fetchProgress(currentUserId);

            // Listener for dropdown change
            $('#user-selector').on('change', function() {
                var selectedUser = $(this).val();
                self.fetchProgress(selectedUser);
            });
        },

        fetchProgress: function(userId) {
            var output = $('#progress-report-output');
            output.html('<i class="fa fa-spinner fa-spin"></i> Fetching progress...');

            Ajax.call([{
                methodname: 'block_course_progress_get_progress',
                args: {userid: userId}
            }])[0].done(function(data) {
                if (data.courses.length === 0) {
                    output.html('<div class="alert alert-info mt-2">No courses found for this user.</div>');
                    return;
                }

                // --- NEW: Calculate Overall Progress ---
                var totalCourses = data.courses.length;
                var completedCourses = 0;
                // Count how many courses have iscompleted == true
                $.each(data.courses, function(index, course) {
                    if (course.iscompleted) {
                        completedCourses++;
                    }
                });
                // Calculate percentage (e.g., 2 / 5 * 100 = 40%)
                var overallPercentage = Math.round((completedCourses / totalCourses) * 100);

                // --- NEW: Build Overall Progress Bar HTML ---
                var html = '<div class="card mb-3 bg-light">';
                html += '  <div class="card-body p-3">';
                html += '    <h6 class="card-title mb-2 text-center font-weight-bold">Overall Completion (' + completedCourses
                + '/' + totalCourses + ')</h6>';
                html += '    <div class="progress w-100" style="height: 20px;">';
                html += '      <div class="progress-bar bg-success" role="progressbar" style="width: ' + overallPercentage
                + '%;" aria-valuenow="' + overallPercentage + '" aria-valuemin="0" aria-valuemax="100"><strong>'
                + overallPercentage + '%</strong></div>';
                html += '    </div>';
                html += '  </div>';
                html += '</div>';

                // --- Build Individual Course List HTML ---
                html += '<ul class="list-group mt-2">';
                $.each(data.courses, function(index, course) {
                    html += '<li class="list-group-item flex-column align-items-start">';

                    // Determine badge text and color based on completion status
                    // Note: We include both bg-* and badge-* classes to ensure compatibility across Bootstrap 4 & 5
                    var badgeClass = course.iscompleted ? 'badge-success bg-success' : 'badge-secondary bg-secondary';
                    var badgeText = course.iscompleted ? 'Completed' : 'Not Completed';
                    var statusBadge = '<span class="badge '
                    + badgeClass + ' ml-2 ms-2" style="font-size: 0.75em;">' + badgeText + '</span>';

                    // Top row: Course Name + Badge on the left, Percentage Text on the right
                    html += '  <div class="d-flex w-100 justify-content-between align-items-center mb-2">';
                    html += '    <h6 class="mb-0 d-flex align-items-center">' + course.fullname + statusBadge + '</h6>';
                    html += '    <small class="text-muted font-weight-bold">' + course.progress + '%</small>';
                    html += '  </div>';
                    // Bottom row: Bootstrap Progress Bar
                    html += '  <div class="progress w-100" style="height: 10px;">';
                    html += '    <div class="progress-bar bg-primary" role="progressbar" style="width: ' + course.progress
                    + '%;" aria-valuenow="' + course.progress
                    + '" aria-valuemin="0" aria-valuemax="100"></div>';
                    html += '  </div>';

                    html += '</li>';
                });
                html += '</ul>';
                                output.html(html);
            }).fail(Notification.exception);
        }
    };
});