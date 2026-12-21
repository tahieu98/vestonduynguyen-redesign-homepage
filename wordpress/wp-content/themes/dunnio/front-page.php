<?php
$home=get_queried_object();
$sections=dn_public_rows($home);
$hero=($sections[0]['type']??'')==='hero' && !post_password_required($home);
get_header(null,['hero'=>$hero]);
?>
<main id="main" class="<?=$hero?'':'dn-no-hero'?>">
<?php if (!$hero): ?><h1 class="shell"><?php the_title(); ?></h1><?php endif;
if (post_password_required($home)) echo get_the_password_form($home);
else dn_print_sections($home,true); ?>
</main>
    <dialog
      id="gallery-dialog"
      class="gallery-dialog"
      aria-label="Ảnh khách hàng Duy Nguyễn"
    >
      <button
        class="gallery-close icon-button"
        type="button"
        aria-label="Đóng ảnh"
        data-close
      >
        <svg aria-hidden="true" class="icon icon-cross">
          <use href="#cross" />
        </svg>
      </button>
      <img
        src="<?=dn_asset('hero.webp')?>"
        alt="Quý ông trong bộ vest xám và cà vạt đỏ"
      />
      <div class="gallery-bar">
        <button
          class="round-button previous"
          data-photo="-1"
          type="button"
          aria-label="Hình trước"
        >
          <svg aria-hidden="true" class="icon icon-arrow">
            <use href="#arrow" />
          </svg>
        </button>
        <span id="photo-caption" aria-live="polite"></span>
        <button
          class="round-button"
          data-photo="1"
          type="button"
          aria-label="Hình tiếp theo"
        >
          <svg aria-hidden="true" class="icon icon-arrow">
            <use href="#arrow" />
          </svg>
        </button>
      </div>
    </dialog>
<?php get_footer(); ?>
