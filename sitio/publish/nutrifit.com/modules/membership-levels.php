
<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg2" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["NIVELES_MEMBRESIA"]["nm-bannPrin-imagen"][0]; ?>);">
    <div class="container">
        <div class="page-banner-content-two">
            <h2><?php echo $SECCIONES["NIVELES_MEMBRESIA"]["nm-bannPrin-titulo"][0]; ?></h2>
            <ul>
                <li>
                    <a href="<?=$ref_rel;?>inicio"><?php echo $SECCIONES["NIVELES_MEMBRESIA"]["nm-bannPrin-texto1"][0]; ?></a>
                </li>
                <li><?php echo $SECCIONES["NIVELES_MEMBRESIA"]["nm-bannPrin-texto2"][0]; ?></li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Membership Levels Area -->
<div class="membership-levels-area ptb-100">
    <div class="container">
        <div class="membership-levels-table table-responsive">
            <?php
                preg_match_all("/<tr>(.*?)<\/tr>/", $SECCIONES["NIVELES_MEMBRESIA"]["nm-seccNivMem-tabla"][0], $table);

                foreach($table[0] as $key => $fila){
                preg_match_all("/<td>(.*?)<\/td>/", $fila, $table[0][$key]);
                
                foreach($table[0][$key][0] as $key2 => $registro){
                    preg_match_all("/<p>(.*?)<\/p>/", $registro, $parrafo);
                    if(count($parrafo[1]) > 0){
                        $table[0][$key][1][$key2] = $parrafo[1];
                    }
                }
                }
            ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <?php foreach($table[0][0][1] as $key => $registro): ?>
                            <?php if (is_array($registro)): ?>
                                <th>
                                <?php foreach($registro as $key2 => $frase): ?>
                                    <?php 
                                        switch ($key2) {
                                            case 0:
                                                echo '<span class="desc-1">' . $frase . '</span>';
                                                break;
                                            case 1:
                                                echo '<span class="desc-2">' . $frase . '</span>';
                                                break;
                                            case 2:
                                                echo '<span class="desc-3">' . $frase . '</span>';
                                                break;
                                            default:
                                                echo '<span class="desc-3">' . $frase . '</span>';
                                        }
                                    ?>
                                <?php endforeach; ?>
                                </th>
                            <?php else: ?>
                                <th><?php echo $registro; ?></th>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <!-- <th></th>
                        <th>
                            <span class="desc-1">$500</span>
                            <span class="desc-2">Silver Membership</span>
                            <span class="desc-3">You can view few features</span>
                        </th>
                        <th>
                            <span class="desc-1">$1,000</span>
                            <span class="desc-2">Gold Membership</span>
                            <span class="desc-3">You can view most features</span>
                        </th>
                        <th>
                            <span class="desc-1">$1,500</span>
                            <span class="desc-2">Diamond Membership</span>
                            <span class="desc-3">You can view all features</span>
                        </th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($table[0] as $key => $fila): ?>
                        <?php if ($key > 0 && $key < count($table[0]) - 1): ?>
                            <tr>
                                <?php foreach($fila[1] as $key2 => $registro): ?>
                                    <?php 
                                        switch ($registro) {
                                            case 'green':
                                                echo '<td class="item-check"><i class="bx bx-check"></i></td>';
                                                break;
                                            case 'red':
                                                echo '<td class="item-none"><i class="bx bx-x"></i></td>';
                                                break;
                                            default:
                                                echo '<td>' . $registro . '</td>';
                                        }
                                    ?>
                                <?php endforeach; ?>
                                <!-- <td>Number of features</td>
                                <td>4</td>
                                <td>8</td>
                                <td>15</td> -->
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <!-- <tr>
                        <td>Number of features</td>
                        <td>4</td>
                        <td>8</td>
                        <td>15</td>
                    </tr>
                    <tr>
                        <td><a href="#">Investment Fundamentals & Data Analytics</a></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Hands-On Python & R In Data Science</a></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Complete Data Science Bootcamp</a></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Programming Masterclass for Developers</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Hands-On Artificial Neural Networks</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">PRINCE2® Practitioner Certification Training</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">PMI-RMP® Certification Training</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">PRINCE2® Foundation Certification Training</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">PMP® Plus</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">PMP® Renewal Pack</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Digital Project Manager</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Agile Project Management; Agile Delivery</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Vue JS 2 - The Complete Guide</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Everything You Need to Program in Python</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Mathematical Foundation For Machine Learning</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Drawing Course - Beginner to Advanced</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Deep Learning and Artificial Intelligence</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Information About UI/UX Design Degree</a></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Photography Photo modify and Beautiful</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr>
                    <tr>
                        <td><a href="#">Professional IT Expert Certificate Course</a></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-none"><i class='bx bx-x'></i></td>
                        <td class="item-check"><i class='bx bx-check'></i></td>
                    </tr> -->
                    <tr>
                        <?php foreach($table[0][count($table[0]) - 1][1] as $key => $registro): ?>
                            <?php if ($registro !== "" && $registro !== "&nbsp;"): ?>
                                <td>
                                    <a href="#" class="select-btn"><?php echo $registro; ?></a>
                                </td>
                            <?php else: ?>
                                <td><?php echo $registro; ?></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <tr>
                    <!-- <tr>
                        <td></td>
                        <td>
                            <a href="#" class="select-btn">Get it now</a>
                        </td>
                        <td>
                            <a href="#" class="select-btn">Get it now</a>
                        </td>
                        <td>
                            <a href="#" class="select-btn">Get it now</a>
                        </td>
                    </tr> -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- End Membership Levels Area -->
