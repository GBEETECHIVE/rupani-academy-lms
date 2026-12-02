<style>
    .home-page-shell {
        background: linear-gradient(180deg, #f5faff 0%, #ffffff 100%);
    }

    .main-slider {
        position: relative;
        overflow: hidden;
    }

    .main-slider .slider-wrapper {
        min-height: 660px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-slider .image {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transform: scale(1.05);
        filter: brightness(0.72);
    }

    .main-slider .slide-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(7, 35, 70, 0.92) 0%, rgba(15, 99, 178, 0.58) 100%);
    }

    .main-slider .slider-caption {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .main-slider .wrap-caption {
        max-width: 760px;
        background: rgba(255, 255, 255, 0.96);
        padding: 36px 42px;
        border-radius: 28px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.16);
        backdrop-filter: blur(8px);
    }

    .hero-badge {
        display: inline-block;
        margin-bottom: 10px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #eaf5ff;
        color: #1372c9;
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .main-slider .wrap-caption h1 {
        font-size: 2.3rem;
        font-weight: 800;
        color: #0d355b;
        margin-bottom: 10px;
    }

    .main-slider .text.center {
        font-size: 1.05rem;
        color: #5d6b77;
        line-height: 1.75;
    }

    .learning-highlights {
        padding: 28px 0 10px;
        margin-top: -35px;
        position: relative;
        z-index: 3;
    }

    .highlight-card {
        background: #fff;
        border-radius: 22px;
        padding: 24px 22px;
        box-shadow: 0 16px 36px rgba(16, 57, 107, 0.1);
        border: 1px solid #edf4fb;
        min-height: 180px;
    }

    .highlight-card .icon {
        width: 50px;
        height: 50px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: linear-gradient(135deg, #1f77d0, #4cc9f0);
        color: #fff;
        font-size: 1.15rem;
        margin-bottom: 14px;
    }

    .highlight-card h4 {
        color: #113c60;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .highlight-card p {
        color: #64707e;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .section-block {
        padding: 70px 0;
    }

    .section-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .section-header h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #123a5d;
        margin-bottom: 10px;
    }

    .section-header p {
        color: #697886;
        max-width: 740px;
        margin: 0 auto;
        line-height: 1.7;
    }

    .notification-boxes .box {
        background: #ffffff;
        border-radius: 24px;
        padding: 28px 22px;
        border: 1px solid #eef3f8;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
        min-height: 280px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        margin-bottom: 24px;
    }

    .notification-boxes .box:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.12);
    }

    .notification-boxes .icon {
        width: 64px;
        height: 64px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: linear-gradient(135deg, #1f77d0, #4cc9f0);
        color: #fff;
        font-size: 1.4rem;
        margin-bottom: 18px;
    }

    .notification-boxes h4 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #153a5d;
        margin-bottom: 10px;
    }

    .notification-boxes p {
        color: #647383;
        line-height: 1.7;
        margin-bottom: 16px;
    }

    .notification-boxes .btn-transparent {
        border-radius: 999px;
        padding: 8px 18px;
        background: #ecf6ff;
        color: #1372c9;
        border: none;
    }

    .welcome-card {
        background: linear-gradient(135deg, #ffffff 0%, #f3f8ff 100%);
        border-radius: 28px;
        padding: 36px;
        box-shadow: 0 16px 40px rgba(13, 58, 110, 0.08);
        border: 1px solid #e8f1fb;
    }

    .welcome-card .wel-img img {
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
        width: 100%;
        object-fit: cover;
        min-height: 320px;
    }

    .featured-doctors {
        padding: 80px 0;
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .featured-doctors::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(5, 34, 67, 0.78);
    }

    .featured-doctors > .container {
        position: relative;
        z-index: 1;
    }

    .featured-doctors .bio-box {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.16);
        margin-bottom: 24px;
    }

    .featured-doctors .profile-img {
        position: relative;
    }

    .featured-doctors .profile-img img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }

    .featured-doctors .overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(8, 41, 77, 0.65) 100%);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 20px;
    }

    .featured-doctors .sm-links a {
        display: inline-grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        color: #176bb5;
        margin: 0 4px;
    }

    .featured-doctors .txt-holder {
        padding: 18px 20px 22px;
        text-align: center;
    }

    .testimonial-wrapper {
        padding: 80px 0 70px;
        background: #f7fbff;
    }

    .single-testimonial-style {
        padding: 6px;
    }

    .single-testimonial-style .inner-content {
        background: #fff;
        border-radius: 24px;
        padding: 28px;
        box-shadow: 0 14px 35px rgba(10, 48, 94, 0.08);
        min-height: 320px;
    }

    .review-box ul {
        display: flex;
        gap: 4px;
        padding: 0;
        margin: 0 0 12px;
        list-style: none;
        color: #f4b400;
    }

    .text-box p {
        color: #5f6b76;
        line-height: 1.8;
        font-size: 0.97rem;
    }

    .client-info {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 20px;
    }

    .client-info .image img {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e4effa;
    }

    .counters-wrapper {
        padding: 80px 0;
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .counters-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(3, 30, 58, 0.72);
    }

    .counters-wrapper > .container {
        position: relative;
        z-index: 1;
    }

    .counters-item {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 22px;
        padding: 24px 18px;
        margin-bottom: 20px;
        backdrop-filter: blur(6px);
    }

    .counters-item i {
        font-size: 1.8rem;
        margin-bottom: 10px;
        color: #fff;
        display: inline-block;
    }

    .counters-item .counter {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        display: inline-block;
    }

    .counters-item h3 {
        font-size: 1.05rem;
        margin-top: 6px;
    }

    .book-appointment-box {
        border-radius: 24px;
        padding: 30px 32px;
        color: #fff;
        box-shadow: 0 16px 38px rgba(0, 0, 0, 0.13);
    }

    .book-appointment-box h4,
    .book-appointment-box h3 {
        margin: 0 0 8px;
    }

    .book-appointment-box .btn-main {
        border-radius: 999px;
        padding: 12px 22px;
        background: #fff;
        color: #123a5d;
        font-weight: 700;
        margin-top: 8px;
    }

    .footer-panel {
        background: linear-gradient(135deg, #0f3a5d 0%, #1f77d0 100%);
        color: #fff;
        padding: 34px 0;
        border-radius: 0;
        margin-top: 24px;
        width: 100%;
    }

    .footer-panel .footer-links a {
        color: rgba(255, 255, 255, 0.9);
        margin-right: 16px;
        text-decoration: none;
    }
</style>

<div class="home-page-shell">
    <!-- Main Slider Section Starts -->
    <section class="main-slider">
        <div class="container-fluid">
            <ul class="main-slider-carousel owl-carousel owl-theme slide-nav">
                <?php
                foreach ($sliders as $key => $value) {
                    $elements = json_decode($value['elements'], true);
                    ?>
                <li class="slider-wrapper">
                    <div class="image" style="background-image: url(<?php echo base_url('uploads/frontend/slider/' . $elements['image']) ?>)"></div>
                    <div class="slider-caption <?php echo $elements['position'];  ?>">
                        <div class="container">
                            <div class="wrap-caption">
                                <h1><?php echo $value['title']; ?></h1>
                                <div class="text center"><?php echo $value['description']; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="slide-overlay"></div>
                </li>
                <?php } ?>
            </ul>
        </div>
    </section>

    <section class="learning-highlights">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="highlight-card">
                        <div class="icon"><i class="fas fa-graduation-cap"></i></div>
                        <h4>Live Learning</h4>
                        <p>Join interactive classes, access course materials, and stay connected with mentors anytime.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="highlight-card">
                        <div class="icon"><i class="fas fa-chart-line"></i></div>
                        <h4>Track Progress</h4>
                        <p>Monitor grades, assignments, and learning milestones with a clear student dashboard.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="highlight-card">
                        <div class="icon"><i class="fas fa-shield-alt"></i></div>
                        <h4>Secure LMS Portal</h4>
                        <p>Enjoy a modern, reliable platform designed for smooth academic management and student success.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container px-md-0 main-container">
        <section class="section-block">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="welcome-card" style="height: 100%;">
                        <div class="section-header text-left" style="text-align: left; margin-bottom: 18px;">
                            <h2 style="font-size: 1.7rem;">Our Mission</h2>
                        </div>
                        <p style="color: #5f6b76; line-height: 1.8; margin-bottom: 0;">
                            To provide a dynamic and inclusive learning environment where students gain knowledge, skills, and values through innovative teaching, modern technology, and continuous academic support.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="welcome-card" style="height: 100%;">
                        <div class="section-header text-left" style="text-align: left; margin-bottom: 18px;">
                            <h2 style="font-size: 1.7rem;">Our Vision</h2>
                        </div>
                        <p style="color: #5f6b76; line-height: 1.8; margin-bottom: 0;">
                            To become a leading learning platform that empowers learners to achieve excellence, embrace innovation, and contribute positively to society through quality education.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <?php if (!empty($features)) { ?>
        <!-- Features Section Starts -->
        <section class="section-block">
            <div class="section-header">
                <h2>Built for Modern Learning</h2>
                <p>Discover a smart LMS experience with engaging lessons, reliable resources, and tools that support every learner.</p>
            </div>
            <div class="notification-boxes row">
                <?php
                foreach ($features as $key => $value) {
                    $elements = json_decode($value['elements'], true);
                    ?>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="box hover-border-outer hover-border">
                        <div class="icon"><i class="<?php echo $elements['icon']; ?>"></i></div>
                        <h4><?php echo $value['title']; ?></h4>
                        <p><?php echo $value['description']; ?></p>
                        <a href="<?php echo $elements['button_url']; ?>" class="btn btn-transparent">
                            <?php echo $elements['button_text']; ?>
                        </a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </section>
        <?php } ?>

        <?php
            if (!empty($wellcome)) {
            $elements = json_decode($wellcome[ 'elements' ], true);
            ?>
        <!-- Welcome Section Starts -->
        <section class="section-block">
            <div class="welcome-card">
                <div class="row align-items-center">
                    <div class="col-md-6 col-sm-12">
                        <h2 class="main-heading1 lite" style="color: <?php echo $wellcome['color1'] == "" ? '#000' : $wellcome['color1']; ?>"><?php echo $wellcome['title']; ?></h2>
                        <div class="sec-title style-two mb-tt">
                            <h2 class="main-heading2"><?php echo $wellcome['subtitle']; ?></h2>
                            <span class="decor"><span class="inner"></span></span>
                        </div>
                        <div style="color: #5f6b76; line-height: 1.8;">
                            <?php echo nl2br($wellcome['description']); ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 mt-4 mt-md-0">
                        <div class="wel-img">
                            <img src="<?php echo base_url('uploads/frontend/home_page/' . $elements['image']); ?>" alt="image" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php } ?>
    </div>

    <!-- Teachers Section Starts -->
    <?php
        if (!empty($teachers)) {
        $elements = json_decode($teachers[ 'elements' ], true);
        ?>
    <section class="featured-doctors" style="background-image: url(<?php echo base_url('uploads/frontend/home_page/' . $elements['image']); ?>);">
        <div class="container px-md-0">
            <div class="section-header">
                <h2 style="color: <?php echo $teachers['color1'] == "" ? '#fff' : $teachers['color1'] ?>"><?php echo $teachers['title'] ?></h2>
                <p style="color: <?php echo $teachers['color2'] == "" ? '#fff' : $teachers['color2'] ?>"><?php echo nl2br($teachers['description']); ?></p>
            </div>
            <div class="row">
                <?php
                $doctor_list = $this->home_model->get_teacher_list($elements['teacher_start'], $branchID);
                foreach ($doctor_list as $row) {
                    ?>
                <div class="col-lg-3 col-sm-6">
                    <div class="bio-box">
                        <div class="profile-img">
                            <div class="dlab-border-left"></div>
                            <div class="dlab-border-right"></div>
                            <div class="dlab-media">
                                <img src="<?php echo get_image_url('staff', $row['photo']); ?>" alt="Doctor" class="img-fluid img-center-sm img-center-xs">
                            </div>
                            <div class="overlay">
                                <div class="overlay-txt">
                                    <ul class="list-unstyled list-inline sm-links">
                                        <li class="list-inline-item">
                                            <a href="<?php echo $row['facebook_url']; ?>"><i class="fab fa-facebook-f"></i></a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="<?php echo $row['linkedin_url']; ?>"><i class="fab fa-linkedin-in"></i></a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="<?php echo $row['twitter_url']; ?>"><i class="fab fa-twitter"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="txt-holder txt-overflow">
                            <h5><?php echo $row['name']; ?></h5>
                            <p class="designation"><?php echo $row['department_name']; ?></p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php }
        if (!empty($testimonial)) {
        ?>
    <!-- Testimonial Section Starts -->
    <section class="testimonial-wrapper">
        <div class="container px-md-0">
            <div class="section-header">
                <h2><?php echo $testimonial['title'] ?></h2>
                <p><?php echo nl2br($testimonial['description']); ?></p>
            </div>
            <div class="testimonial-carousel owl-carousel owl-theme">
            <?php
            $this->db->where('branch_id', $branchID);
            $testimonials = $this->db->get('front_cms_testimonial')->result_array();
            foreach ($testimonials as $value) {
                ?>
                <div class="single-testimonial-style">
                    <div class="inner-content">
                        <div class="review-box">
                            <ul>
                            <?php
                            for ($i=1; $i < 6; $i++) {
                                if ($i <= $value['rank']) {
                                    echo '<li><i class="fas fa-star"></i></li>';
                                }else{
                                    echo '<li><i class="far fa-star"></i></li>';
                                }
                            }
                            ?>
                            </ul>
                        </div>
                        <div class="text-box">
                            <p><?php echo nl2br($value['description']); ?></p>
                        </div>
                        <div class="client-info">
                            <div class="image">
                                <img src="<?php echo $this->testimonial_model->get_image_url($value['image']); ?>" alt="Awesome Image">
                            </div>
                            <div class="title">
                                <h3><?php echo $value['name']; ?></h3>
                                <span><?php echo $value['surname']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            </div>
        </div>
    </section>
    <?php }
        if (!empty($statistics)) {
        $statisticsElem = json_decode($statistics['elements'], true);
        ?>
    <!-- Statistics Section Starts -->
    <section class="counters-wrapper" style="background-image: url(<?php echo base_url('uploads/frontend/home_page/' . $statisticsElem['image']); ?>);">
        <div class="container px-md-0">
            <div class="section-header">
                <h2 style="color: <?php echo $statistics['color1'] == "" ? '#fff' : $statistics['color1']; ?>"><?php echo $statistics['title'] ?></h2>
                <p style="color: <?php echo $statistics['color2'] == "" ? '#fff' : $statistics['color2']; ?>"><?php echo nl2br($statistics['description']); ?></p>
            </div>
            <div class="row">
                <?php for ($i=1; $i < 5; $i++) { ?>
                <div class="col-lg-3 col-sm-6 col-xs-6 text-center">
                    <div class="counters-item">
                        <i class="<?php echo $statisticsElem['widget_icon_' . $i] ?>"></i>
                        <div style="color: <?php echo $statistics['color1'] == "" ? '#fff' : $statistics['color1']; ?>">
                            <span class="counter" data-count="<?php echo $this->home_model->getStatisticsCounter($statisticsElem['type_' . $i], $branchID); ?>">0</span>
                        </div>
                        <h3 style="color: <?php echo $statistics['color1'] == "" ? '#fff' : $statistics['color1']; ?>"><?php echo $statisticsElem['widget_title_' . $i]; ?></h3>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php }
        if (!empty($services) || !empty($cta_box)) {
            ?>
    <!-- Services Section Starts -->
    <div style="background-image: url(<?php echo base_url('assets/frontend/images/14.png') ?>); padding: 60px 0; background-color: <?php echo !empty($services) && $services['color2'] == "" ? '#fff' : (!empty($services) ? $services['color2'] : '#fff'); ?>;">
        <div class="container px-md-0">
        <?php if (!empty($services)) { ?>
        <?php }
            if (!empty($cta_box)) {
            $elements = json_decode($cta_box[ 'elements' ], true);
            ?>
            <div class="book-appointment-box" style="background-color: <?php echo $cta_box['color1'] == "" ? '#464646' : $cta_box['color1']; ?>;">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-12 text-center text-lg-left">
                        <h4 style="color: <?php echo $cta_box['color2'] == "" ? '#fff' : $cta_box['color2']; ?>;"><?php echo $cta_box['title']; ?></h4>
                        <h3 style="color: <?php echo $cta_box['color2'] == "" ? '#fff' : $cta_box['color2']; ?>;"><div class="inner-box"><i class="fa fa-phone"></i></div> <?php echo $elements['mobile_no']; ?></h3>
                    </div>
                    <div class="col-lg-4 col-md-12 text-center text-lg-left">
                        <a href="<?php echo $elements['button_url']; ?>" class="btn btn-main btn-1 text-uppercase"><?php echo $elements['button_text']; ?></a>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
    <?php } ?>

    <section class="footer-panel">
        <div class="container px-md-0">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h4 class="mb-2">Start your learning journey</h4>
                    <p class="mb-0" style="opacity: 0.9;">Explore courses, classes, and academic resources in one smooth LMS experience.</p>
                </div>
            </div>
        </div>
    </section>
</div>

