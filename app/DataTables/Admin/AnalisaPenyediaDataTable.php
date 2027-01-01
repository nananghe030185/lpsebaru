<?php

namespace App\DataTables\Admin;

use App\Helpers\Helpers;
use App\Models\AnalisaPenyedia;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

use function Laravel\Prompts\number;

class AnalisaPenyediaDataTable extends DataTable
{
    protected bool $fastExcel = true;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<AnalisaPenyedia> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            // ->addColumn('action', 'analisapenyedia.action')
            ->addColumn('checkbox', function ($row) {
                return '<div class="form-check"><input type="checkbox" class="form-check-input checkbox-primary row-checkbox" value="' . $row->id . '"></div>';
            })
            ->editColumn('action', function ($row) {
                return view('admin.inc.action', [
                    // 'edit'   => 'admin.analisa-penyedia.edit',
                    'delete' => 'admin.analisa-penyedia.destroy',
                    'data'   => $row
                ]);
            })
            ->editColumn('tender.nama_paket',function ($row) {
                $anchor = $row->tender->nama_paket;
                return Helpers::link(route('redirect.tender', [
                    $row->tender->slug
                ]), $anchor) .'<br><small class="text-muted">'. $row->tender->metode_pemilihan .'-' . $row->tender->metode_pengadaan . '-' . $row->tender->metode_evaluasi . '</small><br><small class="text-muted">Nilai Kontrak :' .$row->tender->nilai_kontrak. '</small>';
            })
            ->editColumn('tender.hps',function ($row) {
                return number_format($row->tender->hps);
            })
            ->editColumn('harga_penawaran',function ($row) {
                return number_format($row->harga_penawaran);
            })
            ->editColumn('persentase',function ($row) {
                return round($row->persentase * 100, 2);
            })
            ->editColumn('pemenang',function ($row) {
                return $row->pemenang ? '<i data-feather="star" class="text-warning"></i>' : '';
            })
            ->rawColumns(['pemenang','tender.nama_paket','checkbox'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<AnalisaPenyedia>
     */
    public function query(AnalisaPenyedia $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('analisapenyedia-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->scrollX(true)
                    ->responsive(true)
                    ->orderBy(1, 'asc')
                    ->selectStyleSingle()
                    ->parameters($this->getBuilderParameters())
                    ->lengthMenu([10, 25, 50, 100, 250, 500])
                    ->buttons([
                        Button::make('excel')
                            ->text('<i class="fas fa-file-excel"></i> Export to Excel') // Add icon and custom text
                            ->className('btn btn-success btn-sm'), // Apply specific Bootstrap classes,
                        Button::make('reload')
                            ->text('<i class="fa fa-refresh"></i> Reload')
                            ->className('btn btn-primary'),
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
                                            url: "' . route('admin.analisa-penyedia.bulk-delete') . '",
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
                ->exportable(false)
                ->hidden(),
            Column::computed('checkbox')
                ->title('<div class="form-check"><input class="form-check-input checkbox-primary" id="select-all" type="checkbox"></div>')
                ->exportable(false)
                ->printable(false)
                ->width(10)
                ->addClass('text-center'),
            Column::make('penyedia.nama_perusahaan')
                ->name('penyedia.nama_perusahaan')
                ->title('Nama Perusahaan'),
            Column::make('tender.tender_id')
                ->name('tender.tender_id')
                ->title('Kode Paket'),
            Column::make('tender.nama_paket')
                ->name('tender.nama_paket')
                ->title('Nama Paket'),
            Column::make('tender.kategori')
                ->name('tender.kategori')
                ->title('Kategori'),
            Column::make('tender.hps')
                ->title('HPS'),
            Column::make('harga_penawaran')
                ->title('Harga Penawaran'),
            Column::make('persentase')
                ->title('(%)')
                ->width(60),
            Column::make('pemenang')
                ->title('Pemenang')
                ->width(60)
                ->addClass('text-center'),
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
        return 'AnalisaPenyedia_' . date('YmdHis');
    }
}
