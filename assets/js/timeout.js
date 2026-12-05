$(document).ready(function ()
{

    const $countdown = $('#countdown');

    $.ajax(
    {
        url: '/conference-website/config/conference_date.php',
        method: 'GET',
        dataType: 'json',

        success: function (data)
        {
            if (!data.success || !data.start_date) {
                $countdown.html(
                    '<h3>Conference date coming soon!</h3>'
                );
                return;
            }

            const startDate = new Date(
                data.start_date.replace(' ', 'T')
            ).getTime();

            if (isNaN(startDate))
            {
                $countdown.html('<h3>Invalid conference date.</h3>');
                return;
            }

            function updateCountdown()
            {
                const now = Date.now();
                const difference = startDate - now;

                if (difference <= 0) {

                    $countdown.html(
                        '<h3>The conference has started!</h3>'
                    );

                    clearInterval(timer);
                    return;
                }

                const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                const hours = Math.floor((difference / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((difference / (1000 * 60)) % 60);
                const seconds = Math.floor((difference / 1000) % 60);

                $('#days').text(days);
                $('#hours').text(hours);
                $('#minutes').text(minutes);
                $('#seconds').text(seconds);
            }

            updateCountdown();
            const timer = setInterval(updateCountdown, 1000);
        },

        error: function (xhr, status, error)
        {
            console.error('Countdown error:', error);
            $countdown.html('<h3>Unable to load conference date.</h3>');
        }
    });

});
