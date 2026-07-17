<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 2px; }
        p.period { color: #64748b; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e2e8f0; padding: 6px 8px; text-align: left; }
        th { background: #f0fdf6; }
        tfoot td { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Pengiriman &mdash; drgEkspedisi</h1>
    <p class="period">Periode: <?php echo e(\Carbon\Carbon::parse($from)->format('d M Y')); ?> &ndash; <?php echo e(\Carbon\Carbon::parse($to)->format('d M Y')); ?></p>

    <table>
        <thead>
            <tr>
                <th>No. Resi</th>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Cabang Asal</th>
                <th>Cabang Tujuan</th>
                <th>Berat</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($shipment->tracking_number); ?></td>
                    <td><?php echo e($shipment->created_at->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e($shipment->sender->name ?? '-'); ?></td>
                    <td><?php echo e($shipment->originBranch->name ?? '-'); ?></td>
                    <td><?php echo e($shipment->destinationBranch->name ?? '-'); ?></td>
                    <td><?php echo e($shipment->total_weight); ?> kg</td>
                    <td>Rp<?php echo e(number_format($shipment->total_price, 0, ',', '.')); ?></td>
                    <td><?php echo e($shipment->status->label()); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6">Total</td>
                <td colspan="2">Rp<?php echo e(number_format($shipments->sum('total_price'), 0, ',', '.')); ?></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
<?php /**PATH C:\Users\pcbaz\Downloads\EkspedisiOnline_fixed_v3\EkspedisiOnline - Copy\resources\views/reports/shipments-pdf.blade.php ENDPATH**/ ?>