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
    <section class="container mx-auto py-8">
        <h2 class="text-2xl font-bold text-center">Categories</h2>
        <div class="grid py-6 gap-y-2">
            <form class="mx-auto grid grid-cols-2 w-full lg:w-1/2 md:w-2/3" action="<?php echo e(route('admin.destroy.categories')); ?>" method="post">
                <?php echo method_field('DELETE'); ?>
                <?php echo csrf_field(); ?>
                <select name="category" class="border p-2 rounded">
                    <?php if(count($categories) == 0): ?>
                        <option selected disabled>Not Category</option>
                    <?php else: ?>
                        <option selected disabled>Select Category</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </select>
                <button class="bg-gray-900 text-gray-50 rounded hover:text-orange-400">Delete</button>
            </form>
            <form class="mx-auto grid grid-cols-2 w-full lg:w-1/2 md:w-2/3" action="<?php echo e(route('admin.store.categories')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <div class="grid relative">
                    <input type="text" name="name" class="border p-2 rounded" placeholder="Insert new category">
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-sm text-red-400 absolute -bottom-6"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    
                </div>
                
                <button class="bg-gray-900 text-gray-50 rounded hover:text-orange-400">Add Category</button>
            </form>
        </div>
        
        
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
<?php endif; ?><?php /**PATH /srv/users/tgeuveyh/etskcrf-m2/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>