<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard']); ?>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-100 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Pengiriman Hari Ini</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-800"><?php echo e($summary['shipments_today']); ?></p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Pengiriman Bulan Ini</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-800"><?php echo e($summary['shipments_this_month']); ?></p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Revenue Bulan Ini</p>
            <p class="mt-2 text-2xl font-extrabold text-transit-600">Rp<?php echo e(number_format($summary['revenue_this_month'], 0, ',', '.')); ?></p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5">
            <p class="text-xs font-medium text-slate-500">Kurir Aktif</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-800"><?php echo e($summary['active_couriers']); ?></p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-100 bg-white p-6 lg:col-span-2">
            <h2 class="font-bold text-slate-800">Pengiriman Terbaru</h2>
            <div class="mt-4 divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $recentShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if(auth()->user()->hasRole('admin|cashier')): ?>
                        <a href="<?php echo e(route('admin.shipments.show', $shipment)); ?>" class="flex items-center justify-between gap-4 py-3 hover:bg-slate-50 -mx-2 px-2 rounded-lg transition">
                            <div>
                                <p class="text-sm font-semibold text-slate-800"><?php echo e($shipment->tracking_number); ?></p>
                                <p class="text-xs text-slate-500"><?php echo e($shipment->sender->name ?? '-'); ?></p>
                            </div>
                            <span class="rounded-full bg-brand-gradient-soft px-3 py-1 text-xs font-semibold text-brand-700">
                                <?php echo e($shipment->status->label()); ?>

                            </span>
                        </a>
                    <?php else: ?>
                        <div class="flex items-center justify-between gap-4 py-3 -mx-2 px-2">
                            <div>
                                <p class="text-sm font-semibold text-slate-800"><?php echo e($shipment->tracking_number); ?></p>
                                <p class="text-xs text-slate-500"><?php echo e($shipment->sender->name ?? '-'); ?></p>
                            </div>
                            <span class="rounded-full bg-brand-gradient-soft px-3 py-1 text-xs font-semibold text-brand-700">
                                <?php echo e($shipment->status->label()); ?>

                            </span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="py-6 text-center text-sm text-slate-400">Belum ada pengiriman.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6">
            <h2 class="font-bold text-slate-800">Performa Cabang</h2>
            <div class="mt-4 space-y-3">
                <?php $__currentLoopData = $branchPerformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-600"><?php echo e($branch->name); ?></span>
                        <span class="font-semibold text-slate-800"><?php echo e($branch->shipments_count); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\Users\pcbaz\Downloads\EkspedisiOnline_fixed_v3\EkspedisiOnline - Copy\resources\views/admin/dashboard/index.blade.php ENDPATH**/ ?>