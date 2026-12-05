
document.addEventListener("DOMContentLoaded", function ()
{
    const categorySelect = document.getElementById('category');
    const certificateGroup = document.getElementById('certificate-group');
    const certificateInput = document.getElementById('certificate');

    if (categorySelect && certificateGroup)
    {
        function toggleCertificate()
        {
            if (categorySelect.value === 'Student')
            {
                certificateGroup.style.display = 'flex';
                certificateInput.required = true;
            }
            else
            {
                certificateGroup.style.display = 'none';
                certificateInput.required = false;
                certificateInput.value = '';
            }
        }
        
        categorySelect.addEventListener('change', toggleCertificate);
        toggleCertificate();
    }
});