<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => $shipment->tracking_number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($shipment->tracking_number)]); ?>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <!-- HEADER -->
            <div class="rounded-2xl border border-slate-100 bg-white p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">No. Resi</p>
                        <p class="text-xl font-extrabold text-slate-800"><?php echo e($shipment->tracking_number); ?></p>
                    </div>
                    <span class="rounded-full bg-brand-gradient px-4 py-1.5 text-xs font-semibold text-white">
                        <?php echo e($shipment->status->label()); ?>

                    </span>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Pengirim</p>
                        <p class="font-medium text-slate-700"><?php echo e($shipment->sender->name ?? '-'); ?></p>
                        <p class="text-slate-500"><?php echo e($shipment->sender->phone ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Penerima</p>
                        <p class="font-medium text-slate-700"><?php echo e($shipment->receiver->name ?? '-'); ?></p>
                        <p class="text-slate-500"><?php echo e($shipment->receiver->phone ?? '-'); ?> · <?php echo e($shipment->receiver->city ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Rute</p>
                        <p class="font-medium text-slate-700"><?php echo e($shipment->originBranch->name ?? '-'); ?> → <?php echo e($shipment->destinationBranch->name ?? '-'); ?></p>
                        <p class="text-slate-500"><?php echo e($shipment->total_weight); ?> kg</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Total Harga</p>
                        <p class="font-medium text-slate-700">Rp<?php echo e(number_format($shipment->total_price, 0, ',', '.')); ?></p>
                    </div>
                </div>

                <?php if($shipment->photo): ?>
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <p class="text-xs font-semibold text-slate-400">Foto Paket</p>
                        <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($shipment->photo)); ?>" class="mt-2 h-32 w-32 rounded-xl object-cover">
                    </div>
                <?php endif; ?>
            </div>

            <!-- TIMELINE -->
            <div class="rounded-2xl border border-slate-100 bg-white p-6">
                <h2 class="font-bold text-slate-800">Riwayat Tracking</h2>
                <ol class="relative ml-3 mt-5 border-l-2 border-slate-100">
                    <?php $__currentLoopData = $shipment->trackings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tracking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="mb-6 ml-6 last:mb-0">
                            <span class="absolute -left-[9px] grid h-4 w-4 place-items-center rounded-full bg-brand-gradient ring-4 ring-white"></span>
                            <div class="flex items-baseline justify-between gap-3">
                                <h4 class="font-semibold text-slate-800"><?php echo e(\App\Enums\ShipmentStatus::from($tracking->status)->label()); ?></h4>
                                <time class="text-xs text-slate-400"><?php echo e($tracking->tracked_at->format('d/m/Y H:i')); ?></time>
                            </div>
                            <p class="mt-1 text-sm text-slate-500"><?php echo e($tracking->description); ?></p>
                            <?php if($tracking->location): ?>
                                <p class="text-xs font-medium text-transit-600"><?php echo e($tracking->location); ?></p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>
            </div>
        </div>

        <div class="space-y-6">
            <!-- STATUS (READ-ONLY) -->
            <div class="rounded-2xl border border-slate-100 bg-white p-6">
                <h2 class="font-bold text-slate-800">Status Pengiriman</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Status diperbarui otomatis mengikuti aksi kurir di lapangan. Admin tidak dapat mengubah status secara manual.
                </p>
                <div class="mt-4 flex items-center gap-2">
                    <span class="rounded-full bg-brand-gradient px-4 py-1.5 text-xs font-semibold text-white">
                        <?php echo e($shipment->status->label()); ?>

                    </span>
                </div>
                <?php if($shipment->courier): ?>
                    <p class="mt-3 text-xs text-slate-500">
                        Ditugaskan ke kurir: <span class="font-semibold text-slate-700"><?php echo e($shipment->courier->name); ?></span>
                    </p>
                <?php endif; ?>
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
<?php /**PATH C:\Users\pcbaz\Downloads\EkspedisiOnline_fixed_v3\EkspedisiOnline - Copy\resources\views/admin/shipments/show.blade.php ENDPATH**/ ?>