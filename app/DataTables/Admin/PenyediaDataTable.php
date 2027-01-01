<?php

namespace App\DataTables\Admin;

use App\Models\Penyedia;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PenyediaDataTable extends DataTable
{
    protected bool $fastExcel = true;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Penyedia> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('checkbox', function ($row) {
                return '<div class="form-check"><input type="checkbox" class="form-check-input checkbox-primary row-checkbox" value="' . $row->id . '"></div>';
            })
            ->editColumn('nama_perusahaan', function($row){
                return $row->nama_perusahaan . '<br/><small>NPWP :' . $row->npwp.'<small>';
            })
            ->editColumn('website', function($row){
                return 'Website : ' . $row->website . '<br/><small>Email :' . $row->email .'</small><br/><small>Telepon :' . $row->telepon . '</small><br><small>Handphone :' . $row->handphone.'</small>';
            })
            ->editColumn('action', function($row){
                return view('admin.inc.action',[
                    'edit' => 'admin.penyedia.edit',
                    'delete' => 'admin.penyedia.destroy',
                    'data' => $row
                ]);
            })
            ->rawColumns(['nama_perusahaan','website','checkbox'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Penyedia>
     */
    public function query(Penyedia $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('penyedia-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->scrollX(true)
                    ->responsive(true)
                    ->orderBy(2)
                    ->selectStyleSingle()
                    ->parameters($this->getBuilderParameters())
                    ->lengthMenu([10, 25, 50, 100, 250, 500])
                    ->buttons([
                        Button::make('excel')
                            ->text('<i class="fas fa-file-excel"></i> Export to Excel') // Add icon and custom text
                            ->className('btn btn-success btn-sm'),
                        Button::make('reload')
                            ->text('<i class="fa fa-refresh"></i> Reload')
                            ->className('btn btn-primary'),
                        'create' => [
                            'text' => '<i class="fa fa-plus"></i> Create',
                            'className' => 'btn btn-success',
                            'action' => 'function ( e, dt, node, config ) {
                                var url = "' . route('admin.penyedia.create') . '";
                                window.location.href = url;
                            }',
                        ],
                        'bulk-delete' => [
                            'text' => '<i class="fa fa-trash"></i> Delete', // Button text with optional icon
                            'className' => 'btn btn-danger', // CSS class for styling
                            'action' => 'function (e, dt, node, config) {
                                var selectedIds = [];
                                $(".row-checkbox:checked").each(function() {
                                    selectedIds.push($(this).val());
                                });

                                if (selectedIds.length === 0) {
                                    Swal.fire({
                                        icon : "error",
                                        title : "Tidak ada data yang dipilih",
                                        confirmButtonText : "Batal"
                                    });
                                    return
                                }

                                Swal.fire({
                                    icon : "warning",
                                    title : "Anda yakin ingin menghapus data yang dipilih ?",
                                    showCancelButton : true,
                                    confirmButtonText : "Hapus",
                                    cancelButtonText : "Batal",
                                    cancelButtonColor : "#d33",
                                }).then((result) => {
                                    if(result.isConfirmed){
                                        $.ajax({
                                            url: "' . route('admin.penyedia.bulk-delete') . '",
                                            type: "POST",
                                            data: {
                                                ids: selectedIds,
                                                _token: "' . csrf_token() . '"
                                            },
                                            success: function(response) {
                                                dt.ajax.reload(); // Reload the DataTable
                                                Swal.fire({
                                                    toast : true,
                                                    position : "top-end",
                                                    icon : "success",
                                                    text : response.message,
                                                    showConfirmButton : false,
                                                    timer : 3000,
                                                    timerProgressBar : true
                                                });
                                            },
                                            error: function(xhr, status, error) {
                                                Swal.fire({
                                                    toast : true,
                                                    position : "top-end",
                                                    icon : "error",
                                                    text : xhr.responseJSON?.message ?? "Terjadi kesalahan saat menghapus data",
                                                    showConfirmButton : false,
                                                    timer : 2000,
                                                    timerProgressBar : true
                                                });
                                            }
                                        });
                                    }
                                });
                            }',
                        ],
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

                        $("#select-all").on("click", function() {
                            $(".row-checkbox").prop("checked", this.checked);
                        });
                    }');
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')
                ->hidden(),
            Column::computed('checkbox')
                ->title('<div class="form-check"><input class="form-check-input checkbox-primary" id="select-all" type="checkbox"></div>')
                ->exportable(false)
                ->printable(false)
                ->width(10)
                ->addClass('text-center'),
            Column::make('nama_perusahaan')
                ->title('Nama Perusahaan')
                ->searchable()
                ->printable()
                ->orderable(),
            Column::make('alamat')
                ->title('Alamat'),
            Column::make('website')
                ->title('Website')
                ->searchable(),
            // Column::make('bidang')
            //     ->title('Bidang Usaha'),
            Column::make('jumlah_pekerjaan')
                ->title('Jumlah Pekerjaan')
                ->width(10),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(60)
                  ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Penyedia_' . date('YmdHis');
    }
}
