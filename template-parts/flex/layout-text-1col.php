<?php
$headline = get_sub_field('headline');
$body     = get_sub_field('body');

$is_page_heading = is_page(['impressum', 'datenschutzerklaerung'])
    && trim((string) $headline) === get_the_title(get_queried_object_id());
?>

<div class="row">
  <div class="col-lg-10 mx-auto">

    <?php if ($headline): ?>
      <?php if ($is_page_heading): ?>
        <h1 class="h2 mb-3"><?php echo esc_html($headline); ?></h1>
      <?php else: ?>
        <h2 class="mb-3"><?php echo esc_html($headline); ?></h2>
      <?php endif; ?>
    <?php endif; ?>

    <?php if ($body): ?>
      <div class="rte">
        <?php echo wp_kses_post($body); ?>
      </div>
    <?php endif; ?>

  </div>
</div>