

<?php $__env->startSection('container'); ?>
    <section class="home-intro">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="intro-panel h-100">
                        <p class="section-kicker">Dompu Tanggap Siber</p>
                        <h2>Ruang koordinasi keamanan informasi Kabupaten Dompu.</h2>
                        <p>
                            Kanal resmi untuk pelaporan insiden, publikasi imbauan, serta panduan keamanan siber bagi perangkat daerah dan masyarakat Dompu.
                        </p>
                        <div class="intro-actions">
                            <?php $__currentLoopData = $profils->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($profil->link); ?>" target="_blank" class="btn btn-danger">Lapor Insiden</a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <a href="/contact" class="btn btn-outline-danger">Hubungi Kami</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3 h-100">
                        <div class="col-md-4">
                            <div class="focus-card h-100">
                                <span>01</span>
                                <h3>Respon Insiden</h3>
                                <p>Koordinasi awal, validasi laporan, dan rekomendasi penanganan.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="focus-card h-100">
                                <span>02</span>
                                <h3>Imbauan Siber</h3>
                                <p>Informasi ancaman, artikel, dan edukasi keamanan digital.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="focus-card h-100">
                                <span>03</span>
                                <h3>Panduan Praktis</h3>
                                <p>Materi rujukan untuk menjaga layanan publik tetap aman.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section id="blog" class="home-blog">
        <div class="container">
            <div class="row mb-4 align-items-end">
                <div class="col-md-8">
                    <p class="section-kicker">Publikasi Terbaru</p>
                    <h2>Artikel dan informasi keamanan siber.</h2>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="/posts" class="btn btn-outline-danger">Lihat Semua Artikel</a>
                </div>
            </div>
        
        <?php if($posts->count()): ?>
            <div class="row g-4">
                <?php $__currentLoopData = $posts->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-sm-6">
                        <article class="card-effect post-card h-100">
                            <a href="/posts?category=<?php echo e($post->category->slug); ?>" class="post-category"><?php echo e($post->category->name); ?></a>
                            <img src="<?php echo e(asset('storage/' . $post->image)); ?>" alt="<?php echo e($post->category->name); ?>" loading="lazy">

                            <div class="card-body">
                                <p class="post-meta">
                                    <?php echo e(date('d M Y', strtotime($post->created_at))); ?> oleh
                                    <a href="/posts?author=<?php echo e($post->author->username); ?>"><?php echo e($post->author->name); ?></a>
                                </p>
                                <h3 class="card-title"><a href="/posts/<?php echo e($post->slug); ?>"><?php echo e($post->title); ?></a></h3>
                                <p class="card-text"><?php echo e($post->excerpt); ?></p>
                                <a href="/posts/<?php echo e($post->slug); ?>" class="read-link">Baca Selengkapnya</a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

        <?php else: ?>
            <p class="text-center fs-4">Belum ada artikel yang dipublikasikan.</p>
        <?php endif; ?>
        
        </div>
    </section>
    <!-- End Blog Section -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /app/resources/views/home.blade.php ENDPATH**/ ?>