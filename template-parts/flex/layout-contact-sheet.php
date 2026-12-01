<?php
$phone_label = get_sub_field('contact_phone_label') ?: 'Telephone:';
$phone_value = get_sub_field('contact_phone_value') ?: '+43 664 123 45 67';
$email_label = get_sub_field('contact_email_label') ?: 'E-Mail:';
$email_value = get_sub_field('contact_email_value') ?: 'pigeons@gmail.com';
$instagram_label = get_sub_field('contact_instagram_label') ?: 'Instagram:';
$instagram_value = get_sub_field('contact_instagram_value') ?: '@pigeonsaver';
?>
<div class="contact-sheet__inner">
  <div class="contact-sheet__row">
    <span class="contact-sheet__label"><?php echo esc_html($phone_label); ?></span>
    <a class="contact-sheet__value" href="tel:<?php echo esc_attr(preg_replace('/[^0+]/', '', $phone_value)); ?>"><?php echo esc_html($phone_value); ?></a>
  </div>

  <div class="contact-sheet__row">
    <span class="contact-sheet__label"><?php echo esc_html($email_label); ?></span>
    <a class="contact-sheet__value" href="mailto:<?php echo esc_attr($email_value); ?>"><?php echo esc_html($email_value); ?></a>
  </div>

  <div class="contact-sheet__row">
    <span class="contact-sheet__label"><?php echo esc_html($instagram_label); ?></span>
    <span class="contact-sheet__value"><?php echo esc_html($instagram_value); ?></span>
  </div>
</div>
