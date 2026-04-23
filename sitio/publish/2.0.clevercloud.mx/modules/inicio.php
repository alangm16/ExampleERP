<?php
    for ($i = 0; $i < 8; $i++) {
        $SECCIONES["CASOS"]["project-title"][$i] = translate($SECCIONES["CASOS"]["project-title"][$i]);
        $SECCIONES["CASOS"]["project-label-1"][$i] = translate($SECCIONES["CASOS"]["project-label-1"][$i]);
        $SECCIONES["CASOS"]["project-label-2"][$i] = translate($SECCIONES["CASOS"]["project-label-2"][$i]);
        $SECCIONES["CASOS"]["project-label-3"][$i] = translate($SECCIONES["CASOS"]["project-label-3"][$i]);
        $SECCIONES["CASOS"]["project-paragraph-1"][$i] = translate($SECCIONES["CASOS"]["project-paragraph-1"][$i]);
        $SECCIONES["CASOS"]["project-paragraph-2"][$i] = translate($SECCIONES["CASOS"]["project-paragraph-2"][$i]);
        $SECCIONES["CASOS"]["project-tag-1"][$i] = translate($SECCIONES["CASOS"]["project-tag-1"][$i]);
        $SECCIONES["CASOS"]["project-tag-2"][$i] = translate($SECCIONES["CASOS"]["project-tag-2"][$i]);
    }
    require_once("header.php");
?>

<script>
    const project_titles = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-title"], true); ?>');
    const project_photos_1 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-photo-1"], true); ?>');
    const project_labels_1 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-label-1"], true); ?>');
    const project_photos_2 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-photo-2"], true); ?>');
    const project_labels_2 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-label-2"], true); ?>');
    const project_photos_3 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-photo-3"], true); ?>');
    const project_labels_3 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-label-3"], true); ?>');
    const project_paragraphs_1 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-paragraph-1"], true); ?>');
    const project_paragraphs_2 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-paragraph-2"], true); ?>');
    const project_logos = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-logo"], true); ?>');
    const project_tags_1 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-tag-1"], true); ?>');
    const project_tags_2 = JSON.parse('<?php echo json_encode($SECCIONES["CASOS"]["project-tag-2"], true); ?>');

    const global_projects = [];
    for (let i = 0; i < project_titles.length; i++) {
        global_projects.push({
            title: project_titles[i],
            photo_1: project_photos_1[i],
            label_1: project_labels_1[i],
            photo_2: project_photos_2[i],
            label_2: project_labels_2[i],
            photo_3: project_photos_3[i],
            label_3: project_labels_3[i],
            paragraph_1: project_paragraphs_1[i],
            paragraph_2: project_paragraphs_2[i],
            logo: project_logos[i],
            tags_1: project_tags_1[i],
            tags_2: project_tags_2[i]
        });
    }
</script>
<main id="app">
    <!-- Product -->
    <div id="servicios" class="section is-medium is-skewed-sm" style="margin-top: 120px;">
        <div class="container is-reverse-skewed-sm">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">1</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["SERVICIOS"]["title"][0]); ?></h2>
                <h3 class="section-subtitle-alt"><?php echo translate($SECCIONES["SERVICIOS"]["subtitle"][0]); ?></h3>
            </div>

            <div class="content-wrapper">
                <div class="columns is-vcentered">
                    <!-- Content -->
                    <div class="column is-4">
                        <div class="service-box">
                            <h2 class="service-title"><?php echo translate($SECCIONES["SERVICIOS"]["topic"][0]); ?></h2>
                            <div class="title-divider"></div>
                            <p>
                                <?php echo translate($SECCIONES["SERVICIOS"]["paragraph-1"][0]); ?>
                            </p>
                            <p>
                                <?php echo translate($SECCIONES["SERVICIOS"]["paragraph-2"][0]); ?>
                            </p>
                        </div>
                    </div>
                    <!-- Icons -->
                    <div class="column is-7 is-offset-1">
                        <div class="columns is-vcentered is-multiline">
                            <!-- Icon block -->
                            <div class="column is-6">
                                <div class="agency-icon-box">
                                    <div class="is-icon-reveal">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["item-1p"][0]; ?>" alt="" style="width: 48px; height: 48px;">
                                    </div>
                                    <div class="box-title"><?php echo translate($SECCIONES["SERVICIOS"]["item-1"][0]); ?></div>
                                    <p class="box-content">
                                        <?php echo translate($SECCIONES["SERVICIOS"]["item-1c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                            <!-- Icon block -->
                            <div class="column is-6">
                                <div class="agency-icon-box">
                                    <div class="is-icon-reveal">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["item-2p"][0]; ?>" alt="" style="width: 48px; height: 48px;">
                                    </div>
                                    <div class="box-title"><?php echo translate($SECCIONES["SERVICIOS"]["item-2"][0]); ?></div>
                                    <p class="box-content">
                                        <?php echo translate($SECCIONES["SERVICIOS"]["item-2c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                            <!-- Icon block -->
                            <div class="column is-6">
                                <div class="agency-icon-box">
                                    <div class="is-icon-reveal">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["item-3p"][0]; ?>" alt="" style="width: 48px; height: 48px;">
                                    </div>
                                    <div class="box-title"><?php echo translate($SECCIONES["SERVICIOS"]["item-3"][0]); ?></div>
                                    <p class="box-content">
                                        <?php echo translate($SECCIONES["SERVICIOS"]["item-3c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                            <!-- Icon block -->
                            <div class="column is-6">
                                <div class="agency-icon-box">
                                    <div class="is-icon-reveal">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["item-4p"][0]; ?>" alt="" style="width: 48px; height: 48px;">
                                    </div>
                                    <div class="box-title"><?php echo translate($SECCIONES["SERVICIOS"]["item-4"][0]); ?></div>
                                    <p class="box-content">
                                        <?php echo translate($SECCIONES["SERVICIOS"]["item-4c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Clients -->
    <section id="nosotros" class="section is-medium is-skewed-sm" style="margin-top: 80px;">
        <div class="container is-reverse-skewed-sm">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">2</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["NOSOTROS"]["title"][0]); ?></h2>
                <h3 class="section-subtitle-alt"><?php echo translate($SECCIONES["NOSOTROS"]["subtitle"][0]); ?></h3>
            </div>
            <!-- Content -->
            <div class="content-wrapper">
                <div class="columns is-vcentered">
                    <div class="column is-5 is-offset-1">
                        <div class="side-feature-text">
                            <h2 class="feature-headline is-clean">
                                <?php echo translate($SECCIONES["NOSOTROS"]["topic"][0]); ?>
                            </h2>
                            <p>
                                <?php echo translate($SECCIONES["NOSOTROS"]["paragraph"][0]); ?>
                            </p>
                            <div class="button-wrap">
                                <a href="<?php echo json_decode($SECCIONES["NOSOTROS"]["topic-button"][0], true)["link"]; ?>" class="button button-cta btn-align raised primary-btn">
                                    <?php echo translate(json_decode($SECCIONES["NOSOTROS"]["topic-button"][0], true)["texto"]); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Card with icons -->
                    <div class="column is-4 is-offset-1">
                        <div class="flex-card company-types">
                            <div class="icon-group">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["topic-item-1p"][0]; ?>" alt="">
                                <span><?php echo translate($SECCIONES["NOSOTROS"]["topic-item-1"][0]); ?></span>
                            </div>
                            <div class="icon-group">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["topic-item-2p"][0]; ?>" alt="">
                                <span><?php echo translate($SECCIONES["NOSOTROS"]["topic-item-2"][0]); ?></span>
                            </div>
                            <div class="icon-group">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["topic-item-3p"][0]; ?>" alt="">
                                <span><?php echo translate($SECCIONES["NOSOTROS"]["topic-item-3"][0]); ?></span>
                            </div>
                            <div class="icon-group">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["topic-item-4p"][0]; ?>" alt="">
                                <span><?php echo translate($SECCIONES["NOSOTROS"]["topic-item-4"][0]); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process section -->
    <div id="about" class="section is-medium">
        <div class="container">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">3</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["NOSOTROS"]["process-title"][0]); ?></h2>
                <h3 class="section-subtitle-alt">
                    <?php echo translate($SECCIONES["NOSOTROS"]["process-subtitle"][0]); ?>
                </h3>
            </div>
            <!-- Process steps -->
            <div class="content-wrapper">
                <div class="columns is-vcentered">
                    <!-- Process step -->
                    <div class="column is-4">
                        <div class="process-block has-line">
                            <div class="process-icon is-icon-reveal">
                                <div class="icon-wrapper">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["process-item-1p"][0]; ?>" alt="" style="width: 70px; height: 70px;">
                                    <div class="process-number">1</div>
                                </div>
                            </div>
                            <div class="process-info">
                                <div class="step-number">1</div>
                                <div class="details">
                                    <div class="motto"><?php echo translate($SECCIONES["NOSOTROS"]["process-item-1"][0]); ?></div>
                                    <p class="description">
                                        <?php echo translate($SECCIONES["NOSOTROS"]["process-item-1c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Process step -->
                    <div class="column is-4">
                        <div class="process-block has-line">
                            <div class="process-icon is-icon-reveal">
                                <div class="icon-wrapper">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["process-item-2p"][0]; ?>" alt="" style="width: 70px; height: 70px;">
                                    <div class="process-number">2</div>
                                </div>
                            </div>
                            <div class="process-info">
                                <div class="step-number">2</div>
                                <div class="details">
                                    <div class="motto"><?php echo translate($SECCIONES["NOSOTROS"]["process-item-2"][0]); ?></div>
                                    <p class="description">
                                        <?php echo translate($SECCIONES["NOSOTROS"]["process-item-2c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Process step -->
                    <div class="column is-4">
                        <div class="process-block">
                            <div class="process-icon is-icon-reveal">
                                <div class="icon-wrapper">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["process-item-3p"][0]; ?>" alt="" style="width: 70px; height: 70px;">
                                    <div class="process-number">3</div>
                                </div>
                            </div>
                            <div class="process-info">
                                <div class="step-number">3</div>
                                <div class="details">
                                    <div class="motto"><?php echo translate($SECCIONES["NOSOTROS"]["process-item-3"][0]); ?></div>
                                    <p class="description">
                                        <?php echo translate($SECCIONES["NOSOTROS"]["process-item-3c"][0]); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Illustration Section-->
    <div class="section is-medium">
        <div class="container">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">4</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["NOSOTROS"]["infrastructure-title"][0]); ?></h2>
                <h3 class="section-subtitle-alt"><?php echo translate($SECCIONES["NOSOTROS"]["infrastructure-subtitle"][0]); ?>
                </h3>
            </div>
            <!--Wrapper-->
            <div class="content-wrapper">
                <!--First block-->
                <div class="columns is-vcentered is-methods">
                    <div class="column">
                        <h4 class="title is-6 grey-title has-text-centered"><?php echo translate($SECCIONES["NOSOTROS"]["infrastructure-before-label"][0]); ?></h4>
                        <?php
                            if ($lang == $languages["en"])
                                echo '<img style="padding: 1.8rem;" src="assets/img/clever/method-1-core-en.svg" />';
                            else
                                echo '<img style="padding: 1.8rem;" src="' . $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["infrastructure-before-img"][0] . '" />';
                        ?>
                    </div>
                    <!--Divider-->
                    <div class="column is-1 is-hidden-mobile">
                        <div class="divider-container">
                            <div class="divider-bar is-top"></div>
                            <div class="divider-text">VS.</div>
                            <div class="divider-bar is-bot"></div>
                        </div>
                    </div>
                    <!--Second block-->
                    <div class="column">
                        <h4 class="title is-6 primary-title has-text-centered">
                            <?php echo translate($SECCIONES["NOSOTROS"]["infrastructure-after-label"][0]); ?>
                        </h4>
                        <img class="side-image is-tablet" src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["infrastructure-after-img"][0]; ?>" alt="">
                    </div>
                </div>
                <div class="button-wrap has-text-centered is-single-reveal">
                    <a href="<?php echo json_decode($SECCIONES["NOSOTROS"]["infrastructure-button"][0], true)["link"]; ?>" class="button button-cta primary-btn raised is-long is-rounded">
                        <?php echo translate(json_decode($SECCIONES["NOSOTROS"]["infrastructure-button"][0], true)["texto"]); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Slanted feature Section -->
    <section class="section section-primary is-medium is-skewed-sm is-relative" style="margin-top: 80px;">
        <div class="container slanted-container is-reverse-skewed-sm">
            <div class="columns is-vcentered">
                <!-- Content -->
                <div class="column is-5">
                    <div class="side-feature-text">
                        <h2 class="title is-3 clean-text light-text">
                            <?php echo translate($SECCIONES["BREAK"]["title"][0]); ?>
                        </h2>
                        <p class="light-text">
                            <?php echo translate($SECCIONES["BREAK"]["paragraph"][0]); ?>
                        </p>
                        <div class="button-wrap">
                            <a href="<?php echo json_decode($SECCIONES["BREAK"]["button"][0], true)["link"]; ?>" class="button button-cta light-btn btn-outlined is-bold">
                                <?php echo translate(json_decode($SECCIONES["BREAK"]["button"][0], true)["texto"]); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Featured image -->
                <div class="column is-6 is-offset-1">
                    <img class="featured-svg" src="<?php echo $global_public_repo . '/' . $SECCIONES["BREAK"]["image"][0]; ?>" alt="">
                </div>
            </div>
        </div>
    </section>

    <div class="section is-medium" id="casos">
        <div class="container">
            <!--Title-->
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">5</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["CASOS"]["projects-title"][0]); ?></h2>
                <h3 class="section-subtitle-alt">
                    <?php echo translate($SECCIONES["CASOS"]["projects-subtitle"][0]); ?>
                </h3>
            </div>
            <!-- Wrapper -->
            <div class="content-wrapper">
                <div class="job-categories">
                    <div class="job-categories-inner">
                        <!--Category-->
                        <template v-for="(project, index) in projects">
                            <a class="job-category tilt-card rounded" @click="openModal(index)">
                                <div class="job-category-overlay"></div>
                                <div class="job-category-image">
                                    <img :src="global_public_repo + '/' + project.photo_1" alt="">
                                </div>
                                <div class="job-category-heading">
                                    <span class="small">{{ project.tags_1 }}</span>
                                    <h2>{{ project.title }}</h2>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Portfolio item -->
    <div class="section section-app-grey custom-modal">
        <div class="container">
            <div class="columns pb-60">
                <!-- Image side -->
                <div class="column is-7">
                    <!-- Carousel -->
                    <div class="single-image-carousel">
                        <!-- Carousel item -->
                        <div class="carousel-item">
                            <div class="image-wrapper">
                                <!-- <img src="assets/img/demo/agency/ceramic-core.png" alt=""> -->
                                <img :src="global_public_repo + '/' + project.photo_1" alt="">
                                <div class="caption has-text-left">
                                    <span>{{ project.label_1 }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- Carousel item -->
                        <div class="carousel-item">
                            <div class="image-wrapper">
                                <!-- <img src="assets/img/demo/agency/office-core.png" alt=""> -->
                                <img :src="global_public_repo + '/' + project.photo_2" alt="">
                                <div class="caption has-text-left">
                                    <span>{{ project.label_2 }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- Carousel item -->
                        <div class="carousel-item">
                            <div class="image-wrapper">
                                <!-- <img src="assets/img/demo/agency/tin-core.png" alt=""> -->
                                <img :src="global_public_repo + '/' + project.photo_3" alt="">
                                <div class="caption has-text-left">
                                    <span>{{ project.label_3 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content side -->
                <div class="column">
                    <div class="portfolio-item">
                        <a class="custom-modal-close" @click="closeModal()">
                            <span class="menu-toggle">
                                <span class="icon-box-toggle active">
                                    <span class="rotate">
                                        <i class="icon-line-top"></i>
                                        <i class="icon-line-center"></i>
                                        <i class="icon-line-bottom"></i>
                                    </span>
                                </span>
                            </span>
                        </a>
                        <!-- Item title -->
                        <div class="item-title">
                            <h1><b>{{ project.title }}</b></h1>
                            <div class="title-divider"></div>
                        </div>
                        <!-- Description -->
                        <div class="project-description">
                            <p>
                                {{ project.paragraph_1 }}
                            </p>
                            <p>
                                {{ project.paragraph_2 }}
                            </p>
                        </div>
                        <!-- Meta made for -->
                        <div class="made-for" style="padding-top: 1.5rem;">
                            <div class="p-label">
                                <b>
                                    <?php echo translate("Proyecto###Made for"); ?>
                                </b>
                            </div>
                            <img :src="global_public_repo + '/' + project.logo" alt="">
                        </div>
                        <hr>
                        <!-- Meta details -->
                        <label>
                            <?php echo translate("Categoría###Category"); ?>
                        </label>
                        <div class="project-category" style="padding: 0.8rem 0;">
                            <span><b>{{ project.tags_1 }}</b></span>
                        </div>
                        <label>
                            <?php echo translate("Año###Year"); ?>
                        </label>
                        <div class="project-date">
                            <b>{{ project.tags_2 }}</b>
                        </div>
                        <!-- Navigation -->
                        <div class="navigation">
                            <button @click="changeValues(current_project - 1)" class="button btn-outlined primary-btn raised rounded is-bold">
                                <i class="material-icons">arrow_back</i> <?php echo translate("Anterior###Previous"); ?>
                            </button>
                            <button @click="changeValues(current_project + 1)" class="button btn-outlined primary-btn raised rounded is-bold">
                                <?php echo translate("Siguiente###Next"); ?> <i class="material-icons is-right">arrow_forward</i>
                            </butt>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Features-->
    <div id="main-features" class="section is-medium" style="padding-bottom: 80px;">
        <div class="container">
            <!--Title-->
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">6</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["CASOS"]["features-title"][0]); ?></h2>
                <h3 class="section-subtitle-alt">
                    <?php echo translate($SECCIONES["CASOS"]["features-subtitle"][0]); ?>
                </h3>
            </div>
            <br><br><br><br>
            <div class="columns is-flex-tablet">
                <!--Feature-->
                <div class="column is-3">
                    <div class="box-wrap is-one-page is-box-reveal">
                        <div class="icon-box">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CASOS"]["features-item-1p"][0]; ?>" alt="">
                            <h4 class="box-title"><?php echo translate($SECCIONES["CASOS"]["features-item-1"][0]); ?></h4>
                            <p>
                                <?php echo translate($SECCIONES["CASOS"]["features-item-1c"][0]); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature-->
                <div class="column is-3">
                    <div class="box-wrap is-one-page is-box-reveal">
                        <div class="icon-box">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CASOS"]["features-item-2p"][0]; ?>" alt="">
                            <h4 class="box-title"><?php echo translate($SECCIONES["CASOS"]["features-item-2"][0]); ?></h4>
                            <p>
                                <?php echo translate($SECCIONES["CASOS"]["features-item-2c"][0]); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature-->
                <div class="column is-3">
                    <div class="box-wrap is-one-page is-box-reveal">
                        <div class="icon-box">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CASOS"]["features-item-3p"][0]; ?>" alt="">
                            <h4 class="box-title"><?php echo translate($SECCIONES["CASOS"]["features-item-3"][0]); ?></h4>
                            <p>
                                <?php echo translate($SECCIONES["CASOS"]["features-item-3c"][0]); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="columns is-flex-tablet">
                <!--Feature-->
                <div class="column is-3">
                    <div class="box-wrap is-one-page is-box-reveal">
                        <div class="icon-box">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CASOS"]["features-item-4p"][0]; ?>" alt="">
                            <h4 class="box-title"><?php echo translate($SECCIONES["CASOS"]["features-item-4"][0]); ?></h4>
                            <p>
                                <?php echo translate($SECCIONES["CASOS"]["features-item-4c"][0]); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature-->
                <div class="column is-3">
                    <div class="box-wrap is-one-page is-box-reveal">
                        <div class="icon-box">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CASOS"]["features-item-5p"][0]; ?>" alt="">
                            <h4 class="box-title"><?php echo translate($SECCIONES["CASOS"]["features-item-5"][0]); ?></h4>
                            <p>
                                <?php echo translate($SECCIONES["CASOS"]["features-item-5c"][0]); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature-->
                <div class="column is-3">
                    <div class="box-wrap is-one-page is-box-reveal">
                        <div class="icon-box">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CASOS"]["features-item-6p"][0]; ?>" alt="">
                            <h4 class="box-title"><?php echo translate($SECCIONES["CASOS"]["features-item-6"][0]); ?></h4>
                            <p>
                                <?php echo translate($SECCIONES["CASOS"]["features-item-6c"][0]); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Feature Section 3-->
    <div class="section" style="padding-top: 0;">
        <div class="container">
            <!--Wrapper-->
            <div class="content-wrapper" style="padding-top: 0;">
                <div class="columns is-vcentered">
                    <!--Feature text-->
                    <div class="column is-5 is-offset-1">
                        <div class="side-title">
                            <h3 class="title is-2"><?php echo translate($SECCIONES["CONTACTO"]["title"][0]); ?></h3>
                        </div>
                        <p class="side-paragraph has-margin">
                            <?php echo translate($SECCIONES["CONTACTO"]["subtitle"][0]); ?>
                        </p>
                    </div>
                    <!--Cards-->
                    <div class="column is-5 is-relative is-centered-portrait">
                        <div class="side-card">
                            <div class="round-icon is-primary ig">
                                <img class="custom-icons" style="width: 32px; height: 32px;"
                                    src="assets/img/clever/icons/instagram.png" alt="Instagram">
                            </div>
                            <div class="meta">
                                <span><?php echo translate($SECCIONES["CONTACTO"]["title-ig"][0]); ?></span>
                                <span><?php echo translate($SECCIONES["CONTACTO"]["subtitle-ig"][0]); ?></span>
                                <a href="<?php echo json_decode($SECCIONES["CONTACTO"]["link-ig"][0], true)["link"]; ?>" target="_blank">
                                    <?php echo translate(json_decode($SECCIONES["CONTACTO"]["link-ig"][0], true)["texto"]); ?>
                                </a>
                            </div>
                        </div>
                        <div class="side-card">
                            <div class="round-icon is-accent">
                                <img class="custom-icons" style="width: 32px; height: 32px;"
                                    src="assets/img/clever/icons/whatsapp.png" alt="WhatsApp">
                            </div>
                            <div class="meta">
                                <span><?php echo translate($SECCIONES["CONTACTO"]["title-wa"][0]); ?></span>
                                <span><?php echo translate($SECCIONES["CONTACTO"]["subtitle-wa"][0]); ?></span>
                                <a href="<?php echo json_decode($SECCIONES["CONTACTO"]["link-wa"][0], true)["link"]; ?>" target="_blank">
                                    <?php echo translate(json_decode($SECCIONES["CONTACTO"]["link-wa"][0], true)["texto"]); ?>
                                </a>
                            </div>
                        </div>
                        <div class="side-card">
                            <div class="round-icon is-primary">
                                <img class="custom-icons" style="width: 32px; height: 32px;"
                                    src="assets/img/clever/icons/envelope.png" alt="Correo">
                            </div>
                            <div class="meta">
                                <span><?php echo translate($SECCIONES["CONTACTO"]["title-mail"][0]); ?></span>
                                <span><?php echo translate($SECCIONES["CONTACTO"]["subtitle-mail"][0]); ?></span>
                                <a href="mailto:<?php echo json_decode($SECCIONES["CONTACTO"]["link-mail"][0], true)["link"]; ?>" target="_blank">
                                    <?php echo translate(json_decode($SECCIONES["CONTACTO"]["link-mail"][0], true)["texto"]); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="preguntas" class="section" style="margin-top: 80px;">
        <div class="container">
            <div class="section-title-wrapper has-text-centered">
                <div class="bg-number">7</div>
                <h2 class="section-title-landing"><?php echo translate($SECCIONES["PREGUNTAS"]["title"][0]); ?></h2>
                <h3 class="section-subtitle-alt"><?php echo translate($SECCIONES["PREGUNTAS"]["subtitle"][0]); ?></h3>
            </div>

            <div class="faq-wrapper">
                <div class="columns">
                    <div class="column is-5 is-offset-1">
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3><?php echo translate($SECCIONES["PREGUNTAS"]["question-1"][0]); ?></h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-1"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["question-2"][0]); ?>
                                </h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-2"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["question-3"][0]); ?>
                                </h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-3"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3><?php echo translate($SECCIONES["PREGUNTAS"]["question-4"][0]); ?></h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-4"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3><?php echo translate($SECCIONES["PREGUNTAS"]["question-5"][0]); ?></h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-5"][0]); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="column is-5">
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["question-6"][0]); ?>
                                </h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-6"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["question-7"][0]); ?>
                                </h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-7"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3><?php echo translate($SECCIONES["PREGUNTAS"]["question-8"][0]); ?></h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-8"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["question-9"][0]); ?>
                                </h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-9"][0]); ?>
                                </p>
                            </div>
                        </div>
                        <!--Faq Block-->
                        <div class="faq-block">
                            <div class="block-header">
                                <div class="header-icon">
                                    <i class="fa fa-plus"></i>
                                </div>
                                <h3><?php echo translate($SECCIONES["PREGUNTAS"]["question-10"][0]); ?></h3>
                            </div>
                            <div class="block-body">
                                <p>
                                    <?php echo translate($SECCIONES["PREGUNTAS"]["response-10"][0]); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Carousel section -->
    <div class="section is-medium">
        <!-- Left rouned images -->
        <img id="greg" class="testimonials-cover is-active" src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-1-back"][0]; ?>">
        <img id="jane" class="testimonials-cover" src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-2-back"][0]; ?>">
        <img id="andres" class="testimonials-cover" src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-3-back"][0]; ?>">
        <img id="yuko" class="testimonials-cover" src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-4-back"][0]; ?>">
        <div class="container">
            <div class="columns">
                <div class="column is-6 is-offset-3">
                    <!-- CSS Carousel -->
                    <div class="css-carousel">
                        <i class="fa fa-quote-left"></i>
                        <!-- Hidden inputs -->
                        <input type="radio" name="slides" id="radio-1" checked="" data-testimonial-image="greg">
                        <input type="radio" name="slides" id="radio-2" data-testimonial-image="jane">
                        <input type="radio" name="slides" id="radio-3" data-testimonial-image="andres">
                        <input type="radio" name="slides" id="radio-4" data-testimonial-image="yuko">
                        <ul class="slides">
                            <!-- Carousel item -->
                            <li class="slide">
                                <p>
                                    <q><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-1-quote"][0]); ?></q>
                                    <span class="text"><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-1"][0]); ?></span>
                                    <span class="author">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-1-photo"][0]; ?>">
                                        <?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-1-author"][0]); ?>
                                    </span>
                                </p>
                            </li>
                            <!-- Carousel item -->
                            <li class="slide">
                                <p>
                                    <q><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-2-quote"][0]); ?></q>
                                    <span class="text"><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-2"][0]); ?></span>
                                    <span class="author">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-2-photo"][0]; ?>">
                                        <?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-2-author"][0]); ?>
                                    </span>
                                </p>
                            </li>
                            <!-- Carousel item -->
                            <li class="slide">
                                <p>
                                    <q><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-3-quote"][0]); ?></q>
                                    <span class="text"><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-3"][0]); ?></span>
                                    <span class="author">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-3-photo"][0]; ?>">
                                        <?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-3-author"][0]); ?>
                                    </span>
                                </p>
                            </li>
                            <!-- Carousel item -->
                            <li class="slide">
                                <p>
                                    <q><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-4-quote"][0]); ?></q>
                                    <span class="text"><?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-4"][0]); ?></span>
                                    <span class="author">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["TESTIMONIOS"]["testimony-4-photo"][0]; ?>">
                                        <?php echo translate($SECCIONES["TESTIMONIOS"]["testimony-4-author"][0]); ?>
                                    </span>
                                </p>
                            </li>
                        </ul>
                        <!-- Slider controls -->
                        <div class="carousel-dots">
                            <label for="radio-1" id="dotForRadio-1"></label>
                            <label for="radio-2" id="dotForRadio-2"></label>
                            <label for="radio-3" id="dotForRadio-3"></label>
                            <label for="radio-4" id="dotForRadio-4"></label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero (Parallax) and nav -->
    <div class="hero is-fullheight is-app-grey mapbox-hero" style="margin-top: 80px;" id="contacto">
        <?php echo $SECCIONES["CONTACTO"]["iframe-maps"][0]; ?>
        <div class="contact-page-form flex-card">
            <h3>
                <?php echo translate("Contáctanos###Contact Us"); ?>
            </h3>
            <p>
                <?php echo translate("Utilice el siguiente formulario para enviarnos un mensaje.###Use the following form to send us a message."); ?>
            </p>
            <div class="columns is-multiline">
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Nombre completo###Full name"); ?>
                        </label>
                        <div class="control has-icons-left">
                            <input v-model="name" type="text" class="input is-medium" placeholder="<?php echo translate("Tu nombre###Your name"); ?>">
                            <span class="icon is-left is-small">
                                <i class="sl sl-icon-user"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Correo###Email"); ?>
                        </label>
                        <div class="control has-icons-left">
                            <input v-model="email" type="email" class="input is-medium" placeholder="<?php echo translate("Tu correo###Your email"); ?>">
                            <span class="icon is-left is-small">
                                <i class="sl sl-icon-envelope-open"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Teléfono###Phone"); ?>
                        </label>
                        <div class="control has-icons-left">
                            <input v-model="phone" type="tel" class="input is-medium" placeholder="<?php echo translate("Tu teléfono###Your phone"); ?>">
                            <span class="icon is-left is-small">
                                <i class="sl sl-icon-phone"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Mensaje###Message"); ?>
                        </label>
                        <div class="control">
                            <textarea v-model="message" class="textarea" rows="4" placeholder="<?php echo translate("Escribe un mensaje###Write a message"); ?>"></textarea>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <div class="control">
                            <button type="button" @click="sendMessage"
                                class="button button-cta primary-btn no-lh is-bold raised is-fullwidth">
                                <?php echo translate("Enviar###Send"); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
    require_once("footer.php");
?>