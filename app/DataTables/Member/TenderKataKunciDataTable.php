<?php

namespace App\DataTables\Member;

use App\Helpers\Helpers;
use App\Helpers\TableHelper;
use App\Models\Tender;
use App\Models\TenderKeyword;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TenderKataKunciDataTable extends DataTable
{
    protected bool $fastExcel = true;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<TenderKeyword> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('checkbox', function ($row) {
                return '<div class="form-check"><input type="checkbox" class="form-check-input checkbox-primary row-checkbox" value="' . $row->id . '"></div>';
            })
            ->editColumn('action', function ($row) {
                return view('admin.inc.action', [
                    // 'fokusKataKunci'  => 'app.tender-kata-kunci.fokus',
                    'delete' => 'app.tender-kata-kunci.destroy',
                    'download' => $row->tender->detail !== null ? $row->tender->lpse->link . '/dl/' . $row->tender->detail->uraian_singkat_pekerjaan : '#',
                    'data'   => $row,
                    'isFokusKataKunci' => Helpers::isUserFokusKataKunci($row),
                ]);
            })
            ->editColumn('tender.nama_paket', function ($fokus) {
                $anchor = $fokus->tender->nama_paket;
                return Helpers::link(route('redirect.tender',[$fokus->tender->slug]), $anchor).'<br><small class="text-muted">'. $fokus->tender->kategori .'-'. $fokus->tender->metode_pemilihan .'-' . $fokus->tender->metode_pengadaan . '-' . $fokus->tender->metode_evaluasi . '</small><br><small class="text-muted">Nilai Kontrak :' .$fokus->tender->nilai_kontrak. '</small>';
            })
            ->editColumn('tender.lpse.nama_lpse', function ($row) {
                return '<a href="' . $row->tender->lpse->link .'" target="_blank">'. $row->tender->lpse->nama_lpse .'</a>';
            })
            ->editColumn('tender.tahap_tender', function ($fokus) {
                $anchor = $fokus->tender->tahap_tender;

                if($fokus->tender->tahap_tender == 'Tender Sudah Selesai'){
                    $anchor = '<span class="badge badge-light-danger p-2">' . $fokus->tender->tahap_tender . '</span>';
                }else{
                    $anchor = '<span class="badge badge-light-success p-2">' . $fokus->tender->tahap_tender . '</span>';
                }
                return Helpers::link(route('redirect.tender.tahapan', [
                    $fokus->tender->slug
                ]), $anchor);
            })
            ->editColumn('tender.hps', function ($fokus) {
                $tender = Tender::find($fokus->tender_id);
                return TableHelper::nominal_simple($fokus->tender->hps);
            })
            ->rawColumns(['checkbox','tender.nama_paket','tender.lpse.nama_lpse','tender.tahap_tender'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<TenderKeyword>
     */
    public function query(TenderKeyword $model): QueryBuilder
    {
        return $model->newQuery()->selectRaw('tender_keywords.*,tender_keywords.id as idt');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('tenderkatakunci-table')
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
                        'bulk-fokus' => [
                            'text' => '<i class="fa fa-bullseye"></i> Fokus', // Button text with optional icon
                            'className' => 'btn btn-primary', // CSS class for styling
                            'action' => 'function (e, dt, node, config) {
                                var ids = [];
                                $("#tenderkatakunci-table tbody .row-checkbox:checked").each(function() {
                                    ids.push($(this).val());
                                });
                                if (ids.length === 0) {
                                    Swal.fire({
                                        icon : "error",
                                        title : "Tidak ada data yang dipilih",
                                        confirmButtonText : "Batal"
                                    });
                                    return
                                }
                                Swal.fire({
                                    icon : "info",
                                    title : "Anda yakin ingin memfokuskan data yang dipilih ?",
                                    showCancelButton : true,
                                    confirmButtonText : "OK",
                                    cancelButtonText : "Batal",
                                    cancelButtonColor : "#d33",
                                }).then((result) => {
                                    if(result.isConfirmed){
                                        window.location = "' . route('app.tender-kata-kunci.bulk-fokus') . '?ids=" + ids.join(",");
                                        Swal.fire({
                                            toast : true,
                                            position : "top-end",
                                            icon : "success",
                                            text : "Data yang dipilih berhasil difokuskan",
                                            showConfirmButton : false,
                                            timer : 3000,
                                            timerProgressBar : true
                                        });
                                    }
                                });
                            }'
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
                                            url: "' . route('app.tender-kata-kunci.bulk-delete') . '",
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

                        var columnIdx = api.column("tender.tahap_tender:name").index();
                        var select = $("<select name=\"filter\" id=\"filter\" class=\"form-control tahapan_tender\"><option value=\"\">Semua Tahapan</option></select>")
                            // .appendTo($(api.column(columnIdx).header()).empty())
                            .appendTo(".filter2")
                            .on("change", function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                api.column(columnIdx)
                                    .search(val ? "^" + val + "$" : "", true, false)
                                    .draw();
                            });
                        // Get unique values and append as options
                        select.append("<option value=\"Pengumuman Prakualifikasi\">Pengumuman Prakualifikasi</option>");
                        select.append("<option value=\"Download Dokumen Kualifikasi\">Download Dokumen Kualifikasi</option>");
                        select.append("<option value=\"Penjelasan Dokumen Prakualifikasi\">Penjelasan Dokumen Prakualifikasi</option>");
                        select.append("<option value=\"Kirim Persyaratan Kualifikasi\">Kirim Persyaratan Kualifikasi</option>");
                        select.append("<option value=\"Evaluasi Dokumen Kualifikasi\">Evaluasi Dokumen Kualifikasi</option>");
                        select.append("<option value=\"Pembuktian Kualifikasi\">Pembuktian Kualifikasi</option>");
                        select.append("<option value=\"Penetapan Hasil Kualifikasi\">Penetapan Hasil Kualifikasi</option>");
                        select.append("<option value=\"Pengumuman Hasil Prakualifikasi\">Pengumuman Hasil Prakualifikasi</option>");
                        select.append("<option value=\"Masa Sanggah Prakualifikasi\">Masa Sanggah Prakualifikasi</option>");
                        select.append("<option value=\"Download Dokumen Pemilihan\">Download Dokumen Pemilihan</option>");
                        select.append("<option value=\"Pemberian Penjelasan\">Pemberian Penjelasan</option>");
                        select.append("<option value=\"Upload Dokumen Penawaran\">Upload Dokumen Penawaran</option>");
                        select.append("<option value=\"Pembukaan dan Evaluasi Penawaran File I: Administrasi dan Teknis\">Pembukaan dan Evaluasi Penawaran File I: Administrasi dan Teknis </option>");
                        select.append("<option value=\"Pengumuman Hasil Evaluasi Administrasi dan Teknis\">Pengumuman Hasil Evaluasi Administrasi dan Teknis</option>");
                        select.append("<option value=\"Pembukaan dan Evaluasi Penawaran File II: Harga\">Pembukaan dan Evaluasi Penawaran File II: Harga</option>");
                        select.append("<option value=\"Penetapan Pemenang\">Penetapan Pemenang</option>");
                        select.append("<option value=\"Pengumuman Pemenang\">Pengumuman Pemenang</option>");
                        select.append("<option value=\"Masa Sanggah\">Masa Sanggah</option>");
                        select.append("<option value=\"Klarifikasi dan Negosiasi Teknis dan Biaya\">Klarifikasi dan Negosiasi Teknis dan Biaya</option>");
                        select.append("<option value=\"Surat Penunjukan Penyedia Barang/Jasa\">Surat Penunjukan Penyedia Barang/Jasa</option>");
                        select.append("<option value=\"Penandatanganan Kontrak\">Penandatanganan Kontrak</option>");
                        select.append("<option value=\"Evaluasi Administrasi, Kualifikasi, Teknis, dan Harga\">Evaluasi Administrasi, Kualifikasi, Teknis, dan Harga</option>");
                        select.append("<option value=\"Pembukaan dan Evaluasi Penawaran File I: Administrasi, Dokumen Kualifikasi, dan Teknis\">Pembukaan dan Evaluasi Penawaran File I: Administrasi, Dokumen Kualifikasi, dan Teknis</option>");
                        select.append("<option value=\"Pembukaan Dokumen Penawaran\">Pembukaan Dokumen Penawaran</option>");
                        select.append("<option value=\"Pengumuman Pascakualifikasi\">Pengumuman Pascakualifikasi</option>");
                        select.append("<option value=\"Seleksi Batal\">Seleksi Batal</option>");
                        select.append("<option value=\"Seleksi Gagal\">Seleksi Gagal</option>");
                        select.append("<option value=\"Tender Batal\">Tender Batal</option>");
                        select.append("<option value=\"Tender Gagal\">Tender Gagal</option>");
                        select.append("<option value=\"Tender Sudah Selesai\">Tender Sudah Selesai</option>");
                        select.append("<option value=\"Tidak Ada Jadwal\">Tidak Ada Jadwal</option>");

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
            // Column::make('idt')->name('tender_keywords.id'),
            Column::make('id')
                ->name('tender_keywords.id')
                ->exportable(false)
                ->hidden(),
            Column::computed('checkbox')
                ->exportable(false)
                ->printable(false)
                ->width(10)
                ->addClass('text-center')
                ->title('<div class="form-check"><input class="form-check-input checkbox-primary" id="select-all" type="checkbox"></div>'),
            Column::make('tender.tender_id')
                ->title(__('Kode Tender'))
                ->searchable(true)
                ->orderable(true),
            Column::make('tender.nama_paket')
                ->title(__('Nama Paket'))
                ->name('tender.nama_paket')
                ->orderable(true)
                ->searchable(true),
            Column::make('tender.lpse.nama_lpse')
                ->title(__('LPSE'))
                ->orderable(true)
                ->searchable(true),
            Column::make('tender.tahap_tender')
                ->title(__('Tahapan'))
                ->name('tender.tahap_tender')
                ->orderable(true)
                ->searchable(true),
            Column::make('tender.hps')
                ->title(__('HPS'))
                ->orderable(true)
                ->searchable(true),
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
        return 'TenderKataKunci_' . date('YmdHis');
    }
}
