$(document).ready(function ()
{
    const $conference = $('#conference');
    const $countdown = $('#countdown');
    const $venue = $('#venue');


    $.ajax(
    {
        url: '/conference-website/config/conference_date.php',
        method: 'GET',
        dataType: 'json',

        success: function (data)
        {
            if (!data.success || !data.start_date) {
                $countdown.html('<h3>Conference date coming soon!</h3>');
                $conference.html('<i class="fa-regular fa-calendar"></i>\nConference dates coming soon');
                $venue.html('<i class="fa-solid fa-location-dot"></i>\nConference venue coming soon');
                return;
            }

            const startDate = new Date(
                data.start_date.replace(' ', 'T')
            );

            const endDate = new Date(
                data.end_date.replace(' ', 'T')
            );

            const startTime = startDate.getTime();
            const endTime = endDate.getTime();

            if (isNaN(startTime) || isNaN(endTime))
            {
                $countdown.html('<h3>Invalid conference date.</h3>');
                $conference.html('<i class="fa-regular fa-calendar"></i>\nConference dates coming soon');
                $venue.html('<i class="fa-solid fa-location-dot"></i>\nConference venue coming soon');
                return;
            }

            function updateCountdown()
            {
                const now = Date.now();

                if (now >= endTime)
                {
                    $countdown.html('<h3>The conference has ended!</h3>');
                    clearInterval(timer);
                    return;
                }

                let difference = startTime - now;
                
                if (startTime <= now)
                {
                    $("#countdown-title").html('Conference Ends In');
                    difference = endTime - now;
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
            
            const timer = setInterval(updateCountdown, 1000);
            updateCountdown();

            $conference.html('<i class="fa-regular fa-calendar"></i>\nConference date: ' + startDate.toLocaleDateString());
            $venue.html('<i class="fa-solid fa-location-dot"></i>\n' + data.venue);
        },

        error: function (xhr, status, error)
        {
            console.error('Countdown error:', error);
            $countdown.html('<h3>Unable to load conference date.</h3>');
            $conference.html('<i class="fa-regular fa-calendar"></i>\nConference dates coming soon');
            $venue.html('<i class="fa-solid fa-location-dot"></i>\nConference venue coming soon');
        }
    });

});
