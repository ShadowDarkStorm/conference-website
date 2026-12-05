
document.addEventListener("DOMContentLoaded", function ()
{

    const countdown = document.getElementById("countdown");

    fetch("/conference-website/config/conference_date.php")
    .then(response =>
    {
        if (!response.ok)
        {
            throw new Error("Failed to retrieve conference date");
        }

        return response.json();
    })
    .then(data =>
    {
        if (!data.success || !data.start_date)
        {
            countdown.innerHTML =
                "<h3>Conference date coming soon!</h3>";
            return;
        }

        const start_date = new Date(
            data.start_date.replace(" ", "T")
        ).getTime();

        if (isNaN(start_date))
        {
            countdown.innerHTML =
                "<h3>Invalid conference date.</h3>";
            return;
        }

        function updateCountdown()
    {

            const now = new Date().getTime();
            const difference = start_date - now;

            if (difference <= 0)
            {
                countdown.innerHTML =
                    "<h3>The conference has started!</h3>";

                clearInterval(timer);
                return;
            }

            const days = Math.floor(
                difference / (1000 * 60 * 60 * 24)
            );

            const hours = Math.floor(
                (difference / (1000 * 60 * 60)) % 24
            );

            const minutes = Math.floor(
                (difference / (1000 * 60)) % 60
            );

            const seconds = Math.floor(
                (difference / 1000) % 60
            );

            document.getElementById("days").textContent = days;
            document.getElementById("hours").textContent = hours;
            document.getElementById("minutes").textContent = minutes;
            document.getElementById("seconds").textContent = seconds;
        }

        updateCountdown();

        const timer = setInterval(updateCountdown, 1000);

    })
    .catch(error =>
    {
        console.error("Countdown error:", error);

        countdown.innerHTML =
            "<h3>Unable to load conference date.</h3>";
    });
});
