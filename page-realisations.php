<?php
/*
Template Name: Réalisations
*/
get_header();

$hero_title = get_field('realisations_hero_title') ?: get_the_title();
$hero_text  = get_field('realisations_hero_text');
$hero_image = get_field('realisations_hero_image');
$hero_image_array = $hero_image ? get_custom_thumb($hero_image, 'full') : null;
$cards = get_field('realisations_cards');

$hero_style = 'color: #ffffff; background: #0e445f;';
if (!empty($hero_image_array['url'])) {
    $hero_style = 'color: #ffffff; background-image: url(' . esc_url($hero_image_array['url']) . '); background-size: cover; background-position: center;';
}
?>

<div class="strate-hero large dark realisations-hero" style="<?= esc_attr($hero_style); ?>">
    <div class="strate-hero_inner">
        <h1><?= esc_html($hero_title); ?></h1>
        <?php if ($hero_text) : ?>
            <p><?= esc_html($hero_text); ?></p>
        <?php endif; ?>
    </div>
</div>

<section class="realisations-list strate">
    <div class="container">
        <?php if ($cards) : ?>
            <div class="row">
                <?php foreach ($cards as $card) :
                    $image = !empty($card['card_image']) ? get_custom_thumb($card['card_image'], 'large') : null;
                    $title = $card['card_title'] ?? '';
                    $description = $card['card_description'] ?? '';
                    $cta = $card['card_cta'] ?? null;
                    $cta_url = is_array($cta) ? ($cta['url'] ?? '') : '';
                    $cta_label = is_array($cta) && !empty($cta['title']) ? $cta['title'] : 'Découvrir';
                    $cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
                    ?>
                    <div class="col-sm-4">
                        <article class="realisations-card">
                            <?php if (!empty($image['url'])) : ?>
                                <div class="realisations-card__image">
                                    <?php if ($cta_url) : ?>
                                        <a href="<?= esc_url($cta_url); ?>" target="<?= esc_attr($cta_target); ?>"<?= $cta_target === '_blank' ? ' rel="noopener"' : ''; ?>>
                                            <img src="<?= esc_url($image['url']); ?>" width="<?= esc_attr($image['width']); ?>" height="<?= esc_attr($image['height']); ?>" alt="<?= esc_attr($image['alt'] ?: $title); ?>" loading="lazy">
                                        </a>
                                    <?php else : ?>
                                        <img src="<?= esc_url($image['url']); ?>" width="<?= esc_attr($image['width']); ?>" height="<?= esc_attr($image['height']); ?>" alt="<?= esc_attr($image['alt'] ?: $title); ?>" loading="lazy">
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="realisations-card__body">
                                <?php if ($title) : ?>
                                    <h2><?= esc_html($title); ?></h2>
                                <?php endif; ?>
                                <?php if ($description) : ?>
                                    <p><?= esc_html($description); ?></p>
                                <?php endif; ?>
                                <?php if ($cta_url) : ?>
                                    <a href="<?= esc_url($cta_url); ?>" class="button" target="<?= esc_attr($cta_target); ?>"<?= $cta_target === '_blank' ? ' rel="noopener"' : ''; ?>>
                                        <?= esc_html($cta_label); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="realisations-empty">Aucune réalisation n’a encore été ajoutée.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
