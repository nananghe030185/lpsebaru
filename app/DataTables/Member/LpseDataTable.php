<?php

namespace App\DataTables\Member;

use App\Helpers\Helpers;
use App\Helpers\TableHelper;
use App\Models\Lpse;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LpseDataTable extends DataTable
{
    protected bool $fastExcel = true;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Lpse> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('nama_lpse', function($row){
                $media = $row->getFirstMedia('logo');
                if($media)
                {
                    return '<div class="d-inline-flex gap-1"><img src="' . $media->getUrl() . '"  class="img-thumbnail img-fix img-fluid rounded" width="40px"><div class="text-ellipsis w-96 text-nowrap">'. $row->nama_lpse . '</div></div>';
                }
                return '<div class="d-inline-flex gap-1"><img src="' . asset('assets/images/logo/' . $row->logo) . '"  class="bg-info img-fluid rounded" width="40px"><div class="text-ellipsis w-96 text-nowrap">'. $row->nama_lpse . '</div></div>';
            })
            ->editColumn('link', function($row){
                if($row->link === null)
                {
                    return '';
                }
                return Helpers::link($row->link, $row->link);
            })
            ->editColumn('jumlah_paket', function($row){
                return number_format($row->jumlah_paket);
            })
            ->editColumn('jumlah_pagu', function($row){
                return TableHelper::nominal_simple($row->jumlah_pagu);
            })
            ->rawColumns(['nama_lpse','link'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Lpse>
     */
    public function query(Lpse $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('lpse-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->scrollX(true)
                    ->responsive(true)
                    ->orderBy(1, 'asc')
                    ->selectStyleSingle()
                    ->parameters($this->getBuilderParameters())
                    ->lengthMenu([10, 25, 50, 100, 250, 500])
                    ->buttons([
                        // Button::make('excel')
                        //     ->text('<i class="fas fa-file-excel"></i> Export to Excel') // Add icon and custom text
                        //     ->className('btn btn-success btn-sm'), // Apply specific Bootstrap classes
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
                    }')
                    ->addIndex();
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')
                ->hidden(),
            Column::make('kode_lpse')
                ->title('Kode LPSE')
                ->width(100)
                ->hidden(),
            Column::make('nama_lpse')
                ->title('Nama LPSE')
                ->width(200),
            Column::make('link')
                ->title('Link')
                ->hidden()
                ->width(200),
            Column::make('jumlah_paket')
                ->title('Jumlah Paket')
                ->width(150)
                ->className('text-end'),
            Column::make('jumlah_pagu')
                ->title('HPS')
                ->width(150)
                ->className('text-end'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Lpse_' . date('YmdHis');
    }

 
}
