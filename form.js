 <script>
// ...existing code...
// AJAX submit for job application (place inside a <script> on the page; assumes jQuery is loaded)
$('#jobApplicationForm').on('submit', function(e) {
    e.preventDefault();
    var $form = $(this);
    var fd = new FormData(this);

    // Helper to build & append JSON object if inputs exist (expects inputs named like ssc_institute, ssc_subject, ssc_passingYear, ssc_board)
    function buildEdu(key, outName) {
        var institute = $form.find('[name="'+key+'_institute"]').val();
        var subject = $form.find('[name="'+key+'_subject"]').val();
        var passingYear = $form.find('[name="'+key+'_passingYear"]').val();
        var board = $form.find('[name="'+key+'_board"]').val();
        if (institute || subject || passingYear || board) {
            fd.set(outName, JSON.stringify({
                institute: institute || '',
                subject: subject || '',
                passingYear: passingYear || '',
                board: board || ''
            }));
        }
    }

    // Build education objects if page has separate inputs (adjust input names on page accordingly)
    buildEdu('ssc', 'sscEquivalent');
    buildEdu('hsc', 'hscEquivalent');
    buildEdu('graduate', 'graduate');
    buildEdu('postgraduate', 'postgraduate');

    // Build workExperience array if the page has repeated blocks with class .work-experience
    var work = [];
    $form.find('.work-experience').each(function() {
        var $w = $(this);
        var item = {
            title: $w.find('[name="work_title"]').val() || '',
            organization: $w.find('[name="work_organization"]').val() || '',
            startDate: $w.find('[name="work_startDate"]').val() || '',
            continue: !!$w.find('[name="work_continue"]').prop('checked')
        };
        // include endDate if present
        if ($w.find('[name="work_endDate"]').length) item.endDate = $w.find('[name="work_endDate"]').val() || null;
        work.push(item);
    });
    if (work.length) fd.set('workExperience', JSON.stringify(work));

    // If your page already has inputs with names matching the curl (title, jobId, name, dob, phone, email, etc.)
    // FormData already contains them. Ensure file input has name="photo".

    $.ajax({
        url: 'http://127.0.0.1:3000/api/job-applications',
        method: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        success: function(res) {
            console.log('Success', res);
            // optionally show response on page
        },
        error: function(xhr) {
            console.error('Error', xhr.responseText || xhr.statusText);
        }
    });
});
// ...existing code...
</script>