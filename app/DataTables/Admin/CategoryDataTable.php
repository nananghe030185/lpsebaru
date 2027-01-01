<?php

namespace App\DataTables\Admin;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Str;
use Yajra\DataTables\Html\Button;

class CategoryDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Category> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('checkbox', function ($row) {
                return '<div class="form-check"><input type="checkbox" class="form-check-input checkbox-primary row-checkbox" value="' . $row->id . '"></div>';
            })
            ->editColumn('status', function ($row) {
                return view('admin.inc.action', [
                    'toggle' => $row,
                    'name' => 'status',
                    'route' => 'admin.category.status',
                    'value' => $row->status,
                ]);
            })
            ->editColumn('name' , function($row){
                $media = $row->getFirstMedia('image');
                if($media)
                    {
                        return '<div class="d-inline-flex gap-2"><img src="' . $media->getUrl() . '" alt="thumbnail" class="img-thumbnail img-fix"><div class="text-ellipsis w-96 text-nowrap">' .$row->name . '<br/><small class="text-muted">'  . $row->slug . '</small></div></div>';
                    }
                return '<div class="d-inline-flex gap-1"><img src="' . asset("assets/images/user/user.png") . '" alt="thumbnail" class="img-thumbnail img-fix"><div class="text-ellipsis w-96 text-nowrap">' .$row->name . '<br/><small class="text-muted">'  . $row->slug . '</small></div></div>';
            })
            ->editColumn('action', function ($row) {
                return view('admin.inc.action', [
                    'delete'  => 'admin.category.destroy',
                    'edit'  => 'admin.category.edit',
                    'data'   => $row
                ]);
            })
            ->editColumn('description', function ($row) {
                return Str::limit($row->description, 100);
            })
            ->rawColumns(['checkbox','status','name'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Category>
     */
    public function query(Category $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('category-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->scrollX(true)
                    ->responsive(true)
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->parameters($this->getBuilderParameters())
                    ->lengthMenu([10, 25, 50, 100, 250, 500])
                    ->addAction(['width' => '75px', 'addClass' => 'text-center'])
                    ->buttons([
                        Button::make('create')
                            ->text('<i class="fas fa-add"></i> Tambah Kategori') // Add icon and custom text
                            ->className('btn btn-success btn-sm'), // Apply specific Bootstrap classes,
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
            Column::make('status')
                ->title('Status'),
            Column::make('name')
                ->title('Name'),
            Column::make('description')
                ->title('Description'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Category_' . date('YmdHis');
    }
}
