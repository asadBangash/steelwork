<?php

namespace App\Support;

use App\Models\SaleDetail;
use App\Models\Unit;
use App\Models\product_warehouse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Resolve per-line warehouses and adjust product_warehouse stock for sales/POS.
 */
class SaleLineStock
{
    public static function warehouseForLine(array $line, ?int $saleWarehouseId): int
    {
        if (! empty($line['warehouse_id'])) {
            return (int) $line['warehouse_id'];
        }

        return (int) ($saleWarehouseId ?? 0);
    }

    public static function warehouseForDetail(SaleDetail $detail, ?int $saleWarehouseId): int
    {
        if (! empty($detail->warehouse_id)) {
            return (int) $detail->warehouse_id;
        }

        return (int) ($saleWarehouseId ?? 0);
    }

    /**
     * Header warehouse on sales is still required in the DB; derive it from the
     * request or the first line that names a warehouse.
     */
    public static function resolveHeaderWarehouse(Request $request): int
    {
        if ($request->filled('warehouse_id')) {
            return (int) $request->warehouse_id;
        }

        foreach ((array) $request->input('details', []) as $line) {
            if (is_array($line) && ! empty($line['warehouse_id'])) {
                return (int) $line['warehouse_id'];
            }
        }

        throw ValidationException::withMessages([
            'warehouse_id' => ['Warehouse is required on the document or on each line.'],
        ]);
    }

    public static function productWarehouseRow(int $warehouseId, int $productId, $variantId): ?product_warehouse
    {
        if ($warehouseId <= 0) {
            return null;
        }

        $q = product_warehouse::whereNull('deleted_at')
            ->where('warehouse_id', $warehouseId)
            ->where('product_id', $productId);

        if ($variantId !== null && $variantId !== '' && (int) $variantId > 0) {
            $q->where('product_variant_id', $variantId);
        } else {
            $q->whereNull('product_variant_id');
        }

        return $q->first();
    }

    /**
     * @param  'add'|'subtract'  $op
     */
    public static function applyPackQty(?Unit $unit, product_warehouse $pw, float $packQty, string $op): void
    {
        if (! $unit) {
            return;
        }

        $delta = ($unit->operator == '/')
            ? ($packQty / (float) $unit->operator_value)
            : ($packQty * (float) $unit->operator_value);

        if ($op === 'add') {
            $pw->qte += $delta;
        } else {
            $pw->qte -= $delta;
        }

        $pw->save();
    }
}