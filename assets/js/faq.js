$(document).ready(function ()
{
    $('.faq-question').on('click', function ()
    {
        const currentItem = $(this).parent();
        const isOpen = currentItem.hasClass('active');

        $('.faq-item').removeClass('active');
        $('.faq-answer').css('max-height', '');
        $('.faq-icon').text('+');

        if (!isOpen)
        {
            currentItem.addClass('active');

            const answer = currentItem.find('.faq-answer');

            answer.css('max-height', answer[0].scrollHeight + 'px');

            currentItem.find('.faq-icon').text('−');
        }

    });

});