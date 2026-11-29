<?php
$categories = get_sub_field('categories');

if (empty($categories)) {
  return;
}

$is_front_page = is_front_page();
$is_categories_page = is_page(201);

$wrapper_class = 'cookbook-links';

if ($is_front_page) {
  $wrapper_class .= ' cookbook-links--home';
} elseif ($is_categories_page) {
  $wrapper_class .= ' cookbook-links--categories';
}
?>

<?php if ($is_categories_page) : ?>
  <h1 class="cookbook-categories-title">
    Was möchtest du zubereiten?
  </h1>
<?php endif; ?>

<div class="<?php echo esc_attr($wrapper_class); ?>">

  <?php foreach ($categories as $category) : ?>
    <?php
    $link = $category['link'] ?? [];
    $url = esc_url($link['url'] ?? '');
    $title = trim($category['title'] ?? '');
    $image_id = (int) ($category['image'] ?? 0);
    $description = trim($category['description'] ?? '');

    if ($url === '' || $title === '') {
      continue;
    }

    $new_tab = ($link['target'] ?? '') === '_blank';

    $card_class = 'cookbook-link';

    if ($is_front_page) {
      $card_class .= ' cookbook-link--home';
    } elseif ($is_categories_page) {
      $card_class .= ' cookbook-link--category';
    }

    if (!$image_id) {
      $card_class .= ' cookbook-link--no-image';
    }
    ?>

    <div class="cookbook-links-item">
      <a
        class="<?php echo esc_attr($card_class); ?>"
        href="<?php echo $url; ?>"
        <?php if ($new_tab) : ?>
          target="_blank"
          rel="noopener noreferrer"
        <?php endif; ?>
      >

        <?php if ($image_id) : ?>
          <span class="cookbook-link-visual" aria-hidden="true">
            <?php
            echo wp_get_attachment_image(
              $image_id,
              'medium_large',
              false,
              array(
                'class' => 'cookbook-link-image',
                'alt'   => '',
              )
            );
            ?>
          </span>
        <?php endif; ?>

        <div class="cookbook-link-body">
          <h2 class="cookbook-link-title">
            <?php echo esc_html($title); ?>
          </h2>

          <?php if ($is_front_page && $description !== '') : ?>
            <p class="cookbook-link-description">
              <?php echo esc_html($description); ?>
            </p>
          <?php endif; ?>
        </div>

        <span class="cookbook-link-arrow" aria-hidden="true">
          &rarr;
        </span>

      </a>
    </div>

  <?php endforeach; ?>

</div>