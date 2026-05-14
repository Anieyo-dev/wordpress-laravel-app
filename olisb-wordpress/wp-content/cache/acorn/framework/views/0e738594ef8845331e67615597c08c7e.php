<?php $__env->startSection('content'); ?>
  <h1 class="text-3xl font-bold mb-6">Lista wpisów</h1>

  <?php
    $query = new WP_Query([
      'posts_per_page' => 5, // Liczba wpisów do pobrania
    ]);
  ?>

  <?php if($query->have_posts()): ?>
    <ul class="space-y-4">
      <?php while($query->have_posts()): ?>
        <?php $query->the_post(); ?>
        <li>
          <a href="<?php echo e(get_permalink()); ?>" class="text-xl font-semibold text-blue-600 hover:underline">
            <?php echo e(get_the_title()); ?>

          </a>
          <p class="text-gray-600"><?php echo e(get_the_excerpt()); ?></p>
        </li>
      <?php endwhile; ?>
    </ul>
    <?php wp_reset_postdata(); ?>
  <?php else: ?>
    <p>Brak wpisów do wyświetlenia.</p>
  <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/wp-content/themes/olisb-acorn/resources/views/page-about.blade.php ENDPATH**/ ?>