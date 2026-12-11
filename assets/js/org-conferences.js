$(document).ready(function ()
{
    const table = $('#conferencesTable');
    const noResults = $('#noResults');

    if (!searchInput || !table)
    {
        return;
    }

    $('#searchInput').on('input', function ()
    {

        const searchValue = $(this).val().toLowerCase().trim();

        let visibleCount = 0;

        table.find('tr').each(function ()
        {

            const rowText = $(this).text().toLowerCase();

            const matches = rowText.includes(searchValue);

            $(this).toggle(matches);

            if (matches) {
                visibleCount++;
            }

        });

        if (noResults.length > 0) {
            noResults.prop('hidden', visibleCount !== 0);
        }

    });
});

