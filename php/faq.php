
<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/faq.css">

<main>

    <section class="faq-section">

        <div class="container">

            <div class="section-heading">

                <span>NEED HELP?</span>

                <h1>Frequently Asked Questions</h1>

                <p>
                    Find answers to common questions about our conference,
                    registration, and attendance.
                </p>

            </div>


            <div class="faq-container">
                <div class="faq-category">

                    <h3>Registration & Fees</h3>

                    <div class="faq-item">

                        <button class="faq-question">
                            <span>How much does registration cost?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                Registration fees depend on the
                                conference ticket type. Please visit
                                our registration page to view the
                                available ticket options and prices.
                            </p>
                        </div>

                    </div>


                    <div class="faq-item">

                        <button class="faq-question">
                            <span>How can I register for the conference?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                You can register online through our
                                website by visiting the registration
                                page and completing the registration form.
                            </p>
                        </div>

                    </div>


                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Will I receive a confirmation after registering?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                Yes. After successfully completing your
                                registration, you should receive a
                                confirmation with your registration details.
                            </p>
                        </div>

                    </div>

                </div>


                <div class="faq-category">

                    <h3>Cancellation & Refunds</h3>

                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Can I cancel my registration?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                If you need to cancel your registration,
                                please contact the conference organizing
                                team for assistance and information about
                                the cancellation policy.
                            </p>
                        </div>

                    </div>


                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Are registration fees refundable?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                Refund eligibility depends on the
                                conference refund policy. Please contact
                                our team for more information.
                            </p>
                        </div>

                    </div>

                </div>


                <div class="faq-category">

                    <h3>Event & Access</h3>

                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Where will the conference take place?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                The conference location and venue details
                                will be shared with registered participants
                                through the event information page.
                            </p>
                        </div>

                    </div>


                    <div class="faq-item">

                        <button class="faq-question">
                            <span>What should I bring to the conference?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                We recommend bringing your registration
                                confirmation and a valid identification
                                document for check-in.
                            </p>
                        </div>

                    </div>


                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Will I receive a certificate of attendance?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                Certificate availability depends on the
                                conference arrangements. Please check the
                                event information for details.
                            </p>
                        </div>

                    </div>

                </div>


                <div class="faq-category">

                    <h3>Catering & Facilities</h3>

                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Will food and drinks be provided?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                Catering arrangements depend on the
                                conference package. Please check the
                                event details for information about
                                available meals and refreshments.
                            </p>
                        </div>

                    </div>


                    <div class="faq-item">

                        <button class="faq-question">
                            <span>Will vegetarian food options be available?</span>
                            <span class="faq-icon">+</span>
                        </button>

                        <div class="faq-answer">
                            <p>
                                Please contact the organizing team
                                before the event to ask about dietary
                                requirements and available food options.
                            </p>
                        </div>

                    </div>

                </div>

            </div>


            <div class="faq-contact">

                <h2>Still Have Questions?</h2>

                <p>
                    Can't find the answer you're looking for?
                    Feel free to contact our organizing team.
                </p>

                <a href="contact.php" class="register-btn">
                    Contact Us
                </a>

            </div>

        </div>

    </section>

</main>


<script>

    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {

        question.addEventListener('click', () => {

            const currentItem = question.parentElement;

            const isOpen = currentItem.classList.contains('active');

            document.querySelectorAll('.faq-item').forEach(item => {

                item.classList.remove('active');

                item.querySelector('.faq-answer').style.maxHeight = null;

                item.querySelector('.faq-icon').textContent = '+';

            });

            if (!isOpen) {

                currentItem.classList.add('active');

                const answer = currentItem.querySelector('.faq-answer');

                answer.style.maxHeight = answer.scrollHeight + 'px';

                currentItem.querySelector('.faq-icon').textContent = '−';

            }

        });

    });

</script>

<?php include '../config/footer.php'; ?>
