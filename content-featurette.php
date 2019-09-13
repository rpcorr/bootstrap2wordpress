<?php

$video_featurette_title = get_field('video_featurette_title');
$youtube_video_id       = get_field('youtube_video_id');

?>

<!-- VIDEO FEATURETTE
========================================== -->
<section id="featurette">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2">
                <h2><?php echo $video_featurette_title; ?></h2>
                <iframe width="100%" height="415" src="//www.youtube.com/embed/<?php echo $youtube_video_id ?>"
                    frameborder="0" allowfullscreen></iframe>
            </div><!-- col -->
        </div><!-- row -->
    </div><!-- container -->
</section><!-- featurette -->