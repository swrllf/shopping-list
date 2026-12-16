<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Мои списки</h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Создать список (доступно всем авторизованным) -->
                <form method="POST" action="<?php echo e(route('lists.store')); ?>" class="mb-6 flex gap-2 items-center">
                    
                    <input type="text" name="title" placeholder="Название нового списка..."
                        class="border-gray-300 rounded-md shadow-sm w-full" required>

                    <!-- Выбор цвета -->
                    <select name="color" class="border-gray-300 rounded-md shadow-sm h-10">
                        <option value="#a78bfa">Лавандовый</option>
                        <option value="#60a5fa">Голубой</option>
                        <option value="#f87171">Красный</option>
                        <option value="#34d399">Зеленый</option>
                        <option value="#fbbf24">Желтый</option>
                    </select>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Создать</button>
                </form>

                <ul>
                    <?php $__empty_1 = true; $__currentLoopData = $myLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="mb-2 p-3 rounded flex justify-between items-center shadow-sm"
                            style="background-color: <?php echo e($list->color); ?>20; border-left: 5px solid <?php echo e($list->color); ?>;">

                            <div>
                                <a href="<?php echo e(route('lists.show', $list)); ?>" class="font-bold text-lg hover:underline"
                                    style="color: <?php echo e($list->color); ?>;">
                                    <?php echo e($list->title); ?>

                                </a>
                                <div class="text-xs text-gray-500 mt-1">
                                    Ссылка для друга: <?php echo e(route('lists.join', $list->share_token)); ?>

                                </div>
                            </div>

                            <div class="flex gap-2">
                                <!-- Кнопка Удалить список -->
                                <form method="POST" action="<?php echo e(route('lists.destroy', $list)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-gray-500">У вас пока нет списков. Создайте первый!</li>
                    <?php endif; ?>
                </ul>
                <?php if($sharedLists->isNotEmpty()): ?>
                    <h3 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Списки, куда вас пригласили:</h3>
                    <ul>
                        <?php $__currentLoopData = $sharedLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="mb-2 p-3 rounded flex justify-between items-center shadow-sm"
                                style="background-color: <?php echo e($list->color); ?>20; border-left: 5px solid <?php echo e($list->color); ?>;">
                                <div>
                                    <a href="<?php echo e(route('lists.show', $list)); ?>" class="font-bold text-lg hover:underline"
                                        style="color: <?php echo e($list->color); ?>;">
                                        <?php echo e($list->title); ?>

                                    </a>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Владелец: <?php echo e($list->user->name); ?>

                                    </div>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\User\OneDrive\Desktop\info_bes\backend\resources\views/lists/index.blade.php ENDPATH**/ ?>