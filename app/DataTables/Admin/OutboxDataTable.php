<?php

namespace App\DataTables\Admin;

use App\Models\Outbox;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Str;
use Yajra\DataTables\Html\Button;

class OutboxDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Outbox> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('checkbox', function ($row) {
                return '<div class="form-check"><input type="checkbox" class="form-check-input checkbox-primary row-checkbox" value="' . $row->id . '"></div>';
            })
            ->editColumn('action', function ($row) {
                return view('admin.inc.action', [
                    'resend' => 'admin.inout.outbox.resend',
                    'delete'  => 'admin.inout.outbox.destroy',
                    'show' => 'admin.inout.outbox.show',
                    'data'   => $row
                ]);
            })
            ->addColumn('message', function ($row) {
                return Str::limit($row->message);
            })
            ->editColumn('created_at', function($row){
                return Carbon::parse($row->created_at)->setTimezone('Asia/Jakarta')->translatedFormat('d/m/Y H:i:s');
            })
            ->editColumn('channel', function($row){
                if($row->channel == 'whatsapp'){
                    return '<span class="badge bg-success m-1 p-2">Whatsapp</span>';
                }elseif($row->channel == 'telegram'){
                    return '<span class="badge bg-primary m-1 p-2">Telegram</span>';
                }elseif($row->channel == 'email'){
                    return '<span class="badge bg-primary m-1 p-2">Email</span>';
                }else{
                    return '<span class="badge bg-secondary m-1 p-2">Unknown</span>';
                }

            })
            ->editColumn('status', function($row){
                if($row->status == 1){
                    return '<span class="text-success p-2"><i class="fa-regular fa-circle-check"></i></span><span class="text-success">Terkirim</span>';
                }elseif($row->status == 2){
                    return '<span class="text-danger p-2"><i class="far fa-times-circle"></i></span> <span class="text-danger">Gagal</span>';
                }elseif($row->status == 3){
                    return '<span class="text-warning p-2"><i class="fa-regular fa-clock"></i></span> <span class="text-warning">Proses</span>';
                }else{
                    return '<span class="text-warning p-2"><i class="fa-regular fa-clock"></i></span> <span class="text-warning">Pending</span>';
                }
            })
            ->editColumn('recipient', function($row){
                return $this->user($row->recipient);
            })
            ->rawColumns(['checkbox','message','channel','status'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Outbox>
     */
    public function query(Outbox $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('outbox-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->scrollX(true)
                    ->responsive(true)
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->parameters($this->getBuilderParameters())
                    ->lengthMenu([10, 25, 50, 100, 250, 500])
                    ->addAction(['width' => '80px', 'addClass' => 'text-center'])
                    ->buttons([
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
                                            url: "' . route('admin.inout.outbox.bulk-delete') . '",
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
                        'bulk-resend' => [
                            'text' => '<i class="fa fa-paper-plane"></i> Resend', // Button text with optional icon
                            'className' => 'btn btn-info', // CSS class for styling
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
                                    title : "Anda yakin ingin mengirim ulang data yang dipilih ?",
                                    showCancelButton : true,
                                    confirmButtonText : "Kirim Ulang",
                                    cancelButtonText : "Batal",
                                    cancelButtonColor : "#d33",
                                }).then((result) => {
                                    $.ajax({
                                        url: "' . route('admin.inout.outbox.bulk-resend') . '",
                                        type: "POST",
                                        data: { 
                                            ids: selectedIds,
                                            _token: "' . csrf_token() . '"
                                        },
                                        success: function(response) {
                                            dt.ajax.reload();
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
                                        error: function(xhr) {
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
                                });
                            }',
                        ],
                        Button::make('reload')
                            ->className('btn btn-primary'),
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
                        
                        // Select Channel
                        var columnChannel = api.column("channel:name").index();
                        var selectChannel = $("<select name=\"filterChannel\" id=\"filterChannel\" class=\"form-control select_channel\"><option value=\"\" class=\"fs-6\">Semua Channel</option></select>")
                            // .appendTo($(api.column(columnChannel).header()).empty())
                            .appendTo(".filter1")
                            .on("change", function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                api.column(columnChannel)
                                    .search(val ? "^" + val + "$" : "", true, false)
                                    .draw();
                            });
                        selectChannel.append("<option value=\"telegram\">Telegram</option>");
                        selectChannel.append("<option value=\"whatsapp\">Whatsapp</option>");
                        selectChannel.append("<option value=\"email\">Email</option>");

                        // Select status
                        var columnStatus = api.column("status:name").index();
                        var selectStatus = $("<select name=\"filterStatus\" id=\"filterStatus\" class=\"form-control select_status\"><option value=\"\" class=\"fs-6\">Semua Status</option></select>")
                            // .appendTo($(api.column(columnStatus).header()).empty())
                            .appendTo(".filter2")
                            .on("change", function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                api.column(columnStatus)
                                    .search(val ? "^" + val + "$" : "", true, false)
                                    .draw();
                            });
                        // Get unique values and append as options
                        selectStatus.append("<option value=\"0\">Pending</option>");
                        selectStatus.append("<option value=\"1\">Terkirim</option>");
                        selectStatus.append("<option value=\"2\">Gagal</option>");

                        $("#select-all").on("change", function() {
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
                ->exportable(false)
                ->printable(false)
                ->width(10)
                ->addClass('text-center')
                ->title('<div class="form-check"><input class="form-check-input checkbox-primary" id="select-all" type="checkbox"></div>')
                ->orderable(false)
                ->searchable(false),
            Column::make('created_at')
                ->title('Tanggal Kirim')
                ->width(150)
                ->addClass('text-center'),
            Column::make('status')
                ->title('Status')
                ->name('status'),
            Column::make('recipient')
                ->title('Penerima')
                ->searchable(),
            Column::make('message')
                ->title('Pesan')
                ->searchable(),
            Column::make('channel')
                ->title('Channel')
                ->name('channel'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Outbox_' . date('YmdHis');
    }

    /**
     * user recipient 
     */
    public function user(string$recipient){
        $user = User::where('whatsapp',$recipient)->orWhere('telegram',$recipient)->orWhere('email',$recipient)->first();
        if($user){
            return $recipient . ' - ' . $user->name;
        }else{
            return $recipient;
        }
    }
}
