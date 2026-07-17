<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Pengiriman']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengiriman']); ?>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-1 gap-2">
            <input type="text" name="search" value="<?php echo e($filters['search'] ?? ''); ?>" placeholder="Cari no. resi..."
                   class="w-full max-w-xs rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100" />
            <select name="status" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                <option value="">Semua Status</option>
                <?php $__currentLoopData = \App\Enums\ShipmentStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status->value); ?>" <?php if(($filters['status'] ?? '') === $status->value): echo 'selected'; endif; ?>><?php echo e($status->label()); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Filter</button>
        </form>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Shipment::class)): ?>
            <a href="<?php echo e(route('admin.shipments.create')); ?>"
               class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90">
                + Shipment Baru
            </a>
        <?php endif; ?>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-100 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">No. Resi</th>
                    <th class="px-5 py-3">Pengirim</th>
                    <th class="px-5 py-3">Tujuan</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr onclick="window.location='<?php echo e(route('admin.shipments.show', $shipment)); ?>'" class="cursor-pointer hover:bg-slate-50">
                        <td class="px-5 py-3 font-semibold text-slate-800"><?php echo e($shipment->tracking_number); ?></td>
                        <td class="px-5 py-3 text-slate-600"><?php echo e($shipment->sender->name ?? '-'); ?></td>
                        <td class="px-5 py-3 text-slate-600"><?php echo e($shipment->receiver->city ?? '-'); ?></td>
                        <td class="px-5 py-3">
                            <span class="rounded-full bg-brand-gradient-soft px-3 py-1 text-xs font-semibold text-brand-700">
                                <?php echo e($shipment->status->label()); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3 text-slate-500"><?php echo e($shipment->created_at->format('d/m/Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada data pengiriman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-5"><?php echo e($shipments->links()); ?></div>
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
<?php /**PATH C:\Users\pcbaz\Downloads\EkspedisiOnline_fixed_v3\EkspedisiOnline - Copy\resources\views/admin/shipments/index.blade.php ENDPATH**/ ?>