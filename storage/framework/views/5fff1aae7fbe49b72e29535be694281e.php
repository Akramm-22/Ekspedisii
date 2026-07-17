<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Verifikasi Pembayaran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Verifikasi Pembayaran']); ?>
    <div>
        <p class="text-sm text-slate-500">Konfirmasi pembayaran cash dari customer.</p>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-100 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">No. Resi</th>
                    <th class="px-5 py-3">Customer</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Metode</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-5 py-3 font-semibold text-slate-800"><?php echo e($payment->shipment->tracking_number ?? '-'); ?></td>
                        <td class="px-5 py-3 text-slate-600"><?php echo e($payment->shipment->sender->name ?? '-'); ?></td>
                        <td class="px-5 py-3 text-slate-600">Rp<?php echo e(number_format($payment->amount, 0, ',', '.')); ?></td>
                        <td class="px-5 py-3">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                <?php echo e(ucfirst($payment->payment_method)); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <?php if($payment->payment_status === 'pending'): ?>
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Menunggu</span>
                            <?php elseif($payment->payment_status === 'paid'): ?>
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">Lunas</span>
                            <?php elseif($payment->payment_status === 'failed'): ?>
                                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">Gagal</span>
                            <?php elseif($payment->payment_status === 'expired'): ?>
                                <span class="rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-500">Kadaluarsa</span>
                            <?php else: ?>
                                <span class="rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-500"><?php echo e(ucfirst($payment->payment_status)); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <?php if($payment->payment_status === 'pending' && $payment->payment_method === 'cash'): ?>
                                <form method="POST" action="<?php echo e(route('admin.payments.verify', $payment)); ?>" onsubmit="return confirm('Konfirmasi pembayaran ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="rounded-xl bg-brand-gradient px-4 py-2 text-xs font-semibold text-white hover:opacity-90">
                                        Konfirmasi Lunas
                                    </button>
                                </form>
                            <?php elseif($payment->payment_status === 'pending' && $payment->usesMidtrans()): ?>
                                <span class="text-xs text-slate-400">Midtrans</span>
                            <?php else: ?>
                                <span class="text-xs text-slate-400">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data pembayaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-5"><?php echo e($payments->links()); ?></div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?><?php /**PATH C:\Users\pcbaz\Downloads\EkspedisiOnline_fixed_v3\EkspedisiOnline - Copy\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>