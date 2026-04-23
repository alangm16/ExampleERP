<!--Footer-->
<footer class="footer-light-medium">
    <div class="container">
        <!--<div class="footer-head">
            <div class="head-text">
                <h3><?php echo translate($SECCIONES["FOOTER"]["title"][0]); ?></h3>
                <p><?php echo translate($SECCIONES["FOOTER"]["subtitle"][0]); ?></p>
            </div>
            <div class="head-action">
                <div class="buttons">
                    <a href="<?php echo json_decode($SECCIONES["FOOTER"]["button-1"][0], true)["link"]; ?>" class="button primary-btn raised action-button is-bold">
                        <?php echo translate(json_decode($SECCIONES["FOOTER"]["button-1"][0], true)["texto"]); ?>
                    </a>
                    <a href="<?php echo json_decode($SECCIONES["FOOTER"]["button-2"][0], true)["link"]; ?>" class="button chat-button">
                        <?php echo translate(json_decode($SECCIONES["FOOTER"]["button-2"][0], true)["texto"]); ?>
                    </a>
                </div>
            </div>
        </div>-->
        <div class="columns footer-body">
            <!-- Column -->
            <div class="column is-4">
                <div class="pt-10 pb-10">
                    <img class="small-footer-logo" src="<?php echo $global_public_repo . '/' . $SECCIONES["FOOTER"]["large-white-logo"][0]; ?>" alt="">
                    <div class="footer-description">
                        <?php echo translate($SECCIONES["FOOTER"]["paragraph-1"][0]); ?>
                    </div>
                </div>
                <div>
                    <span class="moto"><?php echo translate($SECCIONES["FOOTER"]["paragraph-2"][0]); ?></span>
                    <div class="social-links">
                        <a href="<?php echo $SECCIONES["FOOTER"]["link-facebook"][0]; ?>" target="_blank">
                            <span class="icon"><i class="fa fa-facebook"></i></span>
                        </a>
                        <a href="<?php echo $SECCIONES["FOOTER"]["link-instagram"][0]; ?>" target="_blank">
                            <span class="icon"><i class="fa fa-instagram"></i></span>
                        </a>
                        <a href="<?php echo $SECCIONES["FOOTER"]["link-whatsapp"][0]; ?>" target="_blank">
                            <span class="icon"><i class="fa fa-whatsapp"></i></span>
                        </a>
                        <a href="<?php echo $SECCIONES["FOOTER"]["link-linkedin"][0]; ?>" target="_blank">
                            <span class="icon"><i class="fa fa-linkedin"></i></span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Column -->
            <div class="column is-6 is-offset-2">
                <div class="columns">
                    <!-- Column -->
                    <div class="column">
                        <ul class="footer-column">
                            <li class="column-header">
                                <?php echo translate($SECCIONES["FOOTER"]["list-1-title"][0]); ?>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-1-item-1"][0], true)["link"]; ?>">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-1-item-1"][0], true)["texto"]); ?>
                                </a>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-1-item-2"][0], true)["link"]; ?>">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-1-item-2"][0], true)["texto"]); ?>
                                </a>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-1-item-3"][0], true)["link"]; ?>">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-1-item-3"][0], true)["texto"]); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- Column -->
                    <div class="column">
                        <ul class="footer-column">
                            <li class="column-header">
                                <?php echo translate($SECCIONES["FOOTER"]["list-2-title"][0]); ?>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-2-item-1"][0], true)["link"]; ?>" target="_blank">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-2-item-1"][0], true)["texto"]); ?>
                                </a>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-2-item-2"][0], true)["link"]; ?>" target="_blank">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-2-item-2"][0], true)["texto"]); ?>
                                </a>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-2-item-3"][0], true)["link"]; ?>">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-2-item-3"][0], true)["texto"]); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- Column -->
                    <div class="column">
                        <ul class="footer-column">
                            <li class="column-header">
                                <?php echo translate($SECCIONES["FOOTER"]["list-3-title"][0]); ?>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-3-item-1"][0], true)["link"]; ?>">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-3-item-1"][0], true)["texto"]); ?>
                                </a>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-3-item-2"][0], true)["link"]; ?>">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-3-item-2"][0], true)["texto"]); ?>
                                </a>
                            </li>
                            <li class="column-item">
                                <a href="<?php echo json_decode($SECCIONES["FOOTER"]["list-3-item-4"][0], true)["link"]; ?>" target="_blank">
                                    <?php echo translate(json_decode($SECCIONES["FOOTER"]["list-3-item-4"][0], true)["texto"]); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright has-text-centered">
            <p><?php echo translate($SECCIONES["FOOTER"]["rights"][0]); ?></p>
        </div>
    </div>
</footer>
<!-- Back To Top Button -->
<div id="backtotop"><a href="#"></a></div>
<!-- Bulchat Button -->
<a href="<?php echo $SECCIONES["FOOTER"]["link-whatsapp"][0]; ?>" target="_blank">
    <div id="bulchat" class="open">
        <div class="chat-button open fa fa-whatsapp" style="display: flex; align-items: center; justify-content: center;">
        </div>
    </div>
</a>