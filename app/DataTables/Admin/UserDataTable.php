<?php

namespace App\DataTables\Admin;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;

class UserDataTable extends DataTable
{
    protected bool $fastExcel = true;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('name', function ($row) {
                return $row->name . '<br/><small>Username :' . $row->username . '</small>';
            })
            ->editColumn('masa_berlaku', function ($row) {
                // return $row->masa_berlaku->diffForHumans();
                $now = Carbon::now();
                $datenow = Carbon::parse($now);
                $daterow = Carbon::parse($row->masa_berlaku);
                if($now > $row->masa_berlaku){
                    Carbon::getHumanDiffOptions();
                    return '<span class="badge bg-danger p-2">' . $row->masa_berlaku->diffForHumans() .'</span>';
                } else {
                    if($datenow->diffInDays($daterow) < 30){
                        return '<span class="badge bg-warning p-2">' . $row->masa_berlaku->diffForHumans() . '</span>';
                    }else{
                        return '<span class="badge bg-success p-2">' . $row->masa_berlaku->diffForHumans() . '</span>';
                    }
                    
                }
            })
            ->editColumn('action', function ($row) {
                return view('admin.inc.action', [
                    'edit'   => 'admin.user.edit',
                    'delete' => 'admin.user.destroy',
                    'data'   => $row,
                ]);
            })
            ->editColumn('status', function ($row) {
                return view('admin.inc.action', [
                    'toggle' => $row,
                    'name' => 'status',
                    'route' => 'admin.user.status',
                    'value' => $row->status,
                ]);
            })
            ->editColumn('komisi', function($row){
                return 'Rp. ' . number_format($row->komisi);
            })
            ->editColumn('grup.name', function($row){
                if($row->group_id == 1){
                    return '<span class="badge bg-info p-2">Super Admin</span>';
                }else if($row->group_id == 2){
                    return '<span class="badge bg-danger p-2">Non Member</span>';
                }else if($row->group_id == 3){
                    return '<span class="badge bg-warning p-2">Trial</span>';
                }else if($row->group_id == 4){
                    return '<span class="badge bg-success p-2">Personal</span>';
                }else if($row->group_id == 5){
                    return '<span class="badge bg-success p-2">Premium</span>';
                }else if($row->group_id == 6){
                    return '<span class="badge bg-success p-2">Corporate</span>';
                }else if($row->group_id == 7){
                    return '<span class="badge bg-success p-2">GMT</span>';
                }else{
                    return '<span class="badge bg-danger p-2">Member</span>';
                }
            })

            ->rawColumns(['masa_berlaku','grup.name','name']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                ->setTableId('user-table')
                ->columns($this->getColumns())
                ->minifiedAjax()
                ->orderBy(1)
                ->selectStyleSingle()
                ->parameters($this->getBuilderParameters())
                ->lengthMenu([10, 25, 50, 100, 250, 500])
                ->buttons([
                        Button::make('excel')
                            ->text('<i class="fas fa-file-excel"></i> Export to Excel') // Add icon and custom text
                            ->className('btn btn-success btn-sm'), // Apply specific Bootstrap classes
                    ])
                ->initComplete('function() {
                        var api = this.api();
                        var columns = api.settings()[0].aoColumns;
                        api.columns().every(function(index) {
                            var column = this;

                            if (!column.visible() || !columns[index].bSearchable) {
                                return;
                            }

                            $("<input type=\"search\" class=\"form-control form-control-sm\" />")
                                .attr("placeholder", "Cari " + $(column.header()).text().trim())
                                .appendTo($("<div class=\"mt-1\"></div>").appendTo(column.header()))
                                .on("click", function(event) {
                                    event.stopPropagation();
                                })
                                .on("keyup change search", function() {
                                    if (column.search() !== this.value) {
                                        column.search(this.value).draw();
                                    }
                                });
                        });

                        // Target the "user-table" column (adjust index if needed)
                        var columnIdx = api.column("grup.name:name").index();
                        var select = $("<select name=\"filter\" id=\"filter\" class=\"select2 form-control select_user\"><option value=\"\">Semua Group</option></select>")
                            // .appendTo($(api.column(columnIdx).header()).empty())
                            .appendTo(".filter2")
                            .on("change", function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                api.column(columnIdx)
                                    .search(val ? "^" + val + "$" : "", true, false)
                                    .draw();
                            });
                        select.append("<option value=\"Super Admin\">Super Admin</option>");
                        select.append("<option value=\"Member\">Member</option>");
                        select.append("<option value=\"Non Member\">Non Member</option>");
                        // Get unique values and append as options
                        // api.column(columnIdx).data().unique().sort().each(function(d, j) {
                        //     // Remove HTML tags if present
                        //     var text = d.replace(/(<([^>]+)>)/gi, "");
                        //     if (select.find("option[value=\'" + text + "\']").length === 0) {
                        //         select.append("<option value=\"" + text + "\">" + text + "</option>");
                        //     }
                        // });
                    }')
                    ->addAction([
                        'title' => __('Action'),
                        'width' => '80px',
                        'printable' => false,
                        'exportable' => false,
                        'orderable' => false,
                        'searchable' => false,
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')
                ->hidden(),
            Column::make('status')
                ->title(__('Status')),
            Column::make('name')
                ->title(__('Name'))
                ->searchable(true)
                ->orderable(true),
            Column::make('email')
                ->title(__('Email'))
                ->searchable(true)
                ->orderable(true),
            Column::make('grup.name')
                ->title(__('Group'))
                ->name('grup.name')
                ->searchable(true)
                ->orderable(true),
            Column::make('masa_berlaku')
                ->title(__('Masa Berlaku'))
                ->searchable(true)
                ->orderable(true),
            Column::make('komisi')
                ->title(__('Komisi'))
                ->orderable(true)
                ->addClass('text-end'),
            Column::make('kata_kunci')
                ->title('Kata Kunci')
                ->searchable(),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Pengguna_' . date('YmdHis');
    }
}
