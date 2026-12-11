$(document).ready(function ()
{
    $('.delete-form').on('submit', function (e)
    {
        const form = $(this);
        const button = form.find('.delete-btn');

        if (button.data('confirmed'))
        {
            return true;
        }

        e.preventDefault();

        button.data('confirmed', true);
        button.text('Are you sure?');

        setTimeout(function ()
        {
            button.data('confirmed', false);
            button.text('Delete');

        }, 3000);

    });

});