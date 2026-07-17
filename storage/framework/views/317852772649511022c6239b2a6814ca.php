<?php if (isset($component)) { $__componentOriginalfa7feccdf1d3841990b18d41bf8a1bee = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa7feccdf1d3841990b18d41bf8a1bee = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.courier-layout','data' => ['title' => $shipment->tracking_number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('courier-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($shipment->tracking_number)]); ?>
    <div class="rounded-2xl border border-slate-100 bg-white p-4">
        <p class="text-xs font-semibold uppercase text-slate-400">Penerima</p>
        <p class="mt-1 font-bold text-slate-800"><?php echo e($shipment->receiver->name ?? '-'); ?></p>
        <p class="text-sm text-slate-500"><?php echo e($shipment->receiver->phone ?? '-'); ?></p>
        <p class="mt-2 text-sm text-slate-600"><?php echo e($shipment->receiver->address ?? '-'); ?>, <?php echo e($shipment->receiver->city ?? '-'); ?></p>

        <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo e(urlencode(($shipment->receiver->address ?? '').', '.($shipment->receiver->city ?? ''))); ?>"
           target="_blank" class="mt-3 inline-block text-sm font-semibold text-transit-600">
            📍 Buka Navigasi Google Maps
        </a>
    </div>

    <form method="POST" action="<?php echo e(route('courier.shipments.update-status', $shipment)); ?>" enctype="multipart/form-data"
          class="mt-5 space-y-4 rounded-2xl border border-slate-100 bg-white p-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>

        <?php if($nextStatus): ?>
            <div>
                <label class="text-xs font-semibold text-slate-500">Update Status</label>
                <select name="status" required class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    <?php $__currentLoopData = \App\Enums\ShipmentStatus::timelineOrder(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($step->value === 'pending') continue; ?>
                        <option value="<?php echo e($step->value); ?>"
                                <?php if($step === $nextStatus): echo 'selected'; endif; ?>
                                <?php if($step !== $nextStatus): echo 'disabled'; endif; ?>>
                            <?php echo e($step->label()); ?>

                            <?php if (! ($step === $nextStatus)): ?>
                                — belum bisa dipilih
                            <?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <p class="mt-1 text-xs text-slate-400">
                    Status harus diperbarui berurutan. Langkah berikutnya: <span class="font-semibold text-slate-600"><?php echo e($nextStatus->label()); ?></span>.
                </p>
            </div>
        <?php else: ?>
            <div class="rounded-xl bg-brand-50 px-4 py-3 text-sm font-medium text-brand-700">
                ✅ Shipment ini sudah pada status akhir (<?php echo e($shipment->status->label()); ?>).
            </div>
        <?php endif; ?>

        <div>
            <label class="text-xs font-semibold text-slate-500">Catatan</label>
            <textarea name="description" required rows="2" placeholder="Contoh: Diterima oleh penerima langsung"
                      class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></textarea>
        </div>

        <div>
            <label class="text-xs font-semibold text-slate-500">Foto Bukti Serah Terima (opsional)</label>
            <input type="file" name="photo" accept="image/*" capture="environment" class="mt-1 w-full text-sm">
        </div>

        <button type="submit" <?php if(! $nextStatus): echo 'disabled'; endif; ?> class="w-full rounded-xl bg-brand-gradient px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">
            Simpan Update
        </button>
    </form>

    <div class="mt-5 rounded-2xl border border-slate-100 bg-white p-4">
        <h3 class="text-sm font-bold text-slate-800">Riwayat</h3>
        <ol class="mt-3 space-y-3">
            <?php $__currentLoopData = $shipment->trackings->reverse(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tracking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="text-sm">
                    <p class="font-medium text-slate-700"><?php echo e(\App\Enums\ShipmentStatus::from($tracking->status)->label()); ?></p>
                    <p class="text-xs text-slate-400"><?php echo e($tracking->tracked_at->format('d/m/Y H:i')); ?> — <?php echo e($tracking->description); ?></p>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfa7feccdf1d3841990b18d41bf8a1bee)): ?>
<?php $attributes = $__attributesOriginalfa7feccdf1d3841990b18d41bf8a1bee; ?>
<?php unset($__attributesOriginalfa7feccdf1d3841990b18d41bf8a1bee); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfa7feccdf1d3841990b18d41bf8a1bee)): ?>
<?php $component = $__componentOriginalfa7feccdf1d3841990b18d41bf8a1bee; ?>
<?php unset($__componentOriginalfa7feccdf1d3841990b18d41bf8a1bee); ?>
<?php endif; ?>
<?php /**PATH C:\Users\pcbaz\Downloads\EkspedisiOnline_fixed_v3\EkspedisiOnline - Copy\resources\views/courier/show.blade.php ENDPATH**/ ?>