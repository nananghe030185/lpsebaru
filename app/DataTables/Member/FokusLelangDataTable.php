<?php

namespace App\DataTables\Member;

use App\Helpers\Helpers;
use App\Helpers\TableHelper;
use App\Models\FokusLelang;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Str;

class FokusLelangDataTable extends DataTable
{
    protected bool $fastExcel = true;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<FokusLelang> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('checkbox', function ($row) {
                return '<div class="form-check"><input type="checkbox" class="form-check-input checkbox-primary row-checkbox" value="' . $row->id . '"></div>';
            })
            ->editColumn('action', function ($row) {
                return view('admin.inc.action', [
                    'delete'  => 'app.fokus-lelang.destroy',
                    'data'   => $row
                ]);
            })
            ->editColumn('lelang.pagu', function (FokusLelang $lelang) {
                return TableHelper::nominal_simple($lelang->lelang->pagu);
            })
            ->editColumn('lelang.nama_paket', function (FokusLelang $lelang) {
                return Helpers::link(route('redirect.lelang',[$lelang->lelang->slug]) ,
                    Str::of($lelang->lelang->nama_paket)->limit(100)
                );
            })
            ->editColumn('lelang.is_pdn', function (FokusLelang $lelang) {
                return $lelang->is_pdn ? 'Produk Dalam Negeri' : 'Bukan Produk Dalam Negeri';
            })
            ->editColumn('lelang.is_umk', function (FokusLelang $lelang) {
                return $lelang->is_umk ? 'Usaha Kecil/Koperasi' : 'Bukan Usaha Kecil/Koperasi';
            })
            ->rawColumns(['lelang.nama_paket'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<FokusLelang>
     */
    public function query(FokusLelang $model): QueryBuilder
    {
        return $model->newQuery()->selectRaw('fokus_lelangs.*,fokus_lelangs.id as idt')->where('user_id', Helpers::getCurrentUserId());
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('fokuslelang-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->scrollX(true)
                    ->responsive(true)
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->parameters($this->getBuilderParameters())
                    ->lengthMenu([10, 25, 50, 100, 250, 500])
                    ->buttons([
                        Button::make('excel')
                            ->text('<i class="fas fa-file-excel"></i> ' . __('Export Excel'))
                            ->className('btn btn-success btn-sm')
                            ->exportOptions(['columns' => ':visible']),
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
                                            url: "' . route('app.fokus-lelang.bulk-delete') . '",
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
                        var columnIdx = api.column("lelang.jenis_pengadaan:name").index();
                        var select1 = $("<select name=\"filter\" id=\"filter\" class=\"form-control jenis_pengadaan\"><option value=\"\">Semua Jenis Pengadaan</option></select>")
                            // .appendTo($(api.column(columnIdx).header()).empty())
                            .appendTo(".filter1")
                            .on("change", function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                api.column(columnIdx)
                                    .search(val ? "^" + val + "$" : "", true, false)
                                    .draw();
                            });
                        // Get unique values and append as options
                        select1.append("<option value=\"Jasa Konsultansi\">Jasa Konsultansi</option>");
                        select1.append("<option value=\"Barang\">Barang</option>");
                        select1.append("<option value=\"Pekerjaan Konstruksi\">Pekerjaan Konstruksi</option>");
                        select1.append("<option value=\"Jasa Lainnya\">Jasa Lainnya</option>");

                        var columnIdm = api.column("lelang.metode:name").index();
                        var select2 = $("<select name=\"filter2\" id=\"filter2\" class=\"form-control jenis_metode\"><option value=\"\">Semua Jenis Metode</option></select>")
                            // .appendTo($(api.column(columnIdm).header()).empty())
                            .appendTo(".filter2")
                            .on("change", function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                api.column(columnIdm)
                                    .search(val ? "^" + val + "$" : "", true, false)
                                    .draw();
                            });
                        select2.append("<option value=\"Seleksi\">Seleksi</option>");
                        select2.append("<option value=\"Penunjukan Langsung\">Penunjukan Langsung</option>");
                        select2.append("<option value=\"Tender\">Tender</option>");
                        select2.append("<option value=\"Tender Cepat\">Tender Cepat</option>");
                        select2.append("<option value=\"Dikecualikan\">Dikecualikan</option>");
                        select2.append("<option value=\"Pengadaan Langsung\">Pengadaan Langsung</option>");
                        select2.append("<option value=\"E-Purchasing\">E-Purchasing</option>");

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
                    ->name('fokus_lelangs.id')
                    ->exportable(false)
                    ->hidden(),
            Column::computed('checkbox')
                    ->exportable(false)
                    ->printable(false)
                    ->width(10)
                    ->addClass('text-center')
                    ->title('<div class="form-check"><input class="form-check-input checkbox-primary" id="select-all" type="checkbox"></div>'),
            Column::make('lelang.kode_rup')
                ->title('Kode RUP')
                ->searchable(true)
                ->orderable(true),
            Column::make('lelang.nama_paket')
                    ->title(__('Nama Paket'))
                    ->orderable(true)
                    ->searchable(true),
            Column::make('lelang.pagu')
                    ->title(__('Pagu'))
                    ->orderable(true)
                    ->searchable(true),
             Column::make('lelang.jenis_pengadaan')
                    ->title('Jenis Pengadaan')
                    ->name('lelang.jenis_pengadaan')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.is_pdn')
                    ->hidden()
                    ->title('Produk Dalam Negeri')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.is_umk')
                    ->hidden()
                    ->title('Usaha Kecil/Koperasi')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.metode')
                    ->title('Metode')
                    ->name('lelang.metode')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.pemilihan')
                    ->title('Pemilihan')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.klpdi')
                    ->title('KLPDI')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.satuan_kerja')
                    ->title('Satuan Kerja')
                    ->searchable(true)
                    ->orderable(true),
            Column::make('lelang.lokasi')
                    ->title('Lokasi')
                    ->searchable(true)
                    ->orderable(true),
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
        return 'FokusLelang_' . date('YmdHis');
    }
}
