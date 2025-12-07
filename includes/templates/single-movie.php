<?php
/**
 * Template Name: Single Movie
 * Template for displaying single movie posts
 */

get_header();

while (have_posts()) : the_post();
    $ml_ID = get_post_meta($post->ID, 'ml_ID', true);
    $ml_mppa_rating = get_post_meta($post->ID, 'ml_mppa_rating', true);
    $ml_detail = get_post_meta($post->ID, 'ml_detail', true);
    $ml_detail_info = trim($ml_detail, " ");
    $ml_release_date = get_post_meta($post->ID, 'ml_release_date', true);
    $ml_director = get_post_meta($post->ID, 'ml_director', true);
    $ml_stars = get_post_meta($post->ID, 'ml_stars', true);
    $ml_runtime = get_post_meta($post->ID, 'ml_runtime', true);
    $ml_youtube_id = get_post_meta($post->ID, 'ml_youtube_id', true);
?>

<style>
    .movie-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .movie-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 40px;
        border-radius: 20px;
        margin-bottom: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .movie-title {
        font-size: 3em;
        margin: 0 0 15px 0;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .movie-rating {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 1.1em;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    .movie-content {
        display: grid;
        grid-template-columns: 400px 1fr;
        gap: 40px;
        margin-bottom: 40px;
    }

    .movie-poster {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease;
    }

    .movie-poster:hover {
        transform: translateY(-5px);
    }

    .movie-poster img {
        width: 100%;
        height: auto;
        display: block;
    }

    .movie-info {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .info-grid {
        display: grid;
        gap: 25px;
    }

    .info-item {
        border-left: 4px solid #667eea;
        padding-left: 20px;
    }

    .info-label {
        font-size: 0.9em;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .info-value {
        font-size: 1.2em;
        color: #333;
        line-height: 1.6;
        font-weight: 500;
    }

    .movie-description {
        background: linear-gradient(to bottom, #f8f9fa, #ffffff);
        padding: 40px;
        border-radius: 15px;
        margin-bottom: 40px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .description-title {
        font-size: 2em;
        color: #333;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .description-text {
        font-size: 1.1em;
        line-height: 1.8;
        color: #555;
    }

    .movie-trailer {
        margin-bottom: 40px;
    }

    .trailer-title {
        font-size: 2em;
        color: #333;
        margin-bottom: 25px;
        font-weight: 700;
        text-align: center;
    }

    .video-wrapper {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    }

    .video-wrapper iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }
    .movie-poster img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        object-position: center;
    }


    @media (max-width: 992px) {
        .movie-content {
            grid-template-columns: 1fr;
        }

        .movie-title {
            font-size: 2.2em;
        }

        .movie-header {
            padding: 40px 30px;
        }
    }

    @media (max-width: 768px) {
        .movie-container {
            padding: 20px 15px;
        }

        .movie-title {
            font-size: 1.8em;
        }

        .movie-info,
        .movie-description {
            padding: 25px;
        }

        .description-title,
        .trailer-title {
            font-size: 1.6em;
        }
    }
</style>

<div class="movie-container">
    <div class="movie-header">
        <h1 class="movie-title"><?php the_title(); ?></h1>
        <?php if ($ml_mppa_rating) : ?>
            <span class="movie-rating"><?php echo esc_html($ml_mppa_rating); ?></span>
        <?php endif; ?>
    </div>

    <div class="movie-content">
        <div class="movie-poster">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
            <?php else : ?>
                <img src="https://via.placeholder.com/400x600/667eea/ffffff?text=No+Image" alt="<?php the_title(); ?>">
            <?php endif; ?>
        </div>

        <div class="movie-info">
            <div class="info-grid">
                <?php if ($ml_release_date) : ?>
                    <div class="info-item">
                        <div class="info-label">Ngày phát hành</div>
                        <div class="info-value"><?php echo esc_html($ml_release_date); ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($ml_director) : ?>
                    <div class="info-item">
                        <div class="info-label">Đạo diễn</div>
                        <div class="info-value"><?php echo esc_html($ml_director); ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($ml_stars) : ?>
                    <div class="info-item">
                        <div class="info-label">Diễn viên</div>
                        <div class="info-value"><?php echo esc_html($ml_stars); ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($ml_runtime) : ?>
                    <div class="info-item">
                        <div class="info-label">Thời lượng</div>
                        <div class="info-value"><?php echo esc_html($ml_runtime); ?> phút</div>
                    </div>
                <?php endif; ?>

                <?php if ($ml_ID) : ?>
                    <div class="info-item">
                        <div class="info-label">Movie ID</div>
                        <div class="info-value"><?php echo esc_html($ml_ID); ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($ml_detail_info) : ?>
        <div class="movie-description">
            <h2 class="description-title">Nội dung phim</h2>
            <div class="description-text"><?php echo wp_kses_post(wpautop($ml_detail_info)); ?></div>
        </div>
    <?php endif; ?>

    <?php if ($ml_youtube_id) : ?>
        <div class="movie-trailer">
            <h2 class="trailer-title">Trailer</h2>
            <div class="video-wrapper">
                <iframe 
                    src="https://www.youtube.com/embed/<?php echo esc_attr($ml_youtube_id); ?>" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
endwhile;

get_footer();
?>