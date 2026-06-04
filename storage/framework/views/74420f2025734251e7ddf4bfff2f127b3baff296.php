
    <!-- Hero Section -->
    <div class="hero d-flex align-items-center" id="home">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-xl-7">
                    <?php $__currentLoopData = $profils->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="hero-kicker mb-3">Kabupaten Dompu</p>
                        <h1 class="display-4 text-white"><?php echo e($profil->name); ?></h1>
                        <article class="hero-copy my-4"> <?php echo e(Illuminate\Support\Str::limit(strip_tags($profil->content), 280)); ?> </article>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?php echo e($profil->link); ?>" target="_blank" class="btn btn-light btn-hero">Lapor Insiden</a>
                            <a href="/profil" class="btn btn-outline-light btn-hero">Profil CSIRT</a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                 
                </div>
            </div>
        </div>
    </div>
    <!-- End Hero Section -->


<?php /**PATH /app/resources/views/layouts/hero.blade.php ENDPATH**/ ?>