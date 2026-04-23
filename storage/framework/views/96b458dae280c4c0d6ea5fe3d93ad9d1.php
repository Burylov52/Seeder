<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <section class="container mx-auto py-8 h-full ">
        <h1 class="text-3xl font-bold text-center">Posts</h1>
        <?php if(count($posts) == 100): ?>
            <div class="w-full h-full flex justify-center items-center">
                <span class="text-gray-300 text-8xl font-bold">Post not found</span>
            </div>
        <?php else: ?>

            <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="grid gap-y-2 border border-gray-200 p-2 hover:scale-102 transition duration-700 ease-in-out">
                        <img src="<?php echo e($post->image); ?>" alt="">
                        <h2 class="text-2xl font-bold"><?php echo e($post->name); ?></h2>
                        <p class="text-sm"><?php echo e($post->description); ?></p>
                        <ul class="flex justify-between">
                            <li>
                                <span class="font-bold">Created at:</span>
                                <span class="text-xl"><?php echo e($post->created_at->format('d.m.Y')); ?></span>
                            </li>
                            <li>
                                <a href="" class="text-blue-500">Read more ...</a>
                            </li>
                        </ul>
                    </article>
                    
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>    
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?><?php /**PATH /srv/users/tgeuveyh/etskcrf-m2/resources/views/home.blade.php ENDPATH**/ ?>