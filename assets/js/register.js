$(document).ready(function ()
{
    const $category = $('#category');
    const $certificateGroup = $('#certificate-group');
    const $certificate = $('#certificate');

    function toggleCertificate()
    {
        const isStudent = $category.val() === 'Student';

        $certificateGroup.toggle(isStudent);

        if(!certificate)
            return;

        $certificate.prop('required', isStudent);

        if (!isStudent)
        {
            $certificate.val('');
        }
    }

    $category.on('change', toggleCertificate);
    toggleCertificate();
});
