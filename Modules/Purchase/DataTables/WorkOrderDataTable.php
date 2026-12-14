<?php

namespace Modules\Purchase\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Purchase\Entities\PurchaseOrder;

class WorkOrderDataTable extends PurchaseOrderDataTable
{
    public function query(PurchaseOrder $model): Builder
    {
        $request = $this->request();
        $vendorId = $request->vendorId;

        $model = $model
            ->with('vendor')
            ->select(
                'p.project_name',
                'purchase_orders.validate',
                'purchase_vendors.user_id',
                't.heading as subproject',
                'purchase_orders.project_id',
                'purchase_orders.subproject_id',
                'purchase_vendors.primary_name',
                'purchase_orders.purchase_date',
                'purchase_orders.type',
                'purchase_orders.status',
                'purchase_orders.billed_status',
                'purchase_orders.delivery_status',
                'purchase_orders.expected_delivery_date',
                'purchase_orders.id',
                'purchase_orders.purchase_order_number',
                'purchase_orders.vendor_id',
                'purchase_orders.total',
                'purchase_orders.send_status',
                'purchase_orders.po_number'
            )
            ->join('purchase_vendors', 'purchase_vendors.id', '=', 'purchase_orders.vendor_id')
            ->join('tasks as t', 't.id', '=', 'purchase_orders.subproject_id')
            ->join('projects as p', 'p.id', '=', 'purchase_orders.project_id')
            ->where('purchase_orders.order_type', 'work_order');

        if ($request->searchText != '') {
            $model = $model->where(function ($query) {
                $query->where('purchase_orders.purchase_order_number', 'like', '%' . request('searchText') . '%')
                    ->orWhereHas('vendor', function ($vendorQuery) {
                        $vendorQuery->where('primary_name', 'like', '%' . request('searchText') . '%');
                    });
            });
        }

        if ($request->startDate !== null && $request->startDate != 'null' && $request->startDate != '') {
            $model = $model->whereDate(
                'purchase_orders.purchase_date',
                '>=',
                \Carbon\Carbon::createFromFormat($this->company->date_format, $request->startDate)->toDateString()
            );
        }

        if ($request->endDate !== null && $request->endDate != 'null' && $request->endDate != '') {
            $model = $model->whereDate(
                'purchase_orders.purchase_date',
                '<=',
                \Carbon\Carbon::createFromFormat($this->company->date_format, $request->endDate)->toDateString()
            );
        }

        if ($request->billedStatus != 'all' && ! is_null($request->billedStatus)) {
            $model = $model->where('purchase_orders.billed_status', $request->billedStatus);
        }

        if ($vendorId != 0 && $vendorId != null && $vendorId != 'all') {
            $model = $model->where('purchase_orders.vendor_id', $vendorId);
        }

        $userId = auth()->id();
        if (DB::table('purchase_vendors')->where('user_id', $userId)->exists()) {
            $model = $model
                ->where('purchase_vendors.user_id', $userId)
                ->where('purchase_orders.status', 'true');
        }

        return $model->groupBy('purchase_orders.id');
    }
}
