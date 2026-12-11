$(document).ready(function ()
{

    const searchInput = $('#searchInput');
    const categoryFilter = $('#categoryFilter');
    const statusFilter = $('#statusFilter');

    const rows = $('#registrationsTable tr');
    const noResults = $('#noResults');

    function filterRegistrations() {

        const search = searchInput.val().toLowerCase();
        const category = categoryFilter.val().toLowerCase();
        const status = statusFilter.val().toLowerCase();

        let visibleCount = 0;

        rows.each(function () {

            const row = $(this);
            const text = row.text().toLowerCase();

            const matchesSearch = text.includes(search);

            const matchesCategory =
                !category || row.find('td').eq(3).text().trim().toLowerCase() === category;

            const matchesStatus =
                !status || row.find('td').eq(6).text().trim().toLowerCase() === status;

            const visible =
                matchesSearch && matchesCategory && matchesStatus;

            row.toggle(visible);

            if (visible && row.find('td').length > 1) {
                visibleCount++;
            }

        });

        noResults.prop('hidden', visibleCount !== 0);
    }

    searchInput.on('input', filterRegistrations);
    statusFilter.on('change', filterRegistrations);
    categoryFilter.on('change', filterRegistrations);

});
