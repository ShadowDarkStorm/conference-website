
<?php
    $gallery = [
        [
            'photo' => 'conference.jpg',
            'caption' => 'Opening Ceremony'
        ],
        [
            'photo' => 'conference2.jfif',
            'caption' => 'Inspiring Keynote Session'
        ],
        [
            'photo' => 'conference.jpg',
            'caption' => 'Audience Engagement'
        ],
        [
            'photo' => 'conference2.jfif',
            'caption' => 'Expert Panel Discussion'
        ],
        [
            'photo' => 'conference.jpg',
            'caption' => 'Networking Moments'
        ],
        [
            'photo' => 'conference2.jfif',
            'caption' => 'Knowledge Sharing'
        ],
        [
            'photo' => 'conference.jpg',
            'caption' => 'Conference Participants'
        ],
        [
            'photo' => 'conference2.jfif',
            'caption' => 'Memorable Closing Ceremony'
        ]
    ];
?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/gallery.css">

<main>

    <section class="gallery-section">

        <div class="container">

            <div class="section-heading">

                <span>OUR GALLERY</span>

                <h2>Conference Moments</h2>

                <p>
                    Explore memorable moments, inspiring speakers,
                    and unforgettable experiences from our conference.
                </p>

            </div>

            <div class="gallery-grid">

                <?php foreach ($gallery as $item):?>
                    <div class="gallery-card">

                        <div class="gallery-image">

                            <img
                                src="/conference-website/assets/imgs/<?php
                                    echo htmlspecialchars($item['photo']);
                                ?>"
                                alt="<?php
                                    echo htmlspecialchars($item['caption']);
                                ?>"
                                loading="lazy"
                            >

                        </div>

                        <div class="gallery-caption">

                            <h3>
                                <?php
                                    echo htmlspecialchars($item['caption']);
                                ?>
                            </h3>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

</main>

<?php include '../config/footer.php'; ?>
