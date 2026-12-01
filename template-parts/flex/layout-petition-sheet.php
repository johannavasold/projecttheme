<?php
$name_placeholder      = get_sub_field('petition_name_placeholder') ?: 'name';
$last_name_placeholder = get_sub_field('petition_last_name_placeholder') ?: 'last name';
$email_placeholder     = get_sub_field('petition_email_placeholder') ?: 'E-Mail';
$button_label          = get_sub_field('petition_button_label') ?: 'sign petition';
$button                = get_sub_field('petition_button_link');

$button_url    = is_array($button) && !empty($button['url']) ? $button['url'] : '';
$button_target = is_array($button) && !empty($button['target']) ? $button['target'] : '_self';
$button_rel    = $button_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="petition-sheet__inner">
  <div class="petition-sheet__fields">
    <label class="petition-sheet__field">
      <span class="visually-hidden"><?php echo esc_html($name_placeholder); ?></span>
      <input type="text" name="petition_name" placeholder="<?php echo esc_attr($name_placeholder); ?>">
    </label>

    <label class="petition-sheet__field">
      <span class="visually-hidden"><?php echo esc_html($last_name_placeholder); ?></span>
      <input type="text" name="petition_last_name" placeholder="<?php echo esc_attr($last_name_placeholder); ?>">
    </label>

    <label class="petition-sheet__field petition-sheet__field--email">
      <span class="visually-hidden"><?php echo esc_html($email_placeholder); ?></span>
      <input type="email" name="petition_email" placeholder="<?php echo esc_attr($email_placeholder); ?>">
    </label>
  </div>

  <?php if ($button_url): ?>
    <a
      class="petition-sheet__button"
      href="<?php echo esc_url($button_url); ?>"
      target="<?php echo esc_attr($button_target); ?>"
      rel="<?php echo esc_attr($button_rel); ?>"
    ><?php echo esc_html($button_label); ?></a>
  <?php else: ?>
    <button class="petition-sheet__button" type="button"><?php echo esc_html($button_label); ?></button>
  <?php endif; ?>
</div>
